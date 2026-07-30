<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Otorisasi private channel `chat.{customerId}` (routes/channels.php)
 * didelegasikan ke `User::canAccessCustomerChat()`, diuji langsung di sini
 * — bukan lewat HTTP ke /broadcasting/auth, karena driver broadcaster
 * "null" yang dipakai environment testing tidak benar-benar menjalankan
 * closure otorisasi (selalu sukses), jadi tes lewat HTTP tidak akan
 * mendeteksi kalau aturan otorisasinya salah.
 */
class ChatChannelAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_access_own_chat_channel(): void
    {
        $customer = User::factory()->create();

        $this->assertTrue($customer->canAccessCustomerChat($customer->id));
    }

    public function test_admin_can_access_any_customers_chat_channel(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        $this->assertTrue($admin->canAccessCustomerChat($customer->id));
    }

    public function test_customer_cannot_access_another_customers_chat_channel(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();

        $this->assertFalse($customer->canAccessCustomerChat($otherCustomer->id));
    }
}
