<?php

namespace App\Helpers;

use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class ArticleHelper
{
    /**
     * Upload and process featured image - FIXED
     */
    public static function uploadFeaturedImage(UploadedFile $file, ?string $oldImage = null): ?string
    {
        try {
            // Hapus lama (hanya jika memang path storage, bukan URL)
            if ($oldImage && !filter_var($oldImage, FILTER_VALIDATE_URL)) {
                // normalisasi ke format storage disk
                $old = str($oldImage)
                    ->ltrim('/')
                    ->replaceFirst('storage/', '')
                    ->replaceFirst('public/', '')
                    ->replaceFirst('uploads/articles/', 'articles/')
                    ->value();
                Storage::disk('public')->delete($old);
            }

            $filename = now()->format('Y-m-d-H-i-s') . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            // Simpan ke storage/app/public/articles
            $path = $file->storeAs('articles', $filename, 'public'); // "articles/xxxx.jpg"
            return $path;
        } catch (\Throwable $e) {
            Log::error('Failed to upload featured image: '.$e->getMessage());
            return null;
        }
    }

    public static function deleteImage(?string $path): void
    {
        if (!$path || filter_var($path, FILTER_VALIDATE_URL)) return;

        $normalized = str($path)
            ->ltrim('/')
            ->replaceFirst('storage/', '')
            ->replaceFirst('public/', '')
            ->replaceFirst('uploads/articles/', 'articles/')
            ->value();

        Storage::disk('public')->delete($normalized);
    }

    /**
     * Generate SEO-friendly slug
     */
    public static function generateSlug($title, $id = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (Article::where('slug', $slug)->when($id, function ($query, $id) {
            return $query->where('id', '!=', $id);
        })->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Generate meta description from content
     */
    public static function generateMetaDescription($content, $length = 160)
    {
        $cleanContent = strip_tags($content);
        $cleanContent = preg_replace('/\s+/', ' ', $cleanContent);
        $description = Str::limit(trim($cleanContent), $length - 25); // Reserve space for site name
        return $description . ' - GymFit Pro Fitness Center';
    }

    /**
     * Extract keywords from content with fitness focus
     */
    public static function extractKeywords($content, $title = '', $limit = 15)
    {
        $text = $title . ' ' . strip_tags($content);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s]/', '', $text);

        // Priority fitness keywords
        $fitnessKeywords = [
            'gymfit pro', 'fitness center', 'gym tangerang', 'fitness tangerang',
            'workout', 'exercise', 'training', 'gym', 'fitness', 'muscle', 'bodybuilding',
            'cardio', 'weight', 'strength', 'health', 'diet', 'nutrition', 'protein',
            'olahraga', 'latihan', 'kebugaran', 'sehat', 'tubuh', 'otot', 'diet',
            'personal trainer', 'membership', 'yoga', 'zumba', 'spinning'
        ];

        // Common words to exclude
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

        $wordCount = [];
        foreach ($words as $word) {
            if (in_array($word, $fitnessKeywords)) {
                $wordCount[$word] = ($wordCount[$word] ?? 0) + 3; // Higher priority
            } else {
                $wordCount[$word] = ($wordCount[$word] ?? 0) + 1;
            }
        }

        arsort($wordCount);
        $keywords = array_slice(array_keys($wordCount), 0, $limit - 3);

        // Always include these primary keywords
        array_unshift($keywords, 'gymfit pro', 'fitness center tangerang', 'gym terbaik');

        return implode(', ', array_unique($keywords));
    }

    /**
     * Get article statistics
     */
    public static function getStatistics()
    {
        try {
            return [
                'total' => Article::count(),
                'active' => Article::where('is_active', true)->count(),
                'inactive' => Article::where('is_active', false)->count(),
                'total_views' => Article::sum('views') ?: 0,
                'recent' => Article::where('created_at', '>=', now()->subDays(7))->count(),
            ];
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'total_views' => 0,
                'recent' => 0,
            ];
        }
    }

    /**
     * Get popular articles
     */
    public static function getPopularArticles($limit = 5)
    {
        try {
            return Article::where('is_active', true)
                ->orderBy('views', 'desc')
                ->limit($limit)
                ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }

    /**
     * Get latest articles
     */
    public static function getLatestArticles($limit = 6)
    {
        try {
            return Article::where('is_active', true)
                ->latest()
                ->limit($limit)
                ->get();
        } catch (\Exception $e) {
            Log::error('Error getting latest articles: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get related articles - IMPROVED untuk memastikan artikel yang sedang dibuka tidak muncul
     */
    public static function getRelatedArticles($currentArticle, $limit = 3)
    {
        try {
            // Extract keywords from title for better matching
            $keywords = explode(' ', $currentArticle->title);
            $keywords = array_filter($keywords, function ($word) {
                return strlen($word) > 3;
            });

            // Also get keywords from meta_keywords if available
            if ($currentArticle->meta_keywords) {
                $metaKeywords = explode(',', $currentArticle->meta_keywords);
                $metaKeywords = array_map('trim', $metaKeywords);
                $keywords = array_merge($keywords, $metaKeywords);
            }

            $relatedArticles = collect();

            if (!empty($keywords)) {
                // First priority: Articles with similar keywords in title, content, or meta_keywords
                $query = Article::where('is_active', true)
                    ->where('id', '!=', $currentArticle->id); // EXCLUDE current article

                $query->where(function ($q) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $keyword = trim($keyword);
                        if (strlen($keyword) > 2) {
                            $q->orWhere('title', 'LIKE', "%{$keyword}%")
                              ->orWhere('content', 'LIKE', "%{$keyword}%")
                              ->orWhere('meta_keywords', 'LIKE', "%{$keyword}%")
                              ->orWhere('excerpt', 'LIKE', "%{$keyword}%");
                        }
                    }
                });

                $relatedArticles = $query->orderBy('views', 'desc')
                                        ->orderBy('created_at', 'desc')
                                        ->limit($limit)
                                        ->get();
            }

            // If we don't have enough related articles, fill with latest articles
            if ($relatedArticles->count() < $limit) {
                $remainingLimit = $limit - $relatedArticles->count();
                $existingIds = $relatedArticles->pluck('id')->toArray();
                $existingIds[] = $currentArticle->id; // Also exclude current article

                $additionalArticles = Article::where('is_active', true)
                    ->whereNotIn('id', $existingIds)
                    ->orderBy('views', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->limit($remainingLimit)
                    ->get();

                $relatedArticles = $relatedArticles->merge($additionalArticles);
            }

            return $relatedArticles;

        } catch (\Exception $e) {
            Log::error('Error getting related articles: ' . $e->getMessage());

            // Fallback: return latest articles excluding current one
            return Article::where('is_active', true)
                ->where('id', '!=', $currentArticle->id)
                ->latest()
                ->limit($limit)
                ->get();
        }
    }

    /**
     * Format content for display with SEO optimization - IMPROVED
     */
    public static function formatContent($content)
    {
        if (empty($content)) {
            return '';
        }

        // Clean and format content
        $content = trim($content);

        // Fix line breaks and paragraphs
        $content = preg_replace('/\r\n|\r|\n/', "\n", $content);
        $content = preg_replace('/\n\s*\n/', "\n\n", $content);

        // Convert double line breaks to paragraphs if not already wrapped
        if (!preg_match('/<p[^>]*>/', $content)) {
            $paragraphs = explode("\n\n", $content);
            $paragraphs = array_map('trim', $paragraphs);
            $paragraphs = array_filter($paragraphs);

            $formattedParagraphs = [];
            foreach ($paragraphs as $paragraph) {
                if (!empty($paragraph)) {
                    // Convert single line breaks to <br> within paragraphs
                    $paragraph = nl2br($paragraph);
                    $formattedParagraphs[] = '<p>' . $paragraph . '</p>';
                }
            }
            $content = implode("\n", $formattedParagraphs);
        }

        // Add classes to images for responsive design
        $content = preg_replace('/<img/', '<img class="img-fluid rounded shadow-sm" loading="lazy"', $content);

        // Add alt text to images without it
        $content = preg_replace('/<img(?![^>]*alt=)/', '<img alt="GymFit Pro Fitness Content"', $content);

        // Add target="_blank" to external links
        $content = preg_replace_callback(
            '/<a\s+(?:[^>]*?\s+)?href=(["\'])([^"\']*)\1/i',
            function ($matches) {
                $url = $matches[2];
                if (filter_var($url, FILTER_VALIDATE_URL) && !str_contains($url, config('app.url'))) {
                    return str_replace('<a ', '<a target="_blank" rel="noopener noreferrer" ', $matches[0]);
                }
                return $matches[0];
            },
            $content
        );

        // Improve heading structure
        $content = preg_replace('/<h([1-6])([^>]*)>/', '<h$1$2 class="article-heading">', $content);

        // Add classes to lists
        $content = preg_replace('/<ul>/', '<ul class="article-list">', $content);
        $content = preg_replace('/<ol>/', '<ol class="article-list-ordered">', $content);

        // Add classes to blockquotes
        $content = preg_replace('/<blockquote>/', '<blockquote class="article-quote">', $content);

        return $content;
    }

    /**
     * Generate structured data for SEO
     */
    public static function generateStructuredData($article)
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->meta_description ?? $article->excerpt,
            'image' => [
                '@type' => 'ImageObject',
                'url' => $article->featured_image_url,
                'width' => 1200,
                'height' => 630
            ],
            'datePublished' => $article->created_at->toISOString(),
            'dateModified' => $article->updated_at->toISOString(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'GymFit Pro',
                'url' => config('app.url')
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'GymFit Pro',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('assets/logo/logo-gymfit.png'),
                    'width' => 60,
                    'height' => 60
                ]
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => route('artikel.show', $article->slug)
            ],
            'about' => [
                '@type' => 'Thing',
                'name' => 'Fitness dan Kesehatan'
            ],
            'keywords' => $article->meta_keywords,
            'articleSection' => 'Fitness & Health',
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'GymFit Pro',
                'url' => config('app.url')
            ]
        ];
    }

    /**
     * Upload image for content editor - FIXED
     */
    public static function uploadContentImage(UploadedFile $file)
    {
        try {
            // Create uploads directory if it doesn't exist
            $uploadPath = public_path('uploads/articles/content');
            if (!file_exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            // Generate unique filename
            $filename = date('Y-m-d-H-i-s') . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

            // Store file
            $file->move($uploadPath, $filename);

            // Return full URL for editor
            return asset('uploads/articles/content/' . $filename);
        } catch (\Exception $e) {
            Log::error('Failed to upload content image: ' . $e->getMessage());
            return null;
        }
    }
}
