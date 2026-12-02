<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'user_id' => User::factory(),
            'shelf_id' => Shelf::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(),
            'published_year' => fake()->numberBetween(1950, 2026),
            'is_available' => false,
        ];
    }

    public function available(): static
    {
        return $this->state(fn () => ['is_available' => true]);
    }
}
