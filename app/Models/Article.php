<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Helpers\ArticleHelper;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'views',
        'is_active',
        'author_id',
        'status' // Tambahkan status
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'views' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot function from Laravel Model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateSlug($model->title);
            }
            if (empty($model->meta_title)) {
                $model->meta_title = $model->title;
            }
            if (empty($model->excerpt) && !empty($model->content)) {
                $model->excerpt = Str::limit(strip_tags($model->content), 160);
            }
            if (empty($model->meta_description) && !empty($model->content)) {
                $model->meta_description = Str::limit(strip_tags($model->content), 160);
            }
            // Auto-generate SEO keywords
            if (empty($model->meta_keywords)) {
                $model->meta_keywords = $model->generateKeywords();
            }
            // Set default views
            if (is_null($model->views)) {
                $model->views = 0;
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = $model->generateSlug($model->title);
            }
            if ($model->isDirty('title') && empty($model->meta_title)) {
                $model->meta_title = $model->title;
            }
        });
    }

    /**
     * Generate unique slug
     */
    private function generateSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Generate SEO keywords from title and content
     */
    private function generateKeywords()
    {
        $text = $this->title . ' ' . strip_tags($this->content ?? '');
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s]/', '', $text);

        // Common fitness and gym keywords
        $fitnessKeywords = [
            'gymfit pro', 'fitness center', 'gym tangerang', 'fitness tangerang',
            'gym', 'fitness', 'workout', 'exercise', 'training', 'muscle', 'bodybuilding',
            'cardio', 'weight', 'strength', 'health', 'diet', 'nutrition', 'protein',
            'olahraga', 'latihan', 'kebugaran', 'sehat', 'tubuh', 'otot', 'diet'
        ];

        // Stop words to exclude
        $stopWords = [
            'dan', 'atau', 'yang', 'untuk', 'dari', 'dengan', 'dalam', 'pada', 'adalah', 'akan',
            'ini', 'itu', 'ke', 'di', 'sebagai', 'oleh', 'tidak', 'juga', 'dapat', 'sudah',
            'telah', 'bisa', 'ada', 'kami', 'kita', 'mereka', 'saya', 'anda', 'dia', 'nya',
            'the', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by'
        ];

        $words = explode(' ', $text);
        $words = array_filter($words, function ($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });

        // Prioritize fitness-related words
        $keywordCount = [];
        foreach ($words as $word) {
            if (in_array($word, $fitnessKeywords)) {
                $keywordCount[$word] = ($keywordCount[$word] ?? 0) + 3; // Higher weight
            } else {
                $keywordCount[$word] = ($keywordCount[$word] ?? 0) + 1;
            }
        }

        arsort($keywordCount);
        $topKeywords = array_slice(array_keys($keywordCount), 0, 10);

        // Always include 'gymfit pro' and 'fitness'
        array_unshift($topKeywords, 'gymfit pro', 'fitness center', 'gym tangerang');

        return implode(', ', array_unique($topKeywords));
    }

    /**
     * Scope untuk artikel aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk artikel terbaru
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Scope untuk artikel populer
     */
    public function scopePopular($query)
    {
        return $query->orderBy('views', 'desc');
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y');
    }

    /**
     * Get reading time estimate
     */
    public function getReadingTimeAttribute()
    {
        $words = str_word_count(strip_tags($this->content ?? ''));
        $minutes = ceil($words / 200); // Assuming 200 words per minute
        return $minutes . ' min read';
    }

    /**
     * Get featured image URL with proper storage path - FIXED
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        $val = $this->attributes['featured_image'] ?? null;

        // 1) tidak ada -> placeholder
        if (!$val || trim($val) === '') {
            // siapkan file ini, atau ganti ke path yang ada
            return asset('images/placeholder.jpg');
        }

        // 2) sudah berupa URL penuh
        if (filter_var($val, FILTER_VALIDATE_URL)) {
            return $val;
        }

        // 3) normalkan path ke format 'articles/xxx.ext'
        $path = Str::of($val)
            ->ltrim('/')
            ->replaceFirst('storage/', '')
            ->replaceFirst('public/', '')
            ->replaceFirst('uploads/articles/', 'articles/')
            ->value();

        // pastikan diawali 'articles/'
        if (!Str::startsWith($path, 'articles/')) {
            $path = 'articles/'.$path;
        }

        // 4) jika file ada di disk 'public' → URL via /storage/...
        if (Storage::disk('public')->exists($path)) {
            // gunakan asset('storage/...') agar tidak tergantung method url()
            return asset('storage/'.$path);
        }

        // 5) fallback legacy jika file masih di public/
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return asset('images/placeholder.jpg');
    }

    // --- Mutator: simpan rapi di DB sebagai "articles/xxx.jpg"
    public function setFeaturedImageAttribute($value): void
    {
        if (!$value) { $this->attributes['featured_image'] = null; return; }
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            $this->attributes['featured_image'] = $value; return;
        }
        $this->attributes['featured_image'] = Str::of($value)
            ->ltrim('/')
            ->replaceFirst('storage/', '')
            ->replaceFirst('public/', '')
            ->replaceFirst('uploads/articles/', 'articles/')
            ->value();
    }

    /**
     * Get formatted content - NEW ACCESSOR
     */
    public function getFormattedContentAttribute()
    {
        if (class_exists('\App\Helpers\ArticleHelper')) {
            return ArticleHelper::formatContent($this->content);
        }

        // Basic formatting if helper doesn't exist
        $content = $this->content;

        // Add responsive classes to images
        $content = preg_replace('/<img/', '<img class="img-fluid rounded" loading="lazy"', $content);

        // Add alt text to images without it
        $content = preg_replace('/<img(?![^>]*alt=)/', '<img alt="GymFit Pro Content"', $content);

        // Fix paragraphs
        $content = preg_replace('/\n\n/', '</p><p>', $content);
        if (!str_starts_with($content, '<p>')) {
            $content = '<p>' . $content . '</p>';
        }

        return $content;
    }

    /**
     * Increment views
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get route key name for model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get excerpt with custom length
     */
    public function getExcerpt($length = 160)
    {
        if ($this->excerpt) {
            return Str::limit($this->excerpt, $length);
        }
        return Str::limit(strip_tags($this->content ?? ''), $length);
    }

    /**
     * Check if article is active
     */
    public function isActive()
    {
        return $this->is_active;
    }

    /**
     * Check if the article is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Activate article
     */
    public function activate()
    {
        $this->update(['is_active' => true]);
    }

    /**
     * Deactivate article
     */
    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }

    /**
     * Get SEO meta description
     */
    public function getSeoDescriptionAttribute()
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }
        return $this->getExcerpt(155) . ' - GymFit Pro Fitness Center Tangerang';
    }

    /**
     * Get SEO title
     */
    public function getSeoTitleAttribute()
    {
        if ($this->meta_title && $this->meta_title !== $this->title) {
            return $this->meta_title . ' - GymFit Pro';
        }
        return $this->title . ' - GymFit Pro Fitness Center Tangerang';
    }
}
