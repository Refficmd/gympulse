@extends('layouts.public')

@section('title', 'GymPulse — Premium Fitness Editorial')
@section('meta_description', 'Premium fitness editorial for athletes who think — evidence-based, independently written, uncompromised.')

@section('content')
    {{-- HERO --}}
    <section class="relative min-h-screen flex items-center overflow-hidden" style="background: #0a0a0a;">
        {{-- Background image --}}
        @php $featuredForHero = $featuredArticles->first(); @endphp
        @if($featuredForHero && $featuredForHero->image)
            <div class="absolute inset-0" style="background-image: url('{{ $featuredForHero->image_url }}'); background-size: cover; background-position: center right; opacity: 0.55;"></div>
        @else
            <div class="absolute inset-0" style="background: linear-gradient(135deg, #111 0%, #1a1a1a 100%);"></div>
        @endif
        <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(5,5,5,0.88) 0%, rgba(5,5,5,0.6) 55%, rgba(5,5,5,0.15) 100%);"></div>
        <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.0) 60%, rgba(10,10,10,0.5) 100%);"></div>

        <div class="relative container-premium w-full" style="padding-top: 130px; padding-bottom: 80px;">
            {{-- Eyebrow --}}
            <div class="flex items-center gap-3 mb-8">
                <div style="width: 40px; height: 1px; background: rgba(255,255,255,0.4);"></div>
                <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.22em; text-transform: uppercase; color: rgba(255,255,255,0.55); font-family: 'Inter', sans-serif;">Premium Fitness Editorial</span>
            </div>

            {{-- Giant headline --}}
            <h1 class="font-serif" style="font-family: 'Playfair Display', serif; font-size: clamp(60px, 8vw, 110px); line-height: 1.0; color: #fff; font-weight: 700; margin-bottom: 16px; max-width: 700px;">
                Where<br>
                Performance<br>
                <em style="color: #c8a96e; font-style: italic;">Meets</em><br>
                Understanding
            </h1>

            {{-- Sub-copy --}}
            <p style="color: rgba(255,255,255,0.6); font-size: 16px; line-height: 1.6; max-width: 380px; margin-bottom: 48px; font-family: 'Inter', sans-serif;">
                Premium editorial on training, nutrition, recovery, and the science of human performance.
            </p>

            {{-- CTAs --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('articles.index') }}"
                   style="display: inline-flex; align-items: center; gap: 10px; padding: 14px 28px; background: #fff; color: #111; font-size: 13px; font-weight: 500; font-family: 'Inter', sans-serif; text-decoration: none; transition: background 0.2s;">
                    Explore Articles &nbsp;→
                </a>
                <a href="{{ route('about') }}"
                   style="display: inline-flex; align-items: center; padding: 14px 28px; background: rgba(30,30,30,0.8); color: rgba(255,255,255,0.85); font-size: 13px; font-weight: 500; font-family: 'Inter', sans-serif; text-decoration: none; border: 1px solid rgba(255,255,255,0.15); transition: background 0.2s;">
                    Our Story
                </a>
            </div>
        </div>
    </section>

    {{-- FEATURED ARTICLES —— "This Week's Features" --}}
    @if($featuredArticles->count())
    <section style="background: #f5f4f0; padding: 80px 0 90px;">
        <div class="container-premium">
            {{-- Header row --}}
            <div class="flex items-end justify-between mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                        <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Editor's Selection</span>
                    </div>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(32px, 4vw, 52px); font-weight: 700; color: #111; line-height: 1.1; margin: 0;">This Week's Features</h2>
                </div>
                <a href="{{ route('articles.index') }}"
                   style="font-size: 10px; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase; color: #777; text-decoration: none; white-space: nowrap; font-family: 'Inter', sans-serif;">
                    Full Archive &nbsp;→
                </a>
            </div>

            {{-- Featured grid --}}
            @php
                $featuredList = $featuredArticles->values();
                $mainFeature = $featuredList->get(0);
                $sideFeatures = $featuredList->slice(1, 2);
            @endphp

            <div class="flex gap-0" style="min-height: 520px;">
                {{-- Left: large feature --}}
                @if($mainFeature)
                <div class="flex-1 relative overflow-hidden group" style="max-width: 64%;">
                    @if($mainFeature->image)
                        <img src="{{ $mainFeature->image_url }}" alt="{{ $mainFeature->title }}"
                             class="w-full h-full object-cover absolute inset-0 group-hover:scale-[1.02] transition-transform duration-700"
                             style="min-height: 520px;">
                    @else
                        <div class="absolute inset-0" style="background: #222;"></div>
                    @endif
                    <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);"></div>

                    {{-- Overlay content --}}
                    <div class="absolute top-6 left-6 flex gap-3">
                        @if($mainFeature->category)
                        <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; color: #c8a96e; font-family: 'Inter', sans-serif;">{{ $mainFeature->category->name }}</span>
                        @endif
                        <span style="font-size: 10px; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.5); font-family: 'Inter', sans-serif;">Cover Story</span>
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 p-8">
                        <div style="width: 24px; height: 1px; background: rgba(255,255,255,0.5); margin-bottom: 14px;"></div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: clamp(20px, 2.5vw, 30px); font-weight: 700; color: #fff; line-height: 1.25; margin-bottom: 10px;">
                            <a href="{{ route('articles.show', $mainFeature->slug) }}" style="color: inherit; text-decoration: none;">{{ $mainFeature->title }}</a>
                        </h3>
                        @if($mainFeature->excerpt)
                        <p style="font-size: 13px; color: rgba(255,255,255,0.6); line-height: 1.5; max-width: 420px; font-family: 'Inter', sans-serif;">{{ Str::limit($mainFeature->excerpt, 100) }}</p>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Right: stacked cards --}}
                <div class="flex flex-col" style="flex: 1; min-width: 0;">
                    @foreach($sideFeatures as $sideArticle)
                    @php $readTime = max(1, ceil(str_word_count(strip_tags($sideArticle->content)) / 200)); @endphp
                    <a href="{{ route('articles.show', $sideArticle->slug) }}"
                       class="flex group hover:bg-neutral-50 transition-colors duration-300"
                       style="flex: 1; border-bottom: 1px solid rgba(0,0,0,0.07); text-decoration: none; min-height: 200px;">
                        {{-- Small image left --}}
                        @if($sideArticle->image)
                        <div style="width: 130px; flex-shrink: 0; overflow: hidden;">
                            <img src="{{ $sideArticle->image_url }}" alt="{{ $sideArticle->title }}"
                                 class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                                 style="min-height: 100%;">
                        </div>
                        @endif
                        {{-- Text right --}}
                            <div class="flex flex-col justify-center p-7" style="flex: 1; min-width: 0; gap: 12px;">
                            @if($sideArticle->category)
                            <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; color: #888; font-family: 'Inter', sans-serif;">{{ $sideArticle->category->name }}</span>
                            @endif
                            <h4 style="font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #111; line-height: 1.35; margin: 0;">{{ $sideArticle->title }}</h4>
                            <div class="flex items-center justify-between" style="margin-top: 8px;">
                                <span style="font-size: 11px; color: #aaa; font-family: 'Inter', sans-serif;">{{ $sideArticle->author }}</span>
                                <span style="font-size: 11px; color: #ccc; font-family: 'Inter', sans-serif;">{{ $readTime }} min</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

