<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Helpers\ArticleHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        // ====== Statistik (global, tidak terpengaruh filter) ======
        $statistics = [
            'total'       => Article::count(),
            'active'      => Article::where('is_active', true)->count(),
            'inactive'    => Article::where('is_active', false)->count(),
            'total_views' => (int) Article::sum('views'),
        ];

        // ====== Listing (terpengaruh filter & sorting dari request) ======
        $articles = Article::query();

        // Filter by status
        if ($request->filled('status')) {
            $articles->where('is_active', $request->status === 'active');
        }

        // Search by title or slug
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $articles->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', "%{$searchTerm}%")
                      ->orWhere('slug', 'like', "%{$searchTerm}%");
            });
        }

        // Sorting (sesuai <select name="sort_by"> pada Blade)
        $sortBy = $request->string('sort_by')->toString() ?: 'created_at';
        switch ($sortBy) {
            case 'title':
                $articles->orderBy('title', 'asc');
                break;
            case 'views':
                $articles->orderBy('views', 'desc');
                break;
            case 'created_at':
            default:
                $articles->orderBy('created_at', 'desc');
                break;
        }

        // Paginate + pertahankan query string supaya filter tidak hilang saat pindah halaman
        $articles = $articles->paginate(10)->withQueryString();

        // Kirim ke view (sekarang $statistics tersedia)
        return view('dashboard.articles.index', compact('articles', 'statistics'));
    }
    /**
     * Show the form for creating a new article
     */
    public function create()
    {
        return view('dashboard.articles.create');
    }

    /**
     * Store a newly created article in storage - FIXED
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'slug'            => 'nullable|string|max:255|unique:articles,slug',
            'excerpt'         => 'nullable|string|max:500',
            'content'         => 'required|string',
            'featured_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'meta_title'      => 'nullable|string|max:255',
            'meta_description'=> 'nullable|string|max:160',
            'meta_keywords'   => 'nullable|string|max:255',
            'is_active'       => 'boolean'
        ]);

        // Slug & meta otomatis
        $validated['slug']             = $validated['slug'] ?? ArticleHelper::generateSlug($validated['title']);
        $validated['meta_title']       = $validated['meta_title'] ?? $validated['title'];
        $validated['meta_description'] = $validated['meta_description'] ?? ArticleHelper::generateMetaDescription($validated['content']);
        $validated['meta_keywords']    = $validated['meta_keywords'] ?? ArticleHelper::extractKeywords($validated['content'], $validated['title']);
        $validated['excerpt']          = $validated['excerpt'] ?? ArticleHelper::generateMetaDescription($validated['content'], 160);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['views']     = 0;

        // Upload ke storage disk 'public'
        if ($request->hasFile('featured_image')) {
            $path = ArticleHelper::uploadFeaturedImage($request->file('featured_image'));
            if ($path) {
                $validated['featured_image'] = $path; // simpan "articles/xxx.jpg"
            }
        }

        Article::create($validated);

        return redirect()->route('dashboard.articles.index')
            ->with('success', 'Artikel berhasil dibuat dan gambar disimpan ke storage.');
    }

    /**
     * Display the specified article - FIXED dengan increment views
     */
    public function show(Article $article)
    {
        // Increment views untuk artikel
        $article->incrementViews();

        $relatedArticles = ArticleHelper::getRelatedArticles($article);

        return view('dashboard.articles.show', compact('article', 'relatedArticles'));
    }

    /**
     * Show the form for editing the specified article
     */
    public function edit(Article $article)
    {
        return view('dashboard.articles.edit', compact('article'));
    }

    /**
     * Update the specified article in storage - FIXED
     */
    public function update(Request $request, Article $article)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        // Generate slug if not provided
        if (empty($validatedData['slug'])) {
            $validatedData['slug'] = ArticleHelper::generateSlug($validatedData['title'], $article->id);
        }

        // Handle featured image upload - FIXED
        if ($request->hasFile('featured_image')) {
            $uploadedImage = ArticleHelper::uploadFeaturedImage(
                $request->file('featured_image'),
                $article->featured_image
            );
            if ($uploadedImage) {
                $validatedData['featured_image'] = $uploadedImage;
            }
        }

        $article->update($validatedData);

        return redirect()->route('dashboard.articles.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified article from storage
     */
    public function destroy(Article $article)
    {
        // Delete featured image if exists
        if ($article->featured_image) {
            ArticleHelper::deleteImage($article->featured_image);
        }

        $article->delete();

        return redirect()->route('dashboard.articles.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    /**
     * Toggle article active status
     */
    public function toggleStatus(Article $article)
    {
        $article->update([
            'is_active' => !$article->is_active
        ]);

        $status = $article->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Artikel berhasil {$status}!");
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'articles' => 'required|array|min:1',
            'articles.*' => 'exists:articles,id'
        ]);

        $articles = Article::whereIn('id', $request->articles);

        switch ($request->action) {
            case 'delete':
                $articles->each(function ($article) {
                    if ($article->featured_image) {
                        ArticleHelper::deleteImage($article->featured_image);
                    }
                });
                $count = $articles->count();
                $articles->delete();
                $message = "{$count} artikel berhasil dihapus!";
                break;

            case 'activate':
                $count = $articles->update(['is_active' => true]);
                $message = "{$count} artikel berhasil diaktifkan!";
                break;

            case 'deactivate':
                $count = $articles->update(['is_active' => false]);
                $message = "{$count} artikel berhasil dinonaktifkan!";
                break;
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Upload image via AJAX for editor
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        if ($request->hasFile('file')) {
            $imageUrl = ArticleHelper::uploadContentImage($request->file('file'));

            if ($imageUrl) {
                return response()->json([
                    'success' => true,
                    'url' => $imageUrl
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal upload gambar'
        ], 500);
    }

    /**
     * Frontend article detail - PUBLIC dengan view counter dan related articles yang benar
     */
    public function publicShow($slug)
    {
        // Find article by slug
        $article = Article::where('slug', $slug)->firstOrFail();

        // Check if article is active
        if (!$article->is_active) {
            abort(404);
        }

        // Increment views
        $article->incrementViews();

        // Get related articles (excluding current article)
        $relatedArticles = ArticleHelper::getRelatedArticles($article, 3);

        return view('artikel.detail', compact('article', 'relatedArticles'));
    }
}
