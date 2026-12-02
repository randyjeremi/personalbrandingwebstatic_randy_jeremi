<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogComment>
 */
class BlogCommentFactory extends Factory
{
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'blog_id' => Blog::factory(),
            'name' => fake()->name(),
            'email' => fake()->boolean(70) ? fake()->safeEmail() : null,
            'body' => fake()->sentences(fake()->numberBetween(1, 3), true),
            'created_at' => $date,
            'updated_at' => $date,
        ];
    }
}
