<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_articles'  => Article::count(),
            'total_categories'=> Category::count(),
            'featured_articles'=> Article::featured()->count(),
            'total_views'     => Article::sum('views'),
        ];

        $recentArticles = Article::with('category')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentArticles'));
    }
}
