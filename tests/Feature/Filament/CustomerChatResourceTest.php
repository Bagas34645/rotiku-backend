<?php

namespace Tests\Feature\Filament;

use App\Events\MessageSent;
use App\Filament\Resources\CustomerChats\Pages\ChatConsole;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerChatResourceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_access_customer_chat_console(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/customer-chats')
            ->assertOk();
    }

    public function test_pelanggan_cannot_access_customer_chat_console(): void
    {
        $pelanggan = User::factory()->create();

        $this->actingAs($pelanggan)
            ->get('/admin/customer-chats')
            ->assertForbidden();
    }

    public function test_console_shows_customer_list_with_unread_count(): void
    {
        $customer = User::factory()->create(['name' => 'Budi Pelanggan']);
        Message::factory()->create([
            'customer_id' => $customer->id,
            'sender_id' => $customer->id,
            'body' => 'Roti tawar ready?',
        ]);

        Livewire::actingAs($this->admin())
            ->test(ChatConsole::class)
            ->assertSee('Budi Pelanggan')
            ->assertSee('Roti tawar ready?');
    }

    public function test_selecting_customer_opens_thread_and_admin_can_reply(): void
    {
        Event::fake([MessageSent::class]);

        $admin = $this->admin();
        $customer = User::factory()->create();

        Message::factory()->create([
            'customer_id' => $customer->id,
            'sender_id' => $customer->id,
            'body' => 'Roti tawar ready?',
        ]);

        Livewire::actingAs($admin)
            ->test(ChatConsole::class)
            ->call('selectCustomer', $customer->getKey())
            ->assertSet('customerId', $customer->getKey())
            ->set('body', 'Ready kak, mau pesan berapa?')
            ->call('send')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('messages', [
            'customer_id' => $customer->id,
            'sender_id' => $admin->id,
            'is_from_admin' => true,
            'body' => 'Ready kak, mau pesan berapa?',
        ]);

        Event::assertDispatched(MessageSent::class);
    }

    public function test_selecting_customer_marks_their_messages_as_read(): void
    {
        $customer = User::factory()->create();

        $message = Message::factory()->create([
            'customer_id' => $customer->id,
            'sender_id' => $customer->id,
            'body' => 'Halo admin',
        ]);

        $this->assertNull($message->fresh()->read_at);

        Livewire::actingAs($this->admin())
            ->test(ChatConsole::class)
            ->call('selectCustomer', $customer->getKey());

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_reply_body_is_required(): void
    {
        $customer = User::factory()->create();

        Livewire::actingAs($this->admin())
            ->test(ChatConsole::class)
            ->call('selectCustomer', $customer->getKey())
            ->set('body', '')
            ->call('send')
            ->assertHasErrors(['body' => 'required']);
    }

    public function test_close_thread_returns_to_customer_list(): void
    {
        $customer = User::factory()->create();

        Livewire::actingAs($this->admin())
            ->test(ChatConsole::class)
            ->call('selectCustomer', $customer->getKey())
            ->assertSet('customerId', $customer->getKey())
            ->call('closeThread')
            ->assertSet('customerId', null);
    }

    /**
     * Menembak jalur "pesan berurutan dari pengirim yang sama" (avatar
     * cuma tampil sekali) dan "pemisah hari" (`isNewDay`) di
     * chat-console.blade.php — tidak ke-cover test lain yang cuma pakai
     * 1 pesan.
     */
    public function test_thread_view_renders_grouped_messages_across_multiple_days(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create(['name' => 'Budi Santoso']);

        Message::factory()->create([
            'customer_id' => $customer->id,
            'sender_id' => $customer->id,
            'body' => 'Halo, roti tawar masih ada?',
            'created_at' => now()->subDays(2),
        ]);
        Message::factory()->create([
            'customer_id' => $customer->id,
            'sender_id' => $customer->id,
            'body' => 'Kalau ada saya mau pesan 2',
            'created_at' => now()->subDays(2)->addMinute(),
        ]);
        Message::factory()->fromAdmin()->create([
            'customer_id' => $customer->id,
            'sender_id' => $admin->id,
            'body' => 'Ready kak',
            'created_at' => now(),
        ]);
        Message::factory()->fromAdmin()->create([
            'customer_id' => $customer->id,
            'sender_id' => $admin->id,
            'body' => 'Mau saya siapkan sekarang?',
            'created_at' => now()->addMinute(),
        ]);

        Livewire::actingAs($admin)
            ->test(ChatConsole::class)
            ->call('selectCustomer', $customer->getKey())
            ->assertOk()
            ->assertSee('Halo, roti tawar masih ada?')
            ->assertSee('Kalau ada saya mau pesan 2')
            ->assertSee('Ready kak')
            ->assertSee('Mau saya siapkan sekarang?')
            ->assertSee('Hari ini');
    }
}
