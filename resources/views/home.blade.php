@extends('layouts.public')

@section('title', 'GymPulse — Premium Fitness Intelligence')
@section('meta_description', 'GymPulse delivers premium fitness intelligence, performance science, and the art of athletic living through expert-crafted editorial.')

@section('content')

    {{-- ================================================================
         HERO
         ================================================================ --}}
    <section class="relative min-h-screen hero-glow flex items-center overflow-hidden">

        {{-- Background overlay --}}
        <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.45) 50%, rgba(0,0,0,0.65) 100%);"></div>

        <div class="relative container-premium w-full pt-36 pb-20">
            <div class="flex items-center justify-between gap-12 lg:gap-20">

                {{-- Left: content --}}
                <div class="flex-1 max-w-2xl">

                    {{-- Badge label --}}
                    <div class="flex items-center gap-3 mb-8" data-aos="fade-up" data-aos-duration="1000">
                        <div class="w-8 h-px bg-gold-400 flex-shrink-0"></div>
                        <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/60">
                            Premium Fitness Editorial
                        </span>
                    </div>

                    {{-- Headline --}}
                    <h1 class="heading-serif text-display-md md:text-display text-white leading-[1.05] mb-7 text-balance"
                        data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                        Where Performance<br>
                        <em class="text-gold-400 not-italic" style="font-style: italic;">Meets</em> Understanding
                    </h1>

                    {{-- Subtext --}}
                    <p class="text-lg md:text-xl text-white/60 max-w-lg mb-10 leading-relaxed"
                       data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                        Premium editorial on training, nutrition, recovery, and the science of human performance.
                    </p>

                    {{-- Buttons --}}
                    <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                        <a href="{{ route('articles.index') }}" class="btn-primary-light group">
                            Explore Articles
                            <i class="fas fa-arrow-right ml-2 text-sm group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                        <a href="{{ route('about') }}" class="btn-outline">
                            Our Story
                        </a>
                    </div>

                </div>

                {{-- Right: vertical stats stack --}}
                <div class="hidden lg:flex flex-col gap-0 flex-shrink-0 w-48"
                     data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">

                    <div class="pb-8">
                        <div class="font-serif text-5xl font-bold text-white leading-none mb-2">
                            <span data-counter="{{ $stats['views'] }}" data-duration="2500">0</span>
                        </div>
                        <div class="text-[10px] uppercase tracking-[0.2em] text-white/40 font-medium">Monthly Readers</div>
                    </div>

                    <div class="py-8 border-t border-white/10">
                        <div class="font-serif text-5xl font-bold text-white leading-none mb-2">
                            <span data-counter="{{ $stats['articles'] }}" data-duration="2000">0</span>
                        </div>
                        <div class="text-[10px] uppercase tracking-[0.2em] text-white/40 font-medium">Expert Articles</div>
                    </div>

                    <div class="pt-8 border-t border-white/10">
                        <div class="font-serif text-5xl font-bold text-white leading-none mb-2">
                            <span data-counter="{{ $stats['authors'] }}" data-duration="2000">0</span>
                        </div>
                        <div class="text-[10px] uppercase tracking-[0.2em] text-white/40 font-medium">Expert Authors</div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Bottom fade --}}
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-cream-50 to-transparent pointer-events-none"></div>
    </section>


    {{-- ================================================================
         FEATURED ARTICLES
         ================================================================ --}}
    @if($featuredArticles->count())
        <section class="section-padding bg-white">
            <div class="container-premium">

                {{-- Section header --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-14" data-aos="fade-up">
                    <div>
                        <span class="section-label mb-5 inline-flex">Editor's Selection</span>
                        <h2 class="heading-serif text-heading-md md:text-heading text-neutral-900 mt-4">
                            This Week's Features
                        </h2>
                    </div>
                    <a href="{{ route('articles.index') }}"
                       class="mt-6 md:mt-0 text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400 hover:text-neutral-900 transition-colors duration-300 flex items-center gap-2 flex-shrink-0">
                        Full Archive
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                @php
                    $primaryFeatured = $featuredArticles->shift();
                    $secondaryFeatured = $featuredArticles;
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                    {{-- Primary featured card — full overlay image --}}
                    @if($primaryFeatured)
                        <div class="lg:col-span-2">
                            <x-public.article-card-featured :article="$primaryFeatured" />
                        </div>
                    @endif

                    {{-- Secondary cards — horizontal stacked layout --}}
                    <div class="flex flex-col gap-0 border border-cream-200">
                        @foreach($secondaryFeatured as $article)
                            @php
                                $secReadTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200));
                            @endphp
                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="group flex gap-0 hover:bg-cream-50 transition-colors duration-300 border-b border-cream-200 last:border-b-0"
                               data-aos="fade-up">

                                {{-- Thumbnail --}}
                                @if($article->image)
                                    <div class="img-magazine w-28 flex-shrink-0 self-stretch" style="min-height: 140px;">
                                        <img src="{{ $article->image_url }}"
                                             alt="{{ $article->title }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-28 flex-shrink-0 bg-neutral-100 self-stretch" style="min-height: 140px;"></div>
                                @endif

                                {{-- Text --}}
                                <div class="flex flex-col justify-center p-6 flex-1">
                                    @if($article->category)
                                        <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-sage-600 mb-2">
                                            {{ $article->category->name }}
                                        </span>
                                    @endif
                                    <h3 class="heading-serif text-base text-neutral-900 leading-snug mb-3 group-hover:text-sage-600 transition-colors duration-300">
                                        {{ $article->title }}
                                    </h3>
                                    <div class="flex items-center gap-3 text-[11px] text-neutral-400">
                                        <span>{{ $article->author }}</span>
                                        <span class="text-neutral-300">·</span>
                                        <span>{{ $secReadTime }} min</span>
                                    </div>
                                </div>

                            </a>
                        @endforeach
                    </div>

                </div>
            </div>
        </section>
    @endif


    {{-- ================================================================
         CATEGORIES
         ================================================================ --}}
    @if($categories->count())
        <section id="categories" class="section-padding bg-neutral-950">
            <div class="container-premium">

                {{-- Heading only — no label per Figma --}}
                <div class="mb-12" data-aos="fade-up">
                    <h2 class="heading-serif text-heading-md md:text-heading text-white">
                        What Are You<br>Working On?
                    </h2>
                </div>

                {{-- Numbered list --}}
                <div class="border-t border-white/10">
                    @foreach($categories as $category)
                        <a href="{{ route('categories.show', $category->slug) }}"
                           class="group category-row"
                           data-aos="fade-up"
                           data-aos-delay="{{ $loop->index * 40 }}">

                            {{-- Zero-padded index --}}
                            <span class="category-row-number">
                                {{ str_pad($loop->index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            {{-- Category name --}}
                            <span class="category-row-name">
                                {{ $category->name }}
                            </span>

                            {{-- Article count --}}
                            <span class="category-row-count">
                                {{ $category->articles_count }}&nbsp;{{ Str::plural('Article', $category->articles_count) }}
                            </span>

                        </a>
                    @endforeach
                </div>

            </div>
        </section>
    @endif


    {{-- ================================================================
         STATISTICS
         ================================================================ --}}
    <section class="section-padding bg-cream-50">
        <div class="container-premium">

            {{-- Label --}}
            <div class="mb-16" data-aos="fade-up">
                <span class="section-label">By the Numbers</span>
            </div>

            {{-- 4-col stat row with vertical dividers --}}
            <div class="grid grid-cols-2 lg:grid-cols-4" data-aos="fade-up" data-aos-delay="100">

                <div class="pr-8 md:pr-12 pb-10 lg:pb-0 lg:border-r border-neutral-200">
                    <div class="stat-number-editorial">
                        <span data-counter="{{ $stats['articles'] }}" data-duration="2000">0</span>+
                    </div>
                    <span class="stat-underline"></span>
                    <div class="stat-label-editorial">Expert Articles</div>
                </div>

                <div class="pl-8 md:pl-12 pr-8 md:pr-12 pb-10 lg:pb-0 lg:border-r border-neutral-200">
                    <div class="stat-number-editorial">
                        <span data-counter="{{ $stats['views'] }}" data-duration="2500">0</span>K
                    </div>
                    <span class="stat-underline"></span>
                    <div class="stat-label-editorial">Monthly Readers</div>
                </div>

                <div class="pr-8 md:pr-12 lg:pl-12 lg:border-r border-neutral-200">
                    <div class="stat-number-editorial">
                        <span data-counter="{{ $stats['authors'] }}" data-duration="2000">0</span>
                    </div>
                    <span class="stat-underline"></span>
                    <div class="stat-label-editorial">Expert Authors</div>
                </div>

                <div class="pl-8 md:pl-12 lg:pl-12">
                    <div class="stat-number-editorial">
                        <span data-counter="{{ $stats['categories'] }}" data-duration="2000">0</span>
                    </div>
                    <span class="stat-underline"></span>
                    <div class="stat-label-editorial">Topics Covered</div>
                </div>

            </div>

        </div>

        {{-- Quote block — full width, slightly off-white bg --}}
        <div class="bg-cream-100 mt-20">
            <div class="container-premium">
                <div class="quote-block" data-aos="fade-up">
                    <span class="quote-block-marker"></span>
                    <p class="quote-block-text">
                        "The athletes who make the most consistent progress are rarely the ones who train hardest — they are the ones who recover best, think clearly, and know when to hold back."
                    </p>
                </div>
            </div>
        </div>

    </section>


    {{-- ================================================================
         LATEST ARTICLES
         ================================================================ --}}
    @if($latestArticles->count())
        <section class="section-padding bg-white">
            <div class="container-premium">

                {{-- Section header --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-14" data-aos="fade-up">
                    <div>
                        <span class="section-label mb-5 inline-flex">Latest</span>
                        <h2 class="heading-serif text-heading-md md:text-heading text-neutral-900 mt-4">
                            Fresh from the Desk
                        </h2>
                    </div>
                    <a href="{{ route('articles.index') }}"
                       class="mt-6 md:mt-0 text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400 hover:text-neutral-900 transition-colors duration-300 flex items-center gap-2 flex-shrink-0">
                        All Articles
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                {{-- 2-column grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-14">
                    @foreach($latestArticles as $article)
                        <x-public.article-card-editorial :article="$article" />
                    @endforeach
                </div>

            </div>
        </section>
    @endif


    {{-- ================================================================
         NEWSLETTER
         ================================================================ --}}
    <section class="section-padding bg-neutral-950">
        <div class="container-premium">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">

                {{-- Left: copy + last issue --}}
                <div data-aos="fade-up">

                    {{-- Label --}}
                    <span class="section-label-light mb-6 inline-flex">Weekly Newsletter</span>

                    {{-- Heading --}}
                    <h2 class="heading-serif text-heading-md md:text-heading text-white mt-5 mb-6 leading-tight">
                        The Weekly<br>
                        <em class="text-gold-400" style="font-style: italic;">Dispatch</em>
                    </h2>

                    {{-- Body --}}
                    <p class="text-neutral-400 text-base leading-relaxed mb-10 max-w-sm">
                        One carefully edited email per week. No noise, no hype — just the best in fitness intelligence, delivered every Sunday.
                    </p>

                    {{-- Last Issue box --}}
                    @if($latestArticles->first())
                        <div class="last-issue-box">
                            <span class="last-issue-label">Last Issue</span>
                            <span class="last-issue-title">
                                "{{ $latestArticles->first()->title }}"
                            </span>
                        </div>
                    @endif

                </div>

                {{-- Right: form --}}
                <div data-aos="fade-up" data-aos-delay="150">

                    {{-- Email field --}}
                    <div class="mb-5">
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.25em] text-white/40 mb-3">
                            Email Address
                        </label>
                        <input type="email"
                               placeholder="your@email.com"
                               class="underline-input">
                    </div>

                    {{-- Subscribe button --}}
                    <button type="button" class="btn-subscribe mt-6">
                        Subscribe — Free
                    </button>

                    {{-- Helper text --}}
                    <p class="text-[11px] text-neutral-600 mt-4 tracking-wide">
                        Unsubscribe anytime. No spam, ever.
                    </p>

                </div>

            </div>

        </div>
    </section>

@endsection
