<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    // Ambil 3 artikel terbaru yang aktif
        $articles = Article::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        // Kirim ke view
        return view('welcome', compact('articles'));
}

}
