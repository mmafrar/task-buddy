<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Enums\Status;
use App\Enums\Priority;

class StoryTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_can_create_a_story()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Valid data
        $storyData = [
            'title' => 'I want to create account',
            'description' => 'Lorem Ipsum',
            'status' => Status::TO_DO->value,
            'priority' => Priority::MEDIUM->value,
        ];

        // Validate the data
        $validator = Validator::make($storyData, [
            'title' => 'required|string|max:255',
            'label' => 'nullable|string|max:100',
            'description' => 'required|string',
            'priority' => 'required|in:' . implode(',', array_keys(Priority::values())),
            'status' => 'required|in:' . implode(',', array_keys(Status::values())),
            'points' => 'nullable|integer|default:0',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Assert that validation passes
        $this->assertTrue($validator->passes());
    }

    #[Test]
    public function user_cannot_create_story_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Invalid data (missing title)
        $invalidData = [
            'title' => '', // Missing title
            'description' => 'Lorem Ipsum',
            'status' => Status::TO_DO->value,
            'priority' => Priority::MEDIUM->value,
        ];

        // Validate the data
        $validator = Validator::make($invalidData, [
            'title' => 'required|string|max:255',
            'label' => 'nullable|string|max:100',
            'description' => 'required|string',
            'priority' => 'required|in:' . implode(',', array_keys(Priority::values())),
            'status' => 'required|in:' . implode(',', array_keys(Status::values())),
            'points' => 'nullable|integer|default:0',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Assert that validation fails
        $this->assertFalse($validator->passes());
    }
}
