@extends('layouts.public')

@section('title', 'GymPulse - Your Fitness & Health Resource')
@section('meta_title', 'GymPulse - Your Fitness & Health Resource')
@section('meta_description', 'Discover expert fitness tips, workout guides, nutrition advice, and healthy lifestyle articles at GymPulse. Transform your body, transform your life.')

@section('content')
    {{-- Hero --}}
    <section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-cyan-500 text-white">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="max-w-2xl">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Transform Your Body, <br>
                    <span class="text-cyan-200">Transform Your Life</span>
                </h1>
                <p class="text-lg md:text-xl text-white/80 mb-8 leading-relaxed">
                    Your ultimate source for expert fitness tips, science-backed workout guides,
                    nutrition advice, and healthy lifestyle inspiration.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-newspaper mr-2"></i>
                        Explore Articles
                    </a>
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center px-6 py-3 border-2 border-white/40 text-white font-semibold rounded-lg hover:bg-white/10 transition">
                        <i class="fas fa-info-circle mr-2"></i>
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Articles --}}
    @if($featuredArticles->count())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100">
                        <i class="fas fa-star text-yellow-400 mr-2"></i>Featured Articles
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Hand-picked content for you</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredArticles as $article)
                    <x-public.article-card :article="$article" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Latest Articles --}}
    @if($latestArticles->count())
        <section class="bg-gray-100 dark:bg-gray-800/50 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100">
                            <i class="fas fa-clock text-indigo-500 mr-2"></i>Latest Articles
                        </h2>
                        <p class="text-gray-500 dark:text-gray-400 mt-1">Stay up to date with our newest content</p>
                    </div>
                    <a href="{{ route('articles.index') }}"
                       class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                        View All
                        <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($latestArticles as $article)
                        <x-public.article-card :article="$article" />
                    @endforeach
                </div>

                <div class="text-center mt-8 sm:hidden">
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center px-6 py-3 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                        View All Articles
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Categories --}}
    @if($categories->count())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100">
                    <i class="fas fa-tags text-indigo-500 mr-2"></i>Browse Categories
                </h2>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Find articles by topic</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="flex flex-col items-center p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md transition-all group">
                        <i class="{{ $category->icon }} text-3xl text-indigo-500 dark:text-indigo-400 group-hover:scale-110 transition-transform mb-3"></i>
                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100 text-center">{{ $category->name }}</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $category->articles_count }} articles</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Statistics --}}
    <section class="bg-indigo-600 dark:bg-indigo-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white">{{ $stats['articles'] }}</div>
                    <div class="text-indigo-200 text-sm mt-1">
                        <i class="fas fa-newspaper mr-1"></i>Articles
                    </div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white">{{ $stats['categories'] }}</div>
                    <div class="text-indigo-200 text-sm mt-1">
                        <i class="fas fa-tags mr-1"></i>Categories
                    </div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white">{{ $stats['authors'] }}</div>
                    <div class="text-indigo-200 text-sm mt-1">
                        <i class="fas fa-users mr-1"></i>Authors
                    </div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-white">{{ number_format($stats['views']) }}</div>
                    <div class="text-indigo-200 text-sm mt-1">
                        <i class="fas fa-eye mr-1"></i>Views
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Newsletter --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-8 md:p-12 text-center text-white">
            <h2 class="text-2xl md:text-3xl font-bold mb-3">
                <i class="fas fa-envelope mr-2"></i>Stay Connected
            </h2>
            <p class="text-white/80 mb-6 max-w-lg mx-auto">
                Get the latest fitness tips, workout guides, and nutrition advice delivered straight to your inbox.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="email" placeholder="Enter your email"
                       class="w-full px-4 py-3 text-gray-800 rounded-lg focus:ring-2 focus:ring-white/50 focus:outline-none">
                <button class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-gray-100 transition whitespace-nowrap">
                    <i class="fas fa-paper-plane mr-2"></i>Subscribe
                </button>
            </div>
            <p class="text-white/60 text-xs mt-3">No spam. Unsubscribe anytime.</p>
        </div>
    </section>
@endsection
