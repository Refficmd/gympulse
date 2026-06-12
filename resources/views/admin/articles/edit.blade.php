@extends('admin.layouts.app')

@section('title', 'Edit Article')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Edit Article</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $article->title }}</p>
    </div>

    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $article->title)" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="slug" value="Slug (auto-generated if empty)" />
                    <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $article->slug)" />
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="content" value="Content" />
                    <textarea id="content" name="content" rows="15"
                              class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                              required>{{ old('content', $article->content) }}</textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="image" value="Featured Image" />
                    <input type="file" id="image" name="image"
                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/50 dark:file:text-indigo-300" />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Max 2MB. Leave empty to keep current image.</p>
                    @if ($article->image)
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ $article->image_url }}" alt="" class="w-20 h-14 rounded object-cover">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Current image</span>
                        </div>
                    @endif
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div>
                    <x-input-label for="category_id" value="Category" />
                    <select id="category_id" name="category_id" required
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="author" value="Author" />
                    <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" :value="old('author', $article->author)" required />
                    <x-input-error :messages="$errors->get('author')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="published_at" value="Published At" />
                    <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full"
                                  :value="old('published_at', $article->published_at?->format('Y-m-d\TH:i'))" />
                    <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1"
                           {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <x-input-label for="is_featured" value="Featured Article" />
                </div>

                <div>
                    <x-input-label for="meta_title" value="Meta Title (max 60 chars)" />
                    <x-text-input id="meta_title" name="meta_title" type="text" class="mt-1 block w-full" :value="old('meta_title', $article->meta_title)" />
                    <x-input-error :messages="$errors->get('meta_title')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="meta_description" value="Meta Description (max 160 chars)" />
                    <textarea id="meta_description" name="meta_description" rows="3"
                              class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('meta_description', $article->meta_description) }}</textarea>
                    <x-input-error :messages="$errors->get('meta_description')" class="mt-2" />
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                            class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-save mr-1"></i> Update
                    </button>
                    <a href="{{ route('admin.articles.index') }}"
                       class="px-6 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
