@props(['article'])

<article class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow">
    <a href="{{ route('articles.show', $article->slug) }}">
        <img src="{{ $article->image_url }}"
             alt="{{ $article->title }}"
             class="w-full h-48 object-cover">
    </a>

    <div class="p-5">
        @if($article->category)
            <a href="{{ route('categories.show', $article->category->slug) }}"
               class="inline-block px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 rounded-full mb-3">
                <i class="{{ $article->category->icon }} mr-1"></i>
                {{ $article->category->name }}
            </a>
        @endif

        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2 line-clamp-2">
            <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                {{ $article->title }}
            </a>
        </h3>

        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
            {{ $article->excerpt }}
        </p>

        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-500">
            <span>
                <i class="far fa-user mr-1"></i>{{ $article->author }}
            </span>
            <span>
                <i class="far fa-calendar mr-1"></i>{{ $article->published_at->format('M d, Y') }}
            </span>
        </div>

        <a href="{{ route('articles.show', $article->slug) }}"
           class="mt-4 inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
            Read More
            <i class="fas fa-arrow-right ml-1 text-xs"></i>
        </a>
    </div>
</article>
