<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PollApplicationFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_text_only_feedback_is_saved_without_ratings_and_cannot_be_submitted_twice(): void
    {
        $user = User::factory()->create(['phone' => '09123456789', 'account_type' => 'individual']);
        $this->actingAs($user, 'sanctum');

        $this->postJson('/api/poll', ['text_only' => true, 'description' => ' '])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['description']);
        $this->postJson('/api/poll', ['text_only' => true, 'description' => 'پیشنهاد کاربر'])
            ->assertCreated()
            ->assertJsonPath('data.description', 'پیشنهاد کاربر')
            ->assertJsonPath('data.app_rate', null);
        $this->getJson('/api/poll/my-poll')->assertOk()->assertJsonPath('data.description', 'پیشنهاد کاربر');
        $this->postJson('/api/poll', ['text_only' => true, 'description' => 'ارسال تکراری'])->assertBadRequest();
        $this->assertDatabaseCount('poll_applications', 1);
    }

    public function test_legacy_rated_submission_keeps_its_validation_and_scores(): void
    {
        $user = User::factory()->create(['phone' => '09123456788', 'account_type' => 'individual']);
        $this->actingAs($user, 'sanctum');

        $this->postJson('/api/poll', ['description' => 'پیشنهاد بدون انتخاب شیوه جدید'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['app_rate', 'tech_rate', 'support_rate']);

        $this->postJson('/api/poll', ['app_rate' => 'خوب', 'tech_rate' => 'متوسط', 'support_rate' => 'ضعیف'])
            ->assertCreated()
            ->assertJsonPath('data.tech_rate', 'متوسط');
    }
}
