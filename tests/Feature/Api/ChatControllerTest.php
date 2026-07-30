<?php

namespace Tests\Feature\Api;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_can_send_and_list_own_messages(): void
    {
        $pelanggan = User::factory()->create();

        $send = $this->actingAs($pelanggan, 'sanctum')
            ->postJson('/api/chat/messages', ['body' => 'Roti tawar masih ada?']);

        $send->assertCreated()
            ->assertJsonFragment(['body' => 'Roti tawar masih ada?', 'is_from_admin' => false]);

        $list = $this->actingAs($pelanggan, 'sanctum')->getJson('/api/chat/messages');

        $list->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_message_body_is_required(): void
    {
        $pelanggan = User::factory()->create();

        $this->actingAs($pelanggan, 'sanctum')
            ->postJson('/api/chat/messages', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['body']);
    }

    public function test_unauthenticated_user_cannot_access_chat(): void
    {
        $this->getJson('/api/chat/messages')->assertStatus(401);
        $this->postJson('/api/chat/messages', ['body' => 'Halo'])->assertStatus(401);
    }

    public function test_pelanggan_cannot_see_another_pelanggans_messages(): void
    {
        $siti = User::factory()->create();
        $budi = User::factory()->create();

        Message::factory()->create([
            'customer_id' => $budi->id,
            'sender_id' => $budi->id,
            'body' => 'Pesan rahasia Budi',
        ]);

        $response = $this->actingAs($siti, 'sanctum')->getJson('/api/chat/messages');

        $response->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_fetching_messages_marks_admin_replies_as_read(): void
    {
        $pelanggan = User::factory()->create();

        $reply = Message::factory()->fromAdmin()->create([
            'customer_id' => $pelanggan->id,
            'body' => 'Ready kak, mau pesan berapa?',
        ]);

        $this->assertNull($reply->fresh()->read_at);

        $this->actingAs($pelanggan, 'sanctum')->getJson('/api/chat/messages')->assertOk();

        $this->assertNotNull($reply->fresh()->read_at);
    }
}
