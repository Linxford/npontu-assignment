<?php

// tests/Feature/ActivityTest.php
// Basic feature tests

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_activity()
    {
        $user = User::factory()->create();
        $activityType = ActivityType::factory()->create();

        $response = $this->actingAs($user)->post('/activities', [
            'activity_type_id' => $activityType->id,
            'activity_date' => now()->format('Y-m-d'),
            'remarks' => 'Test activity',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('activities', [
            'activity_type_id' => $activityType->id,
            'status' => 'pending',
            'created_by' => $user->id,
        ]);
    }

    public function test_user_can_update_activity_status()
    {
        $user = User::factory()->create();
        $activity = Activity::factory()->create(['created_by' => $user->id]);

        $response = $this->actingAs($user)->put("/activities/{$activity->id}", [
            'status' => 'done',
            'remarks' => 'Completed task',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'status' => 'done',
            'updated_by' => $user->id,
        ]);
    }

    public function test_activity_update_creates_log()
    {
        $user = User::factory()->create();
        $activity = Activity::factory()->create(['created_by' => $user->id]);

        $this->actingAs($user)->put("/activities/{$activity->id}", [
            'status' => 'done',
            'remarks' => 'Completed',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'activity_id' => $activity->id,
            'user_id' => $user->id,
            'new_status' => 'done',
        ]);
    }

    public function test_unauthenticated_user_cannot_access_activities()
    {
        $response = $this->get('/activities');
        $response->assertRedirect('/login');
    }
}