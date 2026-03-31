<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FieldAssignment>
 */
class FieldAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'report_id' => \App\Models\DisasterReport::factory(),
            'team_leader' => User::where('status', 'leader')->inRandomOrder()->first()->id,
            'team_member' => json_encode(User::where('status', 'member')->inRandomOrder()->take(rand(1, 5))->pluck('id')->toArray()),
            'name' => $this->faker->name(),
            'equipment_description' => $this->faker->sentence(),
            'feedback_report' => $this->faker->paragraph(),
            'status' => 'process',
        ];
    }
}
