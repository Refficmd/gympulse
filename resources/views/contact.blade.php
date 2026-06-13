@extends('layouts.public')

@section('title', 'Contact — GymPulse')
@section('meta_description', 'Get in touch with the GymPulse team. We value your feedback, questions, and partnership inquiries.')

@section('content')
    {{-- Header --}}
    <section class="pt-36 pb-16 md:pt-44 md:pb-20 bg-neutral-900">
        <div class="container-premium">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="badge bg-sage-600 text-white mb-6">Contact</span>
                <h1 class="heading-serif text-heading-md md:text-heading text-white mb-6">
                    Get in <span class="text-sage-400">Touch</span>
                </h1>
                <p class="text-lg md:text-xl text-neutral-400 max-w-xl leading-relaxed">
                    Have a question, feedback, or collaboration idea? We are always open to connecting with our readers.
                </p>
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="section-padding">
        <div class="container-premium">
            @if (session('success'))
                <div class="max-w-4xl mx-auto mb-8 px-6 py-4 bg-sage-50 border border-sage-200 text-sage-800 text-sm" data-aos="fade-up">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-16">
                {{-- Info --}}
                <div class="md:col-span-1 space-y-8" data-aos="fade-right">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-sage-100 text-sage-600">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="pt-1">
                            <h3 class="text-sm font-semibold text-neutral-900 mb-1">Email</h3>
                            <p class="text-sm text-neutral-500">hello@gympulse.test</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-sage-100 text-sage-600">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="pt-1">
                            <h3 class="text-sm font-semibold text-neutral-900 mb-1">Address</h3>
                            <p class="text-sm text-neutral-500">123 Fitness Street<br>Jakarta, Indonesia</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-sage-100 text-sage-600">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="pt-1">
                            <h3 class="text-sm font-semibold text-neutral-900 mb-1">Phone</h3>
                            <p class="text-sm text-neutral-500">+62 123 4567 890</p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-cream-200">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-neutral-500 mb-4">Follow Us</p>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 flex items-center justify-center border border-neutral-300 text-neutral-500 hover:border-sage-500 hover:text-sage-600 transition-all duration-300">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="w-10 h-10 flex items-center justify-center border border-neutral-300 text-neutral-500 hover:border-sage-500 hover:text-sage-600 transition-all duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 flex items-center justify-center border border-neutral-300 text-neutral-500 hover:border-sage-500 hover:text-sage-600 transition-all duration-300">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <div class="md:col-span-2" data-aos="fade-left">
                    <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-neutral-700 mb-1.5">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="premium-input @error('name') ring-2 ring-red-400 border-red-400 @enderror">
                                @error('name')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-neutral-700 mb-1.5">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="premium-input @error('email') ring-2 ring-red-400 border-red-400 @enderror">
                                @error('email')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-neutral-700 mb-1.5">Subject</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                   class="premium-input @error('subject') ring-2 ring-red-400 border-red-400 @enderror">
                            @error('subject')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-neutral-700 mb-1.5">Message</label>
                            <textarea id="message" name="message" rows="6"
                                      class="premium-input resize-none @error('message') ring-2 ring-red-400 border-red-400 @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
