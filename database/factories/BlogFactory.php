<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(10);
        return [
            'title' => $title,
            'category_id' => \App\Models\Category::factory(),
            'type' => $this->faker->randomElement(['Berita', 'Pengumuman']),
            'slug' => Str::slug($title),
            'excerpt' => $this->faker->paragraph(2),
            'body' => $this->faker->paragraph(10),
            'status' => true,
            'published_at' => now(),
        ];
    }
}
