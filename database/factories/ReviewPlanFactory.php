<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReviewPlan>
 */
class ReviewPlanFactory extends Factory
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
            'folder_id' => \App\Models\Folder::factory()->review(),
            'juz_text' => 'الأجزاء',
            'day_text' => 'الأيام',
            'face_text' => 'الأوجه',
            'type' => 0,
            'review_faces' => 1,
            'days' => 5,
        ];
    }
}
