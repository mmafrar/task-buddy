<?php

namespace Database\Factories;

use App\Models\Story;
use App\Enums\Priority;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

class StoryFactory extends Factory
{
    protected $model = Story::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'status' => $this->faker->randomElement(Status::cases())->value,
            'priority' => $this->faker->randomElement(Priority::cases())->value,
        ];
    }
}
