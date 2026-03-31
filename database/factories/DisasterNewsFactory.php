<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DisasterNews>
 */
class DisasterNewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6),
            'disaster_date' => $this->faker->date(),
            'disaster_location' => $this->faker->city(),
            'sub_description' => $this->faker->text(200),
            'description' => $this->faker->paragraph(6),
            'news_source' => $this->faker->url(),
            'image' => $this->faker->imageUrl(),
        ];
    }
}
