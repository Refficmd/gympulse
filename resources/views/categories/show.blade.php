@extends('layouts.public')

@section('title', $category->name . ' - GymPulse')
@section('meta_title', $category->name . ' - GymPulse')
@section('meta_description', 'Browse all articles in the ' . $category->name . ' category. Find expert fitness tips, guides, and advice.')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                <i class="{{ $category->icon }} text-2xl text-indigo-600 dark:text-indigo-400"></i>
            </div>
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100">
                    {{ $category->name }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
                <x-public.article-card :article="$article" />
            @empty
                <div class="col-span-full text-center py-16">
                    <i class="fas fa-newspaper text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400 mb-2">No articles yet</h3>
                    <p class="text-gray-500 dark:text-gray-500">No articles in this category yet. Check back later.</p>
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@endsection
