@extends('layouts.public')

@section('title', $category->name . ' — GymPulse')
@section('meta_description', 'Browse all articles in the ' . $category->name . ' category. Premium fitness intelligence and performance editorial.')

@section('content')
    {{-- Header --}}
    <section class="pt-36 pb-16 md:pt-44 md:pb-20 bg-neutral-900">
        <div class="container-premium">
            <div class="max-w-2xl" data-aos="fade-up">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 flex items-center justify-center border border-sage-700 text-sage-400 text-xl">
                        <i class="{{ $category->icon }}"></i>
                    </div>
                    <span class="badge bg-sage-600 text-white">Category</span>
                </div>

                <h1 class="heading-serif text-heading-md md:text-heading text-white mb-3">
                    {{ $category->name }}
                </h1>
                <p class="text-neutral-400 text-base md:text-lg">
                    {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }}
                </p>
            </div>
        </div>
    </section>

    {{-- Grid --}}
    <section class="section-padding">
        <div class="container-premium">
            @if($articles->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $article)
                        <x-public.article-card :article="$article" />
                    @endforeach
                </div>

                @if($articles->hasPages())
                    <div class="mt-16" data-aos="fade-up">
                        {{ $articles->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-24" data-aos="fade-up">
                    <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center">
                        <i class="{{ $category->icon }} text-3xl text-neutral-300"></i>
                    </div>
                    <h3 class="heading-serif text-heading-sm text-neutral-900 mb-3">No articles yet</h3>
                    <p class="text-neutral-500 text-sm max-w-md mx-auto">
                        Articles in {{ $category->name }} are coming soon. Stay tuned.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
