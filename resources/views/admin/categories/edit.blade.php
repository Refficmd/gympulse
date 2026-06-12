@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Edit Category</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $category->name }}</p>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 max-w-lg">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <x-input-label for="name" value="Name" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category->name)" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="slug" value="Slug (auto-generated if empty)" />
                <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $category->slug)" />
                <x-input-error :messages="$errors->get('slug')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="icon" value="Icon (FontAwesome class)" />
                <x-text-input id="icon" name="icon" type="text" class="mt-1 block w-full" :value="old('icon', $category->icon)" />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">e.g. fas fa-dumbbell, fas fa-utensils, fas fa-heart</p>
                <x-input-error :messages="$errors->get('icon')" class="mt-2" />
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-save mr-1"></i> Update
                </button>
                <a href="{{ route('admin.categories.index') }}"
                   class="px-6 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    Cancel
                </a>
            </div>
        </div>
    </form>
@endsection
