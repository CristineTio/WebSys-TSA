<?php

namespace Tests\Feature;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_check_endpoint_returns_200(): void
    {
        $response = $this->get('/up');

        $response->assertStatus(200);
    }

    public function test_public_pages_render_without_authentication(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/tasks')->assertStatus(200);
        $this->get('/profile')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
    }

    public function test_authenticated_user_can_create_complete_and_archive_task(): void
    {
        Mail::fake();
        config(['mail.task_notification_email' => 'notify@example.com']);

        $user = User::create([
            'full_name' => 'Task Tester',
            'username' => 'tasktester101',
            'email' => 'tester@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->post('/tasks', [
                'title' => 'Deploy to Render',
                'task_date' => '2026-12-05',
                'status' => 'pending',
            ])
            ->assertRedirect(route('tasks'));

        $task = Task::where('title', 'Deploy to Render')->firstOrFail();

        $this->actingAs($user)
            ->put("/tasks/{$task->id}", [
                'title' => 'Deploy to Render',
                'task_date' => '2026-12-05',
                'status' => 'done',
            ])
            ->assertRedirect(route('tasks'));

        Mail::assertSent(TaskCompletedMail::class, function (TaskCompletedMail $mail) {
            return $mail->hasTo('notify@example.com');
        });

        $this->actingAs($user)
            ->delete("/tasks/{$task->id}")
            ->assertRedirect(route('tasks'));

        $this->assertTrue($task->fresh()->is_archived);
    }
}
