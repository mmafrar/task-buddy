<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use App\Models\Story;
use App\Enums\Status;
use App\Enums\Severity;
use Illuminate\Validation\Rule;

class BugTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_create_valid_bug()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $story = Story::factory()->create();

        // Valid data
        $bugData = [
            'title' => 'Unable to access bug page',
            'description' => 'This is a test bug description.',
            'label' => 'New Bug Label',
            'status' => Status::TO_DO->value,
            'severity' => Severity::HIGH->value, 
            'story_id' => $story->id,
            'user_id' => $user->id,
        ];

        // Validate the data
        $validator = Validator::make($bugData, [
            'title' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:' . implode(',', array_keys(Severity::values())),
            'status' => 'required|in:' . implode(',', array_keys(Status::values())),
            'story_id' => 'required|exists:stories,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Assert that validation passes
        $this->assertTrue($validator->passes());
    }

    #[Test]
    public function user_create_invalid_bug()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Valid data missing title and story_id
        $bugData = [
            'description' => 'This is a test bug description.',
            'label' => 'New Bug Label',           
            'status' => Status::TO_DO->value,
            'severity' => Severity::HIGH->value, 
        ];

        // Validate the data
        $validator = Validator::make($bugData, [
            'title' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:' . implode(',', array_keys(Severity::values())),
            'status' => 'required|in:' . implode(',', array_keys(Status::values())),
            'story_id' => 'required|exists:stories,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Assert that validation fails
        $this->assertFalse($validator->passes());
    }
}
