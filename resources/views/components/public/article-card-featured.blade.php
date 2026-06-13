@props(['article'])

@php
    $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200));
    $hasImage = $article->image !== null;
@endphp

{{-- Strict Aspect Ratio for the Hero Card (Portrait format) --}}
<article class="group relative overflow-hidden rounded bg-neutral-900 h-full w-full min-h-[500px] lg:min-h-[600px] aspect-[4/5] lg:aspect-auto">

    <div class="absolute inset-0 w-full h-full">
        @if($hasImage)
            <a href="{{ route('articles.show', $article->slug) }}" class="block w-full h-full">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
            </a>
        @else
            <div class="w-full h-full bg-neutral-800"></div>
        @endif
    </div>

    {{-- Gradient Bottom Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent pointer-events-none"></div>

    {{-- Content --}}
    <div class="absolute bottom-0 left-0 right-0 z-10 p-8 md:p-12 pointer-events-none">

        <div class="w-10 h-px bg-[#C4A35A] mb-6"></div>

        <h2 class="font-serif text-4xl md:text-5xl text-white mb-6 leading-[1.1] tracking-tight pr-8">
            <a href="{{ route('articles.show', $article->slug) }}" class="pointer-events-auto hover:text-[#C4A35A] transition-colors duration-300">
                {{ $article->title }}
            </a>
        </h2>

        <p class="text-white/60 text-base leading-relaxed mb-8 line-clamp-2 max-w-xl font-light">
            {{ $article->excerpt }}
        </p>

        <div class="flex items-center gap-4 text-[10px] text-white/50 uppercase tracking-widest font-bold">
            <span>{{ $article->author }}</span>
            <span class="w-1 h-1 rounded-full bg-white/30"></span>
            <span>{{ $readTime }} min read</span>
        </div>
    </div>
</article>
