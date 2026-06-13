@props(['article'])

@php
    $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200));
    $hasImage = $article->image !== null;
@endphp

<article class="group relative overflow-hidden bg-neutral-900" data-aos="fade-up">

    {{-- Full-bleed image --}}
    <div class="img-magazine w-full" style="height: clamp(420px, 55vw, 640px);">
        @if($hasImage)
            <a href="{{ route('articles.show', $article->slug) }}" tabindex="-1" aria-hidden="true">
                <img src="{{ $article->image_url }}"
                     alt="{{ $article->title }}"
                     class="w-full h-full object-cover">
            </a>
        @else
            <div class="w-full h-full bg-neutral-800"></div>
        @endif
    </div>

    {{-- Gradient overlay --}}
    <div class="card-overlay-gradient"></div>

    {{-- Top-left category tag --}}
    @if($article->category)
        <div class="absolute top-7 left-7 z-10">
            <a href="{{ route('categories.show', $article->category->slug) }}"
               class="text-[10px] font-semibold uppercase tracking-[0.2em] text-white/60 hover:text-white transition-colors duration-300">
                {{ $article->category->name }}&nbsp;&nbsp;·&nbsp;&nbsp;Cover Story
            </a>
        </div>
    @endif

    {{-- Bottom overlay: accent line + title + excerpt + meta --}}
    <div class="absolute bottom-0 left-0 right-0 z-10 p-8 md:p-10 lg:p-12">

        {{-- Small accent line --}}
        <div class="w-8 h-px bg-gold-400 mb-6"></div>

        {{-- Title --}}
        <h2 class="heading-serif text-heading-md md:text-heading text-white mb-4 leading-tight">
            <a href="{{ route('articles.show', $article->slug) }}"
               class="hover:text-gold-400 transition-colors duration-300">
                {{ $article->title }}
            </a>
        </h2>

        {{-- Excerpt --}}
        <p class="text-white/60 text-sm md:text-base leading-relaxed mb-6 max-w-xl line-clamp-2">
            {{ $article->excerpt }}
        </p>

        {{-- Meta --}}
        <div class="flex items-center gap-5 text-[11px] text-white/40 uppercase tracking-wider">
            <span>{{ $article->author }}</span>
            <span class="w-px h-3 bg-white/20 flex-shrink-0"></span>
            <span>{{ $readTime }} min read</span>
            @if($article->published_at)
                <span class="w-px h-3 bg-white/20 flex-shrink-0"></span>
                <span>{{ $article->published_at->format('M d, Y') }}</span>
            @endif
        </div>

    </div>

</article>
