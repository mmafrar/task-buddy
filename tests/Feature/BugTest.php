<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Bug;
use App\Models\Story;
use App\Enums\Status;
use App\Enums\Severity;

class BugTest extends TestCase
{
    use RefreshDatabase;


    #[Test]
    public function user_create_new_bug()
    {
         // Create a user
         $user = User::factory()->create();

         // Create a user story
         $story = Story::factory()->create();
 
         // Simulate a bug creation request
         $response = $this->actingAs($user)
                          ->post('/dashboard/bugs', [
                              'title' => 'Unable to access bug page',
                              'label' => 'New Bug Label',
                              'description' => 'This is a test bug description.',
                              'severity' => Severity::HIGH->value,
                              'status' => Status::TO_DO->value,
                              'story_id' => $story->id,
                              'user_id' => $user->id,
                          ]);
 
         // Assert that the bug was created successfully
         $response->assertRedirect('dashboard/bugs')
                  ->assertSessionHas('success', 'Bug created successfully.');
 
         // Assert that the bug exists in the database
         $this->assertDatabaseHas('bugs', [
             'title' => 'Unable to access bug page',
             'label' => 'New Bug Label',
             'description' => 'This is a test bug description.',
             'severity' => Severity::HIGH->value,
             'status' => Status::TO_DO->value,
             'story_id' => $story->id,
             'user_id' => $user->id,
         ]);
     }

     #[Test]
     public function user_create_new_bug_failed()
     {
        //Create a user
        $user = User::factory()->create();

        //Create new story
        $story = Story::factory()->create();

        //Create new bug
        $response = $this->actingAs($user)
        ->post('/dashboard/bugs', [
            'label' => 'New Bug Label',
            'description' => 'This is a test bug description.',
            'severity' => Severity::HIGH->value,
            'status' => Status::TO_DO->value,
            'story_id' => $story->id,
            'user_id' => $user->id,
        ]);

        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseMissing('bugs', [
            'title'=> 'invalidtitle',
        ]);


     }

     #[Test]
     public function user_update_existing_bug()
    {
    
    $user = User::factory()->create();

    // Create a user story
    $story = Story::factory()->create();

    // Create a bug associated with the story
    $bug = Bug::factory()->create([
        'title' => 'Unable to access bug page',
        'label' => 'New Bug Label',
        'description' => 'This is a test bug description.',
        'severity' => Severity::HIGH->value,
        'status' => Status::TO_DO->value,
        'story_id' => $story->id,
        'user_id' => $user->id,
    ]);

    // Simulate a bug update request
    $response = $this->actingAs($user)
                     ->put('/dashboard/bugs/' . $bug->id, [
                         'title' => 'Unable to access contact page',
                         'label' => 'Updated Bug Label',
                         'description' => 'Updated bug description.',
                         'severity' => Severity::LOW->value,
                         'status' => Status::IN_PROGRESS->value,
                         'story_id' => $story->id,
                         'user_id' => $user->id,
                     ]);

    // Assert that the bug was updated successfully
    $response->assertRedirect('/dashboard/bugs')
             ->assertSessionHas('success', 'Bug updated successfully.');

    // Refresh the bug instance from the database
    $bug->refresh();

    // Assert that the bug attributes are updated
    $this->assertEquals('Unable to access contact page', $bug->title);
    $this->assertEquals('Updated Bug Label', $bug->label);
    $this->assertEquals('Updated bug description.', $bug->description);
    $this->assertEquals('Low', $bug->severity->value);
    $this->assertEquals('In progress', $bug->status->value);

    }

    #[Test]
    public function user_update_existing_bug_failed()
    {
    
        $user = User::factory()->create();

    // Create a user story
    $story = Story::factory()->create();

    // Create a bug associated with the story
    $bug = Bug::factory()->create([
        'title' => 'Unable to access bug page',
        'label' => 'New Bug Label',
        'description' => 'This is a test bug description.',
        'severity' => Severity::HIGH->value,
        'status' => Status::TO_DO->value,
        'story_id' => $story->id,
        'user_id' => $user->id,
    ]);

    // Simulate a bug update request
    $response = $this->actingAs($user)
                     ->put('/dashboard/bugs/' . $bug->id, [
                         'label' => 'Updated Bug Label',
                         'description' => 'Updated bug description.',
                         'severity' => Severity::LOW->value,
                         'status' => Status::IN_PROGRESS->value,
                         'story_id' => $story->id,
                         'user_id' => $user->id,
                     ]);

    $response->assertSessionHasErrors([
        'title' ]);
    $this->assertDatabaseMissing('bugs', [
            'title'=> 'invalidtitle',
        ]);

    }

    #[Test]
    public function user_delete_existing_bug()
    {
        //Create a user
        $user = User::factory()->create();

        $this->actingAs($user);

        // Create a story
        $story = Story::factory()->create();

        // Create a bug associated with the story
        $bug = Bug::factory()->create(['story_id' => $story->id]);

        // Send delete request to destroy method
        $response = $this->delete('/dashboard/bugs/' . $bug->id);

        // Assert that the bug is deleted
        $this->assertDatabaseMissing('bugs', ['id' => $bug->id]);

        // Assert that the user is redirected to the bugs dashboard with a success message
        $response->assertRedirect('/dashboard/bugs');
        $response->assertSessionHas('success', 'Bug deleted successfully.');
    }

    
}