{{-- CATEGORIES —— "What Are You Working On?" --}}
    @if($categories->count())
    <section id="categories" style="background: #0a0a0a; padding: 80px 0 0;">
        <div class="container-premium" style="padding-bottom: 80px;">
            {{-- Header --}}
            <div class="mb-16">
                <div class="flex items-center gap-3 mb-5">
                    <div style="width: 32px; height: 1px; background: rgba(255,255,255,0.3);"></div>
                    <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(255,255,255,0.35); font-family: 'Inter', sans-serif;">Browse by Topic</span>
                </div>
                <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(32px, 5vw, 60px); font-weight: 700; color: #fff; line-height: 1.1; margin: 0;">What Are You<br>Working On?</h2>
            </div>

            {{-- Category rows --}}
            <div>
                @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}"
                   class="category-item"
                   style="display: flex; align-items: center; border-top: 1px solid rgba(255,255,255,0.07); padding: 24px 0; text-decoration: none;">

                    <span style="font-size: 11px; font-weight: 500; color: rgba(255,255,255,0.2); font-family: 'Inter', sans-serif; width: 48px; flex-shrink: 0; letter-spacing: 0.05em;">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="cat-name" style="font-family: 'Playfair Display', serif; font-size: clamp(20px, 2.2vw, 30px); font-weight: 700; color: #fff; padding-left: 8px; flex-shrink: 0; transition: color 0.25s ease;">
                        {{ $category->name }}
                    </span>

                    <span class="cat-sub" style="font-size: 13px; color: rgba(255,255,255,0.35); font-family: 'Inter', sans-serif; font-style: italic; margin-left: 28px; flex: 1; opacity: 0; transform: translateX(-8px); transition: opacity 0.3s ease, transform 0.3s ease;">
                        {{ $category->articles_count }} {{ Str::plural('article', $category->articles_count) }} · Explore
                    </span>

                    <span class="cat-count" style="font-size: 10px; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase; color: rgba(255,255,255,0.25); font-family: 'Inter', sans-serif; white-space: nowrap; transition: opacity 0.25s ease;">
                        {{ $category->articles_count }} Articles
                    </span>

                    <span class="cat-arrow" style="color: #c8a96e; margin-left: 16px; flex-shrink: 0; opacity: 0; transform: translateX(-6px); transition: opacity 0.3s ease, transform 0.3s ease;">↗</span>

                </a>
                @endforeach
                <div style="border-top: 1px solid rgba(255,255,255,0.07);"></div>
            </div>
        </div>

        {{-- Smooth transition dari hitam ke cream --}}
        <div style="height: 80px; background: linear-gradient(to bottom, #0a0a0a 0%, #f0ede6 100%);"></div>
    </section>
    @endif

