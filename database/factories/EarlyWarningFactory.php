<?php

namespace Database\Factories;

use App\Models\DisasterCategory;
use App\Models\EarlyWarning;
use App\Models\Subdistrict;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EarlyWarning>
 */
class EarlyWarningFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $disasterCategory = DisasterCategory::inRandomOrder()->first();
        $subdistricts = Subdistrict::inRandomOrder()->limit(3)->get();

        return [
            'title' => $this->faker->sentence,
            'image' => $this->faker->imageUrl(),
            'disaster_category_id' => $disasterCategory->id,
            'subdistrict_id' => $subdistricts->pluck('id')->toArray(), // Array of subdistrict ids
            'affected_locations' => $subdistricts->pluck('name')->toArray(), // Array of subdistrict names
            'disaster_forecast_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'description' => $this->faker->paragraph,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (EarlyWarning $earlyWarning) {
            $subdistricts = Subdistrict::inRandomOrder()->limit(3)->pluck('id');
            $earlyWarning->subdistricts()->attach($subdistricts);
        });
    }
}
