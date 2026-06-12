@extends('layouts.public')

@section('title', 'Articles - GymPulse')
@section('meta_title', 'Articles - GymPulse')
@section('meta_description', 'Browse our collection of fitness articles, workout guides, nutrition tips, and healthy lifestyle advice.')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100">
                    <i class="fas fa-newspaper text-indigo-500 mr-2"></i>Articles
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    @if(request('search'))
                        Search results for "<strong>{{ request('search') }}</strong>"
                    @elseif(request('category'))
                        Showing articles in selected category
                    @else
                        Explore our latest fitness and health content
                    @endif
                </p>
            </div>

            <form method="GET" action="{{ route('articles.index') }}" class="flex gap-2">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" placeholder="Search articles..." value="{{ request('search') }}"
                       class="w-full md:w-64 px-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        @if(request('search'))
            <div class="mb-6">
                <a href="{{ route('articles.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                    <i class="fas fa-times mr-1"></i>Clear search
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
                <x-public.article-card :article="$article" />
            @empty
                <div class="col-span-full text-center py-16">
                    <i class="fas fa-newspaper text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400 mb-2">No articles found</h3>
                    <p class="text-gray-500 dark:text-gray-500 mb-4">
                        @if(request('search'))
                            No articles match your search. Try different keywords.
                        @else
                            No articles available yet.
                        @endif
                    </p>
                    @if(request('search'))
                        <a href="{{ route('articles.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">
                            View all articles
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="mt-8">
                {{ $articles->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
