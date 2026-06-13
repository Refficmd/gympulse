@extends('layouts.public')

@section('title', 'About — GymPulse')
@section('meta_description', 'Learn about GymPulse — premium fitness intelligence, performance science, and the art of athletic living.')

@section('content')
    {{-- Hero --}}
    <section class="pt-36 pb-16 md:pt-44 md:pb-20 bg-neutral-900">
        <div class="container-premium">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="badge bg-sage-600 text-white mb-6">About</span>
                <h1 class="heading-serif text-heading-md md:text-heading text-white mb-6">
                    The <span class="text-sage-400">Pulse</span> of Modern Fitness
                </h1>
                <p class="text-lg md:text-xl text-neutral-400 leading-relaxed max-w-2xl">
                    We are a premium fitness editorial platform dedicated to science-backed training intelligence, evidence-based nutrition, and the mindset of champions.
                </p>
            </div>
        </div>
    </section>

    {{-- Mission --}}
    <section class="section-padding">
        <div class="container-premium">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20 items-center">
                <div data-aos="fade-right">
                    <span class="badge mb-5">Our Mission</span>
                    <h2 class="heading-serif text-heading-md text-neutral-900 mb-6">
                        Empowering Athletes Through Knowledge
                    </h2>
                    <div class="section-divider mb-6"></div>
                    <p class="text-neutral-600 text-base leading-relaxed mb-5">
                        At GymPulse, we believe every athlete deserves access to the same quality of fitness intelligence that elite performers rely on.
                    </p>
                    <p class="text-neutral-600 text-base leading-relaxed">
                        Our content is crafted by certified trainers, registered dietitians, and sports scientists who translate complex research into actionable protocols.
                    </p>
                </div>

                <div class="bg-neutral-900 p-8 md:p-12" data-aos="fade-left">
                    <h3 class="heading-serif text-heading-sm text-white mb-8">What We Stand For</h3>
                    <div class="space-y-8">
                        <div class="flex gap-5">
                            <span class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-sage-600 text-white text-sm font-bold">01</span>
                            <div>
                                <p class="text-sm font-semibold text-white mb-1.5">Evidence-Based</p>
                                <p class="text-sm text-neutral-400 leading-relaxed">Every article is grounded in peer-reviewed research and practical experience.</p>
                            </div>
                        </div>
                        <div class="flex gap-5">
                            <span class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-sage-600 text-white text-sm font-bold">02</span>
                            <div>
                                <p class="text-sm font-semibold text-white mb-1.5">Actionable Content</p>
                                <p class="text-sm text-neutral-400 leading-relaxed">Theory is valuable. Application transforms. We prioritize practical protocols.</p>
                            </div>
                        </div>
                        <div class="flex gap-5">
                            <span class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-sage-600 text-white text-sm font-bold">03</span>
                            <div>
                                <p class="text-sm font-semibold text-white mb-1.5">Premium Quality</p>
                                <p class="text-sm text-neutral-400 leading-relaxed">Editorial excellence is our standard. Every piece is crafted with care.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Quote --}}
    <section class="section-padding bg-cream-100">
        <div class="container-premium">
            <div class="max-w-2xl mx-auto text-center" data-aos="fade-up">
                <div class="w-14 h-[2px] bg-sage-500 mx-auto mb-8"></div>
                <blockquote class="heading-serif text-heading-sm md:text-heading-md text-neutral-900 italic leading-snug">
                    "The best investment you can make is in your own health and performance."
                </blockquote>
                <div class="w-14 h-[2px] bg-sage-500 mx-auto mt-8 mb-5"></div>
                <p class="text-sm font-medium text-neutral-600 uppercase tracking-wider">— GymPulse Editorial</p>
            </div>
        </div>
    </section>
@endsection
