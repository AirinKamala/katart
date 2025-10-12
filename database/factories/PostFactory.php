<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;
use Faker\Factory as Faker;



/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = \App\Models\Post::class;
    public function definition(): array
    {
        $title = $this->faker->sentence(rand(3,7));
        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug'=> Str::slug($title, '-'),
            'content' => $this->faker->paragraphs(rand(3,5), true),
            'is_published'=> $this->faker->boolean(80),
            'published_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 years', 'now'),
        ];
    }

    public function published(){
        return $this->state(function (array $attributes){
            return [
                'is_published' =>true,
                'published_at' => now(),
            ];
        });
    }
}
