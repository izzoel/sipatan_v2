<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DisasterReport>
 */
class DisasterReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'admin_id' => User::factory(),
            'tim_id' => User::factory(),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'latlong' => $this->faker->latitude() . ', ' . $this->faker->longitude(),
            'distance' => $this->faker->randomFloat(2, 1, 100) . ' km',
            'location_name' => $this->faker->address(),
            'image' => $this->faker->imageUrl(),
            'status' => $this->faker->randomElement(['sent', 'accepted', 'otw', 'process', 'finish']),
        ];
    }
}
