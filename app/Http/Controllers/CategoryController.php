<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $articles = $category->publishedArticles()
            ->with('category')
            ->paginate(9);

        return view('categories.show', compact('category', 'articles'));
    }
}
