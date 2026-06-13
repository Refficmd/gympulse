<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'GymPulse'))</title>
    <meta name="description" content="@yield('meta_description', 'GymPulse — premium fitness editorial for athletes who think.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div x-data="{ mobileOpen: false }" class="min-h-screen flex flex-col">

        {{-- Floating Pill Navbar --}}
        <header class="fixed top-5 left-0 right-0 z-50 flex justify-center pointer-events-none">
            <nav class="pointer-events-auto inline-flex items-center gap-1 px-2 py-2 rounded-full"
                 style="background: rgba(18,18,18,0.88); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 8px 32px rgba(0,0,0,0.4), 0 2px 8px rgba(0,0,0,0.3);">

                {{-- Logo: hexagon dot --}}
                <a href="{{ route('home') }}"
                   class="flex items-center gap-2 pl-2 pr-3 py-1 rounded-full mr-1 hover:bg-white/5 transition-colors duration-200">
                    {{-- Hexagon icon --}}
                    <span class="flex items-center justify-center w-7 h-7 rounded-full flex-shrink-0"
                          style="background: rgba(40,40,40,0.9); border: 1px solid rgba(255,255,255,0.1);">
                        <svg width="14" height="14" viewBox="0 0 18 18" fill="none">
                            <polygon points="9,1 16.5,5 16.5,13 9,17 1.5,13 1.5,5" fill="#4a7c59" stroke="#3d6849" stroke-width="0.5"/>
                            <circle cx="9" cy="9" r="3" fill="#5a8f69"/>
                        </svg>
                    </span>
                </a>

                {{-- Divider --}}
                <span class="w-px h-4 mx-1 flex-shrink-0" style="background: rgba(255,255,255,0.10);"></span>

                {{-- Nav links --}}
                <a href="{{ route('articles.index') }}"
                   class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-full hover:bg-white/8 {{ request()->routeIs('articles.*') ? 'bg-white/10' : '' }}"
                   style="color: rgba(255,255,255,0.82); letter-spacing: 0.01em;">
                    Articles
                </a>
                <a href="/#categories"
                   class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-full hover:bg-white/8"
                   style="color: rgba(255,255,255,0.82); letter-spacing: 0.01em;">
                    Categories
                </a>
                <a href="{{ route('about') }}"
                   class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-full hover:bg-white/8 {{ request()->routeIs('about') ? 'bg-white/10' : '' }}"
                   style="color: rgba(255,255,255,0.82); letter-spacing: 0.01em;">
                    About
                </a>
                <a href="{{ route('contact') }}"
                   class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-full hover:bg-white/8 {{ request()->routeIs('contact') ? 'bg-white/10' : '' }}"
                   style="color: rgba(255,255,255,0.82); letter-spacing: 0.01em;">
                    Contact
                </a>

                {{-- Read button --}}
                <a href="{{ route('articles.index') }}"
                   class="ml-1 px-5 py-2 text-sm font-semibold rounded-full transition-all duration-200 hover:bg-cream-100"
                   style="background: #fff; color: #111; letter-spacing: 0.01em;">
                    Read
                </a>

                {{-- Mobile hamburger (hidden on md+) --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="md:hidden ml-1 w-9 h-9 flex items-center justify-center rounded-full hover:bg-white/10 transition-colors"
                        style="color: rgba(255,255,255,0.8);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileOpen, 'block': !mobileOpen}"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !mobileOpen, 'block': mobileOpen}"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </nav>

            {{-- Mobile dropdown --}}
            <div x-show="mobileOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="absolute top-full mt-2 left-4 right-4 md:hidden rounded-2xl overflow-hidden pointer-events-auto"
                 style="background: rgba(18,18,18,0.96); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 8px 32px rgba(0,0,0,0.5);">
                <div class="py-2">
                    <a href="{{ route('articles.index') }}"
                       class="block px-5 py-3 text-sm font-medium hover:bg-white/5 transition-colors"
                       style="color: rgba(255,255,255,0.75);">Articles</a>
                    <a href="/#categories"
                       class="block px-5 py-3 text-sm font-medium hover:bg-white/5 transition-colors"
                       style="color: rgba(255,255,255,0.75);">Categories</a>
                    <a href="{{ route('about') }}"
                       class="block px-5 py-3 text-sm font-medium hover:bg-white/5 transition-colors"
                       style="color: rgba(255,255,255,0.75);">About</a>
                    <a href="{{ route('contact') }}"
                       class="block px-5 py-3 text-sm font-medium hover:bg-white/5 transition-colors"
                       style="color: rgba(255,255,255,0.75);">Contact</a>
                    <div class="px-4 pt-2 pb-3 mt-1" style="border-top: 1px solid rgba(255,255,255,0.07);">
                        <a href="{{ route('articles.index') }}"
                           class="block w-full text-center px-5 py-2.5 rounded-full text-sm font-semibold"
                           style="background: #fff; color: #111;">Read</a>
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
            {{-- Floating Contact Us button --}}
        <a href="{{ route('contact') }}"
           class="fixed bottom-6 right-6 z-40 flex items-center gap-2.5 px-5 py-3 rounded-full text-sm font-semibold text-white transition-all duration-300 hover:scale-105 hover:shadow-2xl"
           style="background: #111; box-shadow: 0 4px 20px rgba(0,0,0,0.35);">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
            </svg>
            Contact Us
        </a>
        </main>

        {{-- Footer --}}
        <footer style="background: #0e0e0e; color: #fff;">
            {{-- Upper footer --}}
            <div class="container-premium" style="padding-top: 80px; padding-bottom: 60px;">
                <div class="flex flex-col lg:flex-row justify-between gap-16">
                    {{-- Left: Brand + quote --}}
                    <div style="max-width: 480px;">
                        <div class="flex items-center gap-3 mb-7">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                                <polygon points="11,1 20,6 20,16 11,21 2,16 2,6" fill="#4a7c59" stroke="#3d6849" stroke-width="0.5"/>
                                <circle cx="11" cy="11" r="4" fill="#5a8f69"/>
                            </svg>
                            <span class="font-semibold text-lg tracking-tight" style="color: #fff; font-family: 'Inter', sans-serif;">GymPulse</span>
                        </div>
                        <p class="font-serif italic leading-relaxed" style="color: rgba(255,255,255,0.35); font-size: 1.05rem; font-family: 'Playfair Display', serif;">
                            "Premium fitness editorial for athletes who think — evidence-based, independently written, uncompromised."
                        </p>
                    </div>

                    {{-- Right: Current issue + social --}}
                    <div class="lg:text-right">
                        <p class="uppercase tracking-[0.18em] text-[10px] font-semibold mb-3" style="color: rgba(255,255,255,0.3);"></p>
                        <p class="font-serif text-3xl font-bold mb-5" style="color: #fff; font-family: 'Playfair Display', serif;"></p>
                        <div class="flex gap-6 lg:justify-end" style="color: rgba(255,255,255,0.3); font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 500;">
                            <a href="#" class="hover:text-white transition-colors">Instagram</a>
                            <a href="#" class="hover:text-white transition-colors">Twitter</a>
                            <a href="#" class="hover:text-white transition-colors">YouTube</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Divider --}}
            <div class="container-premium">
                <div style="height: 1px; background: rgba(255,255,255,0.07);"></div>
            </div>

            {{-- Lower footer: 3 columns --}}
            <div class="container-premium" style="padding-top: 48px; padding-bottom: 56px;">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div>
                        <h4 class="uppercase tracking-[0.18em] text-[10px] font-semibold mb-7" style="color: rgba(255,255,255,0.28);">Editorial</h4>
                        <ul class="space-y-3">
                            <li><a href="{{ route('articles.index') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">All Articles</a></li>
                            <li><a href="{{ route('articles.index') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Training</a></li>
                            <li><a href="{{ route('articles.index') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Nutrition</a></li>
                            <li><a href="{{ route('articles.index') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Recovery</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="uppercase tracking-[0.18em] text-[10px] font-semibold mb-7" style="color: rgba(255,255,255,0.28);">Publication</h4>
                        <ul class="space-y-3">
                            <li><a href="{{ route('about') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">About Us</a></li>
                            <li><a href="{{ route('contact') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Contact</a></li>
                            <li><a href="{{ route('contact') }}" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Write for Us</a></li>
                            <li><a href="#" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Newsletter</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="uppercase tracking-[0.18em] text-[10px] font-semibold mb-7" style="color: rgba(255,255,255,0.28);">Legal</h4>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Privacy</a></li>
                            <li><a href="#" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Terms</a></li>
                            <li><a href="#" class="text-sm footer-link" style="color: rgba(255,255,255,0.45);">Cookies</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div style="border-top: 1px solid rgba(255,255,255,0.05);">
                <div class="container-premium py-5 flex flex-col md:flex-row items-center justify-between gap-3">
                    <p style="color: rgba(255,255,255,0.2); font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase;">
                        © {{ date('Y') }} GymPulse Media. All rights reserved.
                    </p>
                    <p style="color: rgba(255,255,255,0.2); font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase;">
                        Founded 2021 &nbsp;|&nbsp; New York
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <style>
        .footer-link:hover { color: rgba(255,255,255,0.85) !important; transition: color 0.2s; }
    </style>
</body>
</html>
