@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-100 dark:bg-indigo-900/50 rounded-lg">
                    <i class="fas fa-newspaper text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Articles</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $stats['total_articles'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-green-100 dark:bg-green-900/50 rounded-lg">
                    <i class="fas fa-tags text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Categories</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $stats['total_categories'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-yellow-100 dark:bg-yellow-900/50 rounded-lg">
                    <i class="fas fa-star text-yellow-600 dark:text-yellow-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Featured</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $stats['featured_articles'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-100 dark:bg-blue-900/50 rounded-lg">
                    <i class="fas fa-eye text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Views</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ number_format($stats['total_views']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Recent Articles</h3>
        </div>
        <div class="p-6">
            @if ($recentArticles->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                                <th class="pb-3 font-medium">Title</th>
                                <th class="pb-3 font-medium">Category</th>
                                <th class="pb-3 font-medium">Author</th>
                                <th class="pb-3 font-medium">Views</th>
                                <th class="pb-3 font-medium">Published</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentArticles as $article)
                                <tr class="border-b border-gray-100 dark:border-gray-700/50">
                                    <td class="py-3 text-gray-800 dark:text-gray-200">{{ Str::limit($article->title, 40) }}</td>
                                    <td class="py-3 text-gray-600 dark:text-gray-400">{{ $article->category->name }}</td>
                                    <td class="py-3 text-gray-600 dark:text-gray-400">{{ $article->author }}</td>
                                    <td class="py-3 text-gray-600 dark:text-gray-400">{{ number_format($article->views) }}</td>
                                    <td class="py-3 text-gray-600 dark:text-gray-400">{{ $article->published_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center py-8">No articles yet</p>
            @endif
        </div>
    </div>
@endsection
