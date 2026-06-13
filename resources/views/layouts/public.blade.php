<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'GymPulse'))</title>
    <meta name="description" content="@yield('meta_description', 'GymPulse — premium fitness intelligence, performance science, and the art of athletic living.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div x-data="{ mobileOpen: false }" class="min-h-screen flex flex-col">

        <header id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 navbar-transparent">
            <div class="container-premium">
                <div class="flex items-center justify-between h-20 md:h-24">

                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="nav-logo flex items-center gap-2.5 text-white transition-colors duration-300">
                        {{-- Hexagon SVG mark --}}
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="flex-shrink-0">
                            <path d="M14 2L25.258 8.5V21.5L14 28L2.742 21.5V8.5L14 2Z" fill="#5a7a5a" />
                            <path d="M14 7L20.928 11V19L14 23L7.072 19V11L14 7Z" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="0.75"/>
                            <circle cx="14" cy="15" r="2.5" fill="rgba(255,255,255,0.5)"/>
                        </svg>
                        <span class="text-lg font-bold tracking-tight">GymPulse</span>
                    </a>

                    {{-- Desktop nav --}}
                    <nav class="hidden lg:flex items-center gap-8">
                        <a href="{{ route('articles.index') }}"
                           class="text-sm font-medium text-white/80 hover:text-white transition-colors duration-300 {{ request()->routeIs('articles.*') ? 'text-white' : '' }}">
                            Articles
                        </a>
                        <a href="/#categories"
                           class="text-sm font-medium text-white/80 hover:text-white transition-colors duration-300">
                            Categories
                        </a>
                        <a href="{{ route('about') }}"
                           class="text-sm font-medium text-white/80 hover:text-white transition-colors duration-300 {{ request()->routeIs('about') ? 'text-white' : '' }}">
                            About
                        </a>
                        <a href="{{ route('contact') }}"
                           class="text-sm font-medium text-white/80 hover:text-white transition-colors duration-300 {{ request()->routeIs('contact') ? 'text-white' : '' }}">
                            Contact
                        </a>
                    </nav>

                    {{-- Right side: ADMIN + Read button --}}
                    <div class="hidden lg:flex items-center gap-4">
                        <div class="w-px h-5 bg-white/20 flex-shrink-0"></div>
                        <a href="/admin"
                           class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/40 hover:text-white/70 transition-colors duration-300">
                            Admin
                        </a>
                        <a href="{{ route('articles.index') }}"
                           class="nav-read-btn inline-flex items-center px-5 py-2 border border-white text-white text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-white hover:text-neutral-900 transition-all duration-300">
                            Read
                        </a>
                    </div>

                    {{-- Mobile hamburger --}}
                    <button @click="mobileOpen = !mobileOpen"
                            class="lg:hidden w-10 h-10 flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': mobileOpen, 'inline-flex': !mobileOpen}"
                                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{'hidden': !mobileOpen, 'inline-flex': mobileOpen}"
                                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Mobile menu --}}
                <div :class="{'block': mobileOpen, 'hidden': !mobileOpen}"
                     class="hidden lg:hidden pb-6 border-t border-white/10">
                    <div class="pt-4 space-y-1">
                        <a href="{{ route('articles.index') }}"
                           class="block px-4 py-3 text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('articles.*') ? 'text-white bg-white/5' : '' }}">
                            Articles
                        </a>
                        <a href="/#categories"
                           class="block px-4 py-3 text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-colors">
                            Categories
                        </a>
                        <a href="{{ route('about') }}"
                           class="block px-4 py-3 text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('about') ? 'text-white bg-white/5' : '' }}">
                            About
                        </a>
                        <a href="{{ route('contact') }}"
                           class="block px-4 py-3 text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('contact') ? 'text-white bg-white/5' : '' }}">
                            Contact
                        </a>
                        <div class="px-4 pt-3 pb-1 border-t border-white/10 mt-2 flex items-center justify-between">
                            <a href="/admin"
                               class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/40 hover:text-white/70 transition-colors duration-300">
                                Admin
                            </a>
                            <a href="{{ route('articles.index') }}"
                               class="inline-flex items-center px-5 py-2 border border-white text-white text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-white hover:text-neutral-900 transition-all duration-300">
                                Read
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1">
            @if (session('success'))
                <div class="container-premium pt-28">
                    <div class="px-6 py-4 bg-sage-50 border border-sage-200 text-sage-800 text-sm">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-neutral-900 text-white">
            <div class="container-premium py-20 md:py-24">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16">

                    {{-- Brand --}}
                    <div>
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M14 2L25.258 8.5V21.5L14 28L2.742 21.5V8.5L14 2Z" fill="#5a7a5a" />
                                <path d="M14 7L20.928 11V19L14 23L7.072 19V11L14 7Z" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="0.75"/>
                                <circle cx="14" cy="15" r="2.5" fill="rgba(255,255,255,0.4)"/>
                            </svg>
                            <h3 class="text-lg font-bold tracking-tight text-white">GymPulse</h3>
                        </div>
                        <p class="text-neutral-500 text-sm leading-relaxed">
                            Premium fitness intelligence, performance science, and the art of athletic living. Expert-crafted editorial for the modern athlete.
                        </p>
                        <div class="flex gap-3 mt-7">
                            <a href="#" class="w-9 h-9 flex items-center justify-center border border-neutral-800 text-neutral-500 hover:text-sage-400 hover:border-sage-700 transition-all duration-300">
                                <i class="fab fa-instagram text-sm"></i>
                            </a>
                            <a href="#" class="w-9 h-9 flex items-center justify-center border border-neutral-800 text-neutral-500 hover:text-sage-400 hover:border-sage-700 transition-all duration-300">
                                <i class="fab fa-twitter text-sm"></i>
                            </a>
                            <a href="#" class="w-9 h-9 flex items-center justify-center border border-neutral-800 text-neutral-500 hover:text-sage-400 hover:border-sage-700 transition-all duration-300">
                                <i class="fab fa-youtube text-sm"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Navigation --}}
                    <div>
                        <h4 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/40 mb-7">Navigation</h4>
                        <ul class="space-y-3.5">
                            <li><a href="{{ route('home') }}"        class="text-sm text-neutral-400 hover:text-white transition-colors duration-300">Home</a></li>
                            <li><a href="{{ route('articles.index') }}" class="text-sm text-neutral-400 hover:text-white transition-colors duration-300">Articles</a></li>
                            <li><a href="{{ route('about') }}"       class="text-sm text-neutral-400 hover:text-white transition-colors duration-300">About</a></li>
                            <li><a href="{{ route('contact') }}"     class="text-sm text-neutral-400 hover:text-white transition-colors duration-300">Contact</a></li>
                        </ul>
                    </div>

                    {{-- Categories — dynamic via $footerCategories view composer --}}
                    <div>
                        <h4 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/40 mb-7">Categories</h4>
                        @if(isset($footerCategories) && $footerCategories->count())
                            <ul class="space-y-3.5">
                                @foreach($footerCategories as $cat)
                                    <li>
                                        <a href="{{ route('categories.show', $cat->slug) }}"
                                           class="text-sm text-neutral-400 hover:text-white transition-colors duration-300">
                                            {{ $cat->name }}
                                            <span class="text-neutral-600">({{ $cat->articles_count }})</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    {{-- Newsletter mini --}}
                    <div>
                        <h4 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/40 mb-7">The Pulse</h4>
                        <p class="text-sm text-neutral-500 mb-5 leading-relaxed">
                            Weekly fitness intelligence delivered to your inbox. No noise, just signal.
                        </p>
                        <div class="flex border border-neutral-800">
                            <input type="email" placeholder="Enter your email"
                                   class="flex-1 px-4 py-3.5 bg-transparent text-white text-sm placeholder:text-neutral-600 focus:outline-none">
                            <button class="px-5 py-3.5 bg-sage-600 text-white text-sm font-medium hover:bg-sage-700 transition-all duration-300">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <div class="border-t border-neutral-800/60">
                <div class="container-premium py-6 flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-neutral-600">
                        &copy; {{ date('Y') }} GymPulse.
                    </p>
                    <p class="text-[11px] text-neutral-700 uppercase tracking-[0.15em]">
                        Premium Fitness Intelligence
                    </p>
                </div>
            </div>
        </footer>

    </div>
</body>
</html>
