@extends('layouts.public')

@php
    $readTime = max(1, ceil(str_word_count(strip_tags($article->content)) / 200));
    $hasImage = $article->image !== null;
@endphp

@section('title', ($article->meta_title ?: $article->title) . ' — GymPulse')
@section('meta_description', $article->meta_description ?: $article->excerpt)

@section('content')
    {{-- Header --}}
    <section class="pt-36 pb-16 md:pt-44 md:pb-20 bg-neutral-900">
        <div class="container-premium">
            <div class="max-w-3xl" data-aos="fade-up">
                @if($article->category)
                    <a href="{{ route('categories.show', $article->category->slug) }}"
                       class="badge bg-sage-600 text-white mb-6 inline-block">
                        {{ $article->category->name }}
                    </a>
                @endif

                <h1 class="heading-serif text-heading-md md:text-heading text-white mb-6 leading-tight text-balance">
                    {{ $article->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-5 text-sm text-neutral-400">
                    <span class="flex items-center gap-2.5">
                        <span class="w-8 h-8 flex items-center justify-center bg-white/10 text-white text-xs font-bold uppercase">
                            {{ substr($article->author, 0, 1) }}{{ substr(strrchr($article->author, ' ') ?: '', 1, 1) }}
                        </span>
                        <span class="text-white/70">{{ $article->author }}</span>
                    </span>
                    <span><i class="far fa-calendar mr-1.5"></i>{{ $article->published_at->format('F d, Y') }}</span>
                    <span><i class="far fa-clock mr-1.5"></i>{{ $readTime }} min read</span>
                    <span><i class="far fa-eye mr-1.5"></i>{{ number_format($article->views) }} views</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Image --}}
    @if($hasImage)
        <div class="container-premium -mt-12 relative z-10" data-aos="fade-up" data-aos-delay="100">
            <div class="max-w-5xl mx-auto">
                <img src="{{ $article->image_url }}"
                     alt="{{ $article->title }}"
                     class="w-full h-auto max-h-[560px] object-cover">
            </div>
        </div>
    @endif

    {{-- Content --}}
    <article class="section-padding">
        <div class="container-premium">
            <div class="max-w-3xl mx-auto">
                <div class="prose-magazine" data-aos="fade-up">
                    {!! $article->content !!}
                </div>

                @if($article->meta_title || $article->meta_description)
                    <div class="mt-16 p-6 bg-cream-100 border-l-2 border-sage-400" data-aos="fade-up">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-neutral-500 mb-2">About this article</p>
                        <p class="text-sm text-neutral-600 leading-relaxed">{{ $article->meta_description ?: $article->excerpt }}</p>
                    </div>
                @endif

                <div class="mt-12 pt-8 border-t border-cream-200 flex items-center gap-4" data-aos="fade-up">
                    <span class="w-12 h-12 flex items-center justify-center bg-sage-100 text-sage-700 text-sm font-bold uppercase">
                        {{ substr($article->author, 0, 1) }}{{ substr(strrchr($article->author, ' ') ?: '', 1, 1) }}
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-neutral-900">{{ $article->author }}</p>
                        <p class="text-xs text-neutral-500">Staff Writer at GymPulse</p>
                    </div>
                </div>
            </div>
        </div>
    </article>

    {{-- Related --}}
    @if($relatedArticles->count())
        <section class="section-padding bg-cream-100">
            <div class="container-premium">
                <div class="mb-14" data-aos="fade-up">
                    <span class="badge mb-5">Related</span>
                    <h2 class="heading-serif text-heading-md text-neutral-900">
                        Continue Reading
                    </h2>
                    <div class="section-divider mt-5"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedArticles as $related)
                        <x-public.article-card :article="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
