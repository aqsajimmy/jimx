<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Template>
 */
class TemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //base on the Template model
            'name' => ucfirst($this->faker->unique()->words(3, true)),
            'slug' => $this->faker->unique()->slug,
            'image' => "https://placehold.co/800x500/6E5DC6/white?text=Main+Cover",
            'gallery' => [
                "https://placehold.co/800x500/6E5DC6/white?text=Preview+1",
                "https://placehold.co/800x500/0284c7/white?text=Preview+2",
                "https://placehold.co/800x500/10b981/white?text=Preview+3",
                "https://placehold.co/800x500/f59e0b/white?text=Preview+4",
            ],
            'description' => $this->faker->sentence,
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id,
            'file_name' => $this->faker->unique()->slug . '.zip',
            'file_url' => $this->faker->unique()->url,
            'file_size' => $this->faker->numberBetween(1000, 100000),
            'demo_url' => $this->faker->url,
            'downloads' => $this->faker->numberBetween(0, 1000),
            'price' => $this->faker->numberBetween(0, 100),
            'status' => $this->faker->numberBetween(0, 1),
            'discount' => $this->faker->numberBetween(0, 100),
            'author_id' => \App\Models\User::inRandomOrder()->first()->id,
            'created_at' => now(),
        ];
    }
}