{{-- QUOTE SECTION --}}
    <section style="background: #f0ede6; padding: 60px 0 100px;">
        <div class="container-premium">
            <div class="flex flex-col items-center text-center" style="max-width: 760px; margin: 0 auto;">
                <div style="width: 1px; height: 60px; background: rgba(0,0,0,0.15); margin-bottom: 40px;"></div>

                <blockquote style="font-family: 'Playfair Display', serif; font-size: clamp(20px, 2.8vw, 30px); font-style: italic; color: #1a1a1a; line-height: 1.6; font-weight: 500; margin: 0 0 36px;">
                    "The athletes who make the most consistent progress are rarely the ones who train hardest in any given week. They are the ones who train consistently over years."
                </blockquote>

                <div class="flex items-center gap-5">
                    <div style="width: 36px; height: 1px; background: #b5804a;"></div>
                    <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Dr. Marcus Reid — Lead Science Writer</span>
                    <div style="width: 36px; height: 1px; background: #b5804a;"></div>
                </div>
            </div>
        </div>
    </section>

{{-- LATEST ARTICLES —— "Fresh from the Desk" --}}
    @if($latestArticles->count())
    <section style="background: #f5f4f0; padding: 80px 0 90px;">
        <div class="container-premium">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                        <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Latest</span>
                    </div>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(28px, 4vw, 48px); font-weight: 700; color: #111; line-height: 1.1; margin: 0;">Fresh from the Desk</h2>
                </div>
                <a href="{{ route('articles.index') }}"
                   style="font-size: 10px; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase; color: #777; text-decoration: none; white-space: nowrap; font-family: 'Inter', sans-serif;">
                    All Articles &nbsp;→
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-12">
                @foreach($latestArticles->take(4) as $article)
                @php $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200)); @endphp
                <article class="group" style="background: transparent;">
                    @if($article->image)
                    <div class="relative overflow-hidden" style="aspect-ratio: 4/3;">
                        @if($article->category)
                        <span class="absolute top-4 left-4 z-10"
                              style="font-size: 10px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: #fff; background: rgba(30,30,30,0.75); padding: 5px 10px; font-family: 'Inter', sans-serif; backdrop-filter: blur(4px);">
                            {{ $article->category->name }}
                        </span>
                        @endif
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                             class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-700">
                    </div>
                    @endif
                    <div style="padding: 20px 0 0;">
                        <p style="font-size: 11px; color: #999; font-family: 'Inter', sans-serif; margin-bottom: 10px; letter-spacing: 0.02em;">
                            {{ $article->published_at->format('F j, Y') }} &nbsp;·&nbsp; {{ $readTime }} min read
                        </p>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #111; line-height: 1.3; margin-bottom: 8px;">
                            <a href="{{ route('articles.show', $article->slug) }}" style="color: inherit; text-decoration: none;">{{ $article->title }}</a>
                        </h3>
                        @if($article->excerpt)
                        <p style="font-size: 13px; color: #666; line-height: 1.6; font-family: 'Inter', sans-serif; margin-bottom: 14px;">{{ Str::limit($article->excerpt, 90) }}</p>
                        @endif
                        {{-- Author --}}
                        <p style="font-size: 12px; color: #999; font-family: 'Inter', sans-serif;">{{ $article->author }}</p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
