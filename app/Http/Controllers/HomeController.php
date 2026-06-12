<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArticles = Article::published()
            ->featured()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestArticles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->take(6)
            ->get();

        $categories = Category::withCount('articles')->get();

        $stats = [
            'articles'    => Article::published()->count(),
            'categories'  => Category::count(),
            'authors'     => Article::published()->distinct('author')->count('author'),
            'views'       => Article::published()->sum('views'),
        ];

        return view('home', compact('featuredArticles', 'latestArticles', 'categories', 'stats'));
    }
}
