@extends('layouts.public')

@section('title', ($article->meta_title ?: $article->title) . ' - GymPulse')
@section('meta_title', $article->meta_title ?: $article->title)
@section('meta_description', $article->meta_description ?: $article->excerpt)

@section('content')
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($article->category)
            <a href="{{ route('categories.show', $article->category->slug) }}"
               class="inline-flex items-center px-3 py-1 text-sm font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 rounded-full mb-4">
                <i class="{{ $article->category->icon }} mr-1"></i>
                {{ $article->category->name }}
            </a>
        @endif

        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-gray-100 leading-tight mb-4">
            {{ $article->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-8">
            <span>
                <i class="far fa-user mr-1"></i>{{ $article->author }}
            </span>
            <span>
                <i class="far fa-calendar mr-1"></i>{{ $article->published_at->format('F d, Y') }}
            </span>
            <span>
                <i class="far fa-eye mr-1"></i>{{ number_format($article->views) }} views
            </span>
        </div>

        @if($article->image)
            <div class="mb-8 rounded-xl overflow-hidden">
                <img src="{{ $article->image_url }}"
                     alt="{{ $article->title }}"
                     class="w-full h-auto object-cover max-h-[500px]">
            </div>
        @endif

        <div class="prose prose-gray dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-indigo-600 dark:prose-a:text-indigo-400 prose-img:rounded-lg">
            {!! $article->content !!}
        </div>

        @if($article->meta_title || $article->meta_description)
            <div class="mt-8 p-4 bg-gray-100 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-2">SEO Meta</h3>
                @if($article->meta_title)
                    <p class="text-xs text-gray-600 dark:text-gray-400"><strong>Title:</strong> {{ $article->meta_title }}</p>
                @endif
                @if($article->meta_description)
                    <p class="text-xs text-gray-600 dark:text-gray-400"><strong>Description:</strong> {{ $article->meta_description }}</p>
                @endif
            </div>
        @endif
    </article>

    @if($relatedArticles->count())
        <section class="bg-gray-100 dark:bg-gray-800/50 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-8">
                    <i class="fas fa-link text-indigo-500 mr-2"></i>Related Articles
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedArticles as $related)
                        <x-public.article-card :article="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
