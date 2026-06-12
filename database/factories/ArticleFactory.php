<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'category_id'      => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'title'            => $title,
            'slug'             => Str::slug($title),
            'image'            => null,
            'content'          => collect(fake()->paragraphs(8))->implode("\n\n"),
            'author'           => fake()->name(),
            'meta_title'       => Str::limit($title, 60),
            'meta_description' => fake()->sentence(),
            'views'            => fake()->numberBetween(0, 1000),
            'is_featured'      => fake()->boolean(20),
            'published_at'     => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
