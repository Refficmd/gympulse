@props(['article'])

@php
    $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200));
    $hasImage  = $article->image !== null;
@endphp

<article class="group flex flex-col bg-white">

    {{-- Shorter Image Height (Strict proportions) --}}
    <div class="relative w-full aspect-[21/9] md:aspect-[16/9] bg-neutral-100 overflow-hidden rounded mb-6">
        @if($hasImage)
            <a href="{{ route('articles.show', $article->slug) }}" class="block w-full h-full">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            </a>
        @else
            <div class="w-full h-full bg-neutral-200"></div>
        @endif
    </div>

    {{-- Card body --}}
    <div class="flex-1 flex flex-col">
        @if($article->category)
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-neutral-400 mb-3">
                {{ $article->category->name }}
            </span>
        @endif

        <h3 class="font-serif text-3xl text-neutral-900 mb-4 leading-snug tracking-tight">
            <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-[#C4A35A] transition-colors duration-300">
                {{ $article->title }}
            </a>
        </h3>

        <p class="text-neutral-500 text-base leading-relaxed line-clamp-2 font-light mb-6">
            {{ $article->excerpt }}
        </p>

        <div class="mt-auto pt-4 border-t border-neutral-100 text-[10px] text-neutral-400 uppercase tracking-widest font-bold flex items-center gap-3">
            @if($article->published_at)
                <span>{{ $article->published_at->format('M j, Y') }}</span>
                <span class="w-1 h-1 rounded-full bg-neutral-300"></span>
            @endif
            <span>{{ $readTime }} min read</span>
        </div>
    </div>

</article>
