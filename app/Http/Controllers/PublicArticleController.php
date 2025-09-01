<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Helpers\ArticleHelper;
use Illuminate\Http\Request;

class PublicArticleController extends Controller
{
    /**
     * Display the specified article
     */
    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Increment views
        $article->incrementViews();

        // Get related articles
        $relatedArticles = ArticleHelper::getRelatedArticles($article, 3);

        // Generate structured data for SEO
        $structuredData = ArticleHelper::generateStructuredData($article);

        return view('artikel.detail', compact('article', 'relatedArticles', 'structuredData'));
    }

    /**
     * Display articles list
     */
    public function index(Request $request)
    {
        $query = Article::where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('content', 'LIKE', "%{$search}%")
                ->orWhere('excerpt', 'LIKE', "%{$search}%")
                ->orWhere('meta_keywords', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category); // sesuaikan nama kolom jika berbeda
        }

        $sortBy = in_array($request->get('sort_by', 'created_at'), ['created_at','title','views'])
                ? $request->get('sort_by', 'created_at') : 'created_at';
        $sortOrder = $request->get('sort_order', 'desc');

        $articles = $query->orderBy($sortBy, $sortOrder)
                        ->paginate(9)
                        ->withQueryString();

        $popularArticles = ArticleHelper::getPopularArticles(5);
        $recentArticles  = ArticleHelper::getLatestArticles(5);

        return view('artikel.index', compact('articles','popularArticles','recentArticles'));
    }


    /**
     * Get articles for AJAX requests (for infinite scroll, etc.)
     */
    public function getArticles(Request $request)
    {
        $query = Article::where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%")
                    ->orWhere('excerpt', 'LIKE', "%{$search}%");
            });
        }

        $articles = $query->latest()
            ->paginate(6)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $articles->items(),
            'pagination' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'has_more' => $articles->hasMorePages()
            ]
        ]);
    }
}
