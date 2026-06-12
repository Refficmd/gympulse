<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'GymPulse'))</title>
    <meta name="description" content="@yield('meta_description', 'GymPulse - Your ultimate source for fitness tips, workout guides, nutrition advice, and healthy lifestyle articles.')">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">
    <div x-data="{ mobileMenu: false }" class="min-h-screen flex flex-col">
        <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('home') }}" class="text-xl font-extrabold text-indigo-600 dark:text-indigo-400 tracking-tight">
                        <i class="fas fa-dumbbell mr-2"></i>{{ config('app.name', 'GymPulse') }}
                    </a>

                    <nav class="hidden md:flex items-center gap-1">
                        <a href="{{ route('home') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                            Home
                        </a>
                        <a href="{{ route('articles.index') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('articles.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                            Articles
                        </a>
                        <a href="{{ route('about') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                            About
                        </a>
                        <a href="{{ route('contact') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('contact') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                            Contact
                        </a>
                        <a href="{{ route('articles.index') }}"
                           class="ml-2 p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <i class="fas fa-search"></i>
                        </a>
                    </nav>

                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': mobileMenu, 'inline-flex': !mobileMenu}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{'hidden': !mobileMenu, 'inline-flex': mobileMenu}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div :class="{'block': mobileMenu, 'hidden': !mobileMenu}" class="hidden md:hidden pb-3 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('home') }}"
                       class="block px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        Home
                    </a>
                    <a href="{{ route('articles.index') }}"
                       class="block px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('articles.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        Articles
                    </a>
                    <a href="{{ route('about') }}"
                       class="block px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        About
                    </a>
                    <a href="{{ route('contact') }}"
                       class="block px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('contact') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        Contact
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1">
            @if (session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400 mb-4">
                            <i class="fas fa-dumbbell mr-2"></i>{{ config('app.name', 'GymPulse') }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                            Your ultimate source for fitness tips, workout guides, nutrition advice, and healthy lifestyle articles. Transform your body, transform your life.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">Quick Links</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">Home</a></li>
                            <li><a href="{{ route('articles.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">Articles</a></li>
                            <li><a href="{{ route('about') }}" class="text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">About</a></li>
                            <li><a href="{{ route('contact') }}" class="text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">Contact</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">Categories</h4>
                        @if(isset($footerCategories) && $footerCategories->count())
                            <ul class="space-y-2 text-sm">
                                @foreach($footerCategories as $cat)
                                    <li>
                                        <a href="{{ route('categories.show', $cat->slug) }}"
                                           class="text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">
                                            <i class="{{ $cat->icon }} w-4 text-center mr-1"></i>
                                            {{ $cat->name }}
                                            <span class="text-gray-400">({{ $cat->articles_count }})</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">Newsletter</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                            Stay updated with the latest fitness tips and articles.
                        </p>
                        <div class="flex gap-2">
                            <input type="email" placeholder="Your email"
                                   class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <button class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">No spam. Unsubscribe anytime.</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    &copy; {{ date('Y') }} {{ config('app.name', 'GymPulse') }}. All rights reserved.
                </div>
            </div>
        </footer>
    </div>

    @vite(['resources/js/app.js'])
</body>
</html>
