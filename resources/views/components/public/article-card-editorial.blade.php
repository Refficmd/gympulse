@props(['article'])

@php
    $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200));
    $hasImage  = $article->image !== null;
@endphp

<article class="group bg-white" data-aos="fade-up">

    {{-- Image with overlaid category badge --}}
    <div class="relative img-magazine h-72 md:h-80 lg:h-96 bg-neutral-100">
        @if($hasImage)
            <a href="{{ route('articles.show', $article->slug) }}" tabindex="-1" aria-hidden="true">
                <img src="{{ $article->image_url }}"
                     alt="{{ $article->title }}"
                     class="w-full h-full object-cover">
            </a>
        @else
            <div class="w-full h-full bg-neutral-200"></div>
        @endif

        {{-- Overlay category badge -- top-left --}}
        @if($article->category)
            <div class="absolute top-4 left-4 z-10">
                <a href="{{ route('categories.show', $article->category->slug) }}"
                   class="overlay-badge hover:bg-neutral-900 transition-colors duration-300">
                    {{ $article->category->name }}
                </a>
            </div>
        @endif
    </div>

    {{-- Card body --}}
    <div class="pt-5 pb-7 px-0">

        {{-- Date · read-time --}}
        <div class="flex items-center gap-2 text-[11px] text-neutral-400 uppercase tracking-wider mb-3">
            @if($article->published_at)
                <span>{{ $article->published_at->format('M j, Y') }}</span>
                <span class="text-neutral-300">·</span>
            @endif
            <span>{{ $readTime }} min read</span>
        </div>

        {{-- Title --}}
        <h3 class="heading-serif text-heading-sm text-neutral-900 mb-3 leading-snug">
            <a href="{{ route('articles.show', $article->slug) }}"
               class="hover:text-sage-600 transition-colors duration-300">
                {{ $article->title }}
            </a>
        </h3>

        {{-- Excerpt --}}
        <p class="text-neutral-500 text-sm leading-relaxed line-clamp-2">
            {{ $article->excerpt }}
        </p>

    </div>

</article>
