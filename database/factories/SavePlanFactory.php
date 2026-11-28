<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SavePlan>
 */
class SavePlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'folder_id' => \App\Models\Folder::factory(),
            'juz_text' => 'الجزء',
            'day_text' => 'الأيام',
            'face_text' => 'الأوجه',
            'direction' => 1,
            'juz' => 30,
            'save_faces' => 1,
            'confirm_faces' => 0,
            'days' => 5,
            'is_same' => 0,
        ];
    }
}
