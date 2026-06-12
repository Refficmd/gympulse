@extends('layouts.public')

@section('title', 'About - GymPulse')
@section('meta_title', 'About - GymPulse')
@section('meta_description', 'Learn more about GymPulse - your trusted source for fitness tips, workout guides, and healthy lifestyle advice.')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                <i class="fas fa-info-circle text-indigo-500 mr-2"></i>About GymPulse
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Your trusted source for fitness knowledge and healthy living.
            </p>
        </div>

        <div class="prose prose-gray dark:prose-invert max-w-none">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-8 border border-gray-200 dark:border-gray-700 mb-8">
                <h2>Our Mission</h2>
                <p>
                    At GymPulse, we are dedicated to empowering individuals on their fitness journey
                    with science-backed information, practical workout guides, and nutrition advice
                    that delivers real results.
                </p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl p-8 border border-gray-200 dark:border-gray-700 mb-8">
                <h2>Our Vision</h2>
                <p>
                    We envision a world where everyone has access to quality fitness education and
                    the motivation to lead a healthier, more active lifestyle. We believe that
                    fitness is not just about physical transformation, but about building mental
                    strength, discipline, and confidence.
                </p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl p-8 border border-gray-200 dark:border-gray-700 mb-8">
                <h2>What We Offer</h2>
                <ul>
                    <li><strong>Expert-Backed Articles</strong> — Researched and written by fitness professionals and nutritionists</li>
                    <li><strong>Workout Guides</strong> — Step-by-step exercise tutorials for all levels</li>
                    <li><strong>Nutrition Advice</strong> — Evidence-based dietary guidance for optimal performance</li>
                    <li><strong>Healthy Lifestyle Tips</strong> — Holistic approach to wellness including sleep, recovery, and mental health</li>
                </ul>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl p-8 border border-gray-200 dark:border-gray-700">
                <h2>Our Team</h2>
                <p>
                    GymPulse is built by a passionate team of fitness enthusiasts, certified personal trainers,
                    and registered dietitians. We are committed to providing accurate, up-to-date, and
                    practical fitness information to help you achieve your goals.
                </p>
            </div>
        </div>
    </div>
@endsection
