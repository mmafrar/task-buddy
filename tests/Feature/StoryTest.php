<?php

namespace Tests\Feature;

use App\Http\Controllers\StoryController;
use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoryTest extends TestCase
{
  
    use RefreshDatabase;

    #[Test]
    public function user_can_show_story_list(){

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/stories');

        // Assert the response status
        $response->assertStatus(200);

        // Assert that the view contains the expected view name
        $response->assertViewIs('stories.list');

    }


    #[Test]
    public function user_can_create_a_story()
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $storyData = [
            'title' => 'I want to create account',
            'description'=> 'Lorem Ipsum',
            'status' => 'To do',
            'priority' => 'Medium',
        ];

        $response = $this->post('/dashboard/stories', $storyData); 

        $response->assertRedirect('/dashboard/stories'); 
        $response->assertSessionHas('success', 'Story created successfully.');
        $this->assertDatabaseHas('stories', $storyData);

    }

    #[Test]
    public function user_can_update_story(){

        // Create a user and a story
        $user = User::factory()->create();

        $this->actingAs($user);

        $story = Story::factory()->create([
            'title' => 'I want to manage the user account',
            'description' => 'Lorem Ipsum',
            'status' => 'To do',
            'priority' => 'Low',
        ]);

        // Act: Update the story
        $updatedData = [
            'title' => 'I want to manage the branch',
            'description' => 'Lorem Ipsum bla bla',
            'status' => 'In progress',
            'priority' => 'High',
        ];

        $response = $this->put("/dashboard/stories/{$story->id}", $updatedData);

        // Assert: Check if the story was updated correctly
        $response->assertRedirect('dashboard/stories')
                 ->assertSessionHas('success', 'Story updated successfully.');

        $this->assertDatabaseHas('stories', [
            'id' => $story->id,
            'title' => 'I want to manage the branch',
            'description' => 'Lorem Ipsum bla bla',
            'status' => 'In progress',
            'priority' => 'High',
        ]);
    }

    #[Test]
    public function user_can_delete_story(){

        // Create user and acting as that user
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a story
        $story = Story::factory()->create([
            'title' => 'I want to manage the user account',
            'description' => 'Lorem Ipsum',
            'status' => 'To do',
            'priority' => 'Low',
        ]);

        // Perform the delete request
        $response = $this->delete("/dashboard/stories/{$story->id}");

        // Assert redirection and session message
        $response->assertRedirect('/dashboard/stories');
        $response->assertSessionHas('success', 'Story deleted successfully.');

        // Assert that the story is deleted from the database
        $this->assertDatabaseMissing('stories', ['id' => $story->id]);
    }
 
    

}
