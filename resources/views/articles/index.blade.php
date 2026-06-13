@extends('layouts.public')

@section('title', 'All Articles — GymPulse')
@section('meta_description', 'Browse our full archive of fitness articles, training guides, nutrition science, and performance editorial.')

@section('content')

    {{-- HERO --}}
    <section style="background: #EDEAE2; padding: 140px 0 60px;">
        <div class="container-premium">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                        <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Full Archive</span>
                    </div>
                    <h1 style="font-family: 'Playfair Display', serif; font-size: clamp(40px, 6vw, 72px); font-weight: 700; color: #111; line-height: 1.05; margin: 0;">
                        @if(request('search'))
                            Results for "{{ request('search') }}"
                        @else
                            All Articles
                        @endif
                    </h1>
                </div>

                {{-- Search --}}
                <form method="GET" action="{{ route('articles.index') }}" style="min-width: 280px;">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); color: #a0896a; font-size: 13px;"></i>
                        <input type="text" name="search" placeholder="Search articles..." value="{{ request('search') }}"
                               style="width: 100%; background: transparent; border: 0; border-bottom: 1px solid rgba(0,0,0,0.18); padding: 10px 0 10px 24px; font-size: 14px; color: #111; font-family: 'Inter', sans-serif; outline: none;">
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- FILTER TABS --}}
    <section style="background: #EDEAE2; padding: 0 0 48px;">
        <div class="container-premium">
            <div style="border-top: 1px solid rgba(0,0,0,0.1); padding-top: 32px;">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('articles.index') }}"
                       style="padding: 8px 20px; font-size: 13px; font-weight: 500; font-family: 'Inter', sans-serif; text-decoration: none; border: 1px solid {{ !request('category') ? '#111' : 'rgba(0,0,0,0.15)' }}; background: {{ !request('category') ? '#111' : 'transparent' }}; color: {{ !request('category') ? '#fff' : '#555' }}; border-radius: 999px; transition: all 0.2s;">
                        All
                    </a>
                    @php
                        $filterCategories = \App\Models\Category::withCount('publishedArticles')->orderBy('name')->get();
                    @endphp
                    @foreach($filterCategories as $cat)
                    <a href="{{ route('articles.index', ['category' => $cat->slug]) }}"
                       style="padding: 8px 20px; font-size: 13px; font-weight: 500; font-family: 'Inter', sans-serif; text-decoration: none; border: 1px solid {{ request('category') === $cat->slug ? '#111' : 'rgba(0,0,0,0.2)' }}; background: {{ request('category') === $cat->slug ? '#111' : 'transparent' }}; color: {{ request('category') === $cat->slug ? '#fff' : '#444' }}; border-radius: 999px; transition: all 0.2s;">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ARTICLES GRID --}}
    <section style="background: #EDEAE2; padding: 0 0 100px;">
        <div class="container-premium">
            @if($articles->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-14">
                    @foreach($articles as $article)
                    @php $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200)); @endphp
                    <article class="group">
                        @if($article->image)
                        <div class="relative overflow-hidden" style="aspect-ratio: 4/3; margin-bottom: 20px;">
                            @if($article->category)
                            <span class="absolute top-4 left-4 z-10"
                                  style="font-size: 10px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: #fff; background: rgba(20,20,20,0.7); padding: 5px 10px; font-family: 'Inter', sans-serif; backdrop-filter: blur(4px);">
                                {{ $article->category->name }}
                            </span>
                            @endif
                            <a href="{{ route('articles.show', $article->slug) }}">
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-700">
                            </a>
                        </div>
                        @endif
                        <div>
                            @if($article->category)
                            <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif; margin-bottom: 8px;">
                                {{ $article->category->name }}
                            </p>
                            @endif
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #111; line-height: 1.3; margin-bottom: 10px;">
                                <a href="{{ route('articles.show', $article->slug) }}" style="color: inherit; text-decoration: none;">{{ $article->title }}</a>
                            </h3>
                            @if($article->excerpt)
                            <p style="font-size: 13px; color: #7a6a54; line-height: 1.65; font-family: 'Inter', sans-serif; margin-bottom: 14px;">{{ Str::limit($article->excerpt, 90) }}</p>
                            @endif
                            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(0,0,0,0.08); padding-top: 12px; margin-top: 4px;">
                                <p style="font-size: 12px; color: #6b5b45; font-family: 'Inter', sans-serif; font-weight: 500;">{{ $article->author }}</p>
                                <p style="font-size: 11px; color: #a0896a; font-family: 'Inter', sans-serif;">{{ $readTime }} min</p>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                @if($articles->hasPages())
                    <div style="margin-top: 64px; padding-top: 40px; border-top: 1px solid rgba(0,0,0,0.08);">
                        {{ $articles->withQueryString()->links() }}
                    </div>
                @endif

            @else
                <div style="text-align: center; padding: 80px 0;">
                    <p style="font-family: 'Playfair Display', serif; font-size: 24px; color: #111; margin-bottom: 12px;">No articles found</p>
                    <p style="font-size: 14px; color: #a0896a; font-family: 'Inter', sans-serif; margin-bottom: 24px;">
                        @if(request('search'))
                            No articles match "{{ request('search') }}". Try different keywords.
                        @else
                            No articles available yet. Check back soon.
                        @endif
                    </p>
                    @if(request('search'))
                        <a href="{{ route('articles.index') }}" style="font-size: 12px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #111; text-decoration: none; font-family: 'Inter', sans-serif; border-bottom: 1px solid #111; padding-bottom: 2px;">
                            Clear Search
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

@endsection
