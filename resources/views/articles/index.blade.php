@extends('layouts.public')

@section('title', 'Articles — GymPulse')
@section('meta_description', 'Browse our premium archive of fitness articles, training guides, nutrition science, and performance editorial.')

@section('content')
    {{-- Header --}}
    <section class="pt-36 pb-16 md:pt-44 md:pb-20 bg-neutral-900">
        <div class="container-premium">
            <div class="max-w-2xl" data-aos="fade-up">
                <span class="badge bg-sage-600 text-white mb-5">Library</span>
                <h1 class="heading-serif text-heading-md md:text-heading text-white mb-4">
                    Articles
                </h1>
                <p class="text-neutral-400 text-base md:text-lg max-w-xl leading-relaxed">
                    @if(request('search'))
                        Search results for "<strong class="text-white">{{ request('search') }}</strong>"
                    @elseif(request('category'))
                        Articles in selected category
                    @else
                        Expert-crafted fitness intelligence and performance editorial
                    @endif
                </p>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row gap-4" data-aos="fade-up" data-aos-delay="100">
                <form method="GET" action="{{ route('articles.index') }}" class="flex-1 flex gap-3">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="search" placeholder="Search articles..." value="{{ request('search') }}"
                           class="flex-1 premium-input bg-white/5 border-neutral-700 text-white placeholder:text-neutral-500 focus:bg-white/10">
                    <button type="submit" class="btn-primary flex-shrink-0">
                        <i class="fas fa-search mr-2"></i>
                        Search
                    </button>
                </form>
            </div>

            @if(request('search'))
                <div class="mt-4" data-aos="fade-up">
                    <a href="{{ route('articles.index') }}" class="text-sm text-sage-400 hover:text-sage-300 transition-colors">
                        <i class="fas fa-times mr-1"></i>Clear search
                    </a>
                </div>
            @endif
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
                        {{ $articles->withQueryString()->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-24" data-aos="fade-up">
                    <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-newspaper text-3xl text-neutral-300"></i>
                    </div>
                    <h3 class="heading-serif text-heading-sm text-neutral-900 mb-3">No articles found</h3>
                    <p class="text-neutral-500 text-sm mb-6 max-w-md mx-auto">
                        @if(request('search'))
                            No articles match your search. Try different keywords.
                        @else
                            No articles available yet. Check back soon.
                        @endif
                    </p>
                    @if(request('search'))
                        <a href="{{ route('articles.index') }}" class="btn-primary">
                            <i class="fas fa-times mr-2"></i>Clear Search
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
