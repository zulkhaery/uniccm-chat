<?php

namespace Tests\Feature;

use App\Jobs\CreateMessageJob;
use App\Jobs\CreateRoomJob;
use App\Jobs\CreateUserJob;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_live_chat_demo_page_is_available(): void
    {
        $this->get('/demo')
            ->assertOk()
            ->assertSee('Live Chat API Demo')
            ->assertSee('/api/users')
            ->assertSee('/api/rooms')
            ->assertSee('/api/messages')
            ->assertSee('id="userId"', false)
            ->assertDontSee('type="number" min="1" class="form-control" value="1"', false);
    }

    public function test_live_chat_api_creates_records_through_queue_jobs(): void
    {
        $this->postJson('/api/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
        ])
            ->assertAccepted()
            ->assertJsonPath('status', 'queued')
            ->assertJsonStructure(['request_id', 'message']);

        $this->postJson('/api/rooms', [
            'name' => 'General',
        ])
            ->assertAccepted()
            ->assertJsonPath('status', 'queued');

        $user = User::query()->where('email', 'budi@example.com')->firstOrFail();
        $room = Room::query()->where('name', 'General')->firstOrFail();

        $this->postJson('/api/messages', [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'message' => 'Halo!',
        ])
            ->assertAccepted()
            ->assertJsonPath('status', 'queued');

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
        ]);
        $this->assertDatabaseHas('rooms', [
            'name' => 'General',
        ]);
        $this->assertDatabaseHas('messages', [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'message' => 'Halo!',
        ]);
    }

    public function test_live_chat_api_lists_database_records(): void
    {
        $user = User::factory()->create();
        $room = Room::create(['name' => 'General']);
        $room->messages()->create([
            'user_id' => $user->id,
            'message' => 'Halo!',
        ]);

        $this->getJson('/api/rooms')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'General');

        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonPath('data.0.email', $user->email);

        $this->getJson("/api/rooms/{$room->id}/messages")
            ->assertOk()
            ->assertJsonPath('data.0.message', 'Halo!')
            ->assertJsonPath('data.0.user.name', $user->name);
    }

    public function test_live_chat_api_dispatches_jobs_to_chat_queue(): void
    {
        Queue::fake();

        $this->postJson('/api/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
        ])
            ->assertAccepted();

        $this->postJson('/api/rooms', [
            'name' => 'General',
        ])
            ->assertAccepted();

        Queue::assertPushedOn('chat', CreateUserJob::class);
        Queue::assertPushedOn('chat', CreateRoomJob::class);
    }

    public function test_message_creation_requires_existing_room_and_user(): void
    {
        $this->postJson('/api/messages', [
            'room_id' => 999,
            'user_id' => 999,
            'message' => 'Halo!',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['room_id', 'user_id']);

        Queue::fake();

        $user = User::factory()->create();
        $room = Room::create(['name' => 'General']);

        $this->postJson('/api/messages', [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'message' => 'Halo!',
        ])
            ->assertAccepted();

        Queue::assertPushedOn('chat', CreateMessageJob::class);
    }
}
