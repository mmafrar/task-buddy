<?php

namespace Database\Factories;

use App\Models\Bug;
use App\Models\User;
use App\Models\Story;
use App\Enums\Severity;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bug>
 */
class BugFactory extends Factory
{
    protected $model = Bug::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'label' => $this->faker->word,
            'description' => $this->faker->paragraph,
            'severity' => $this->faker->randomElement(Severity::cases())->value,
            'status' => $this->faker->randomElement(Status::cases())->value,
            'story_id' => Story::factory(),
            'user_id' => User::factory(),
        ];
    }
}