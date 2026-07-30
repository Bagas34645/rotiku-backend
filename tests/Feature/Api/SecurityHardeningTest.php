<?php

namespace Tests\Feature\Api;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_error_format_is_consistent(): void
    {
        $response = $this->postJson('/api/register', []);

        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors'])
            ->assertJsonValidationErrors(['name', 'email', 'password'])
            ->assertJsonFragment(['name' => ['Nama wajib diisi.']]);
    }

    public function test_authentication_error_format_is_consistent(): void
    {
        $response = $this->getJson('/api/profil');

        $response->assertStatus(401)
            ->assertExactJson(['message' => 'Unauthenticated.']);
    }

    public function test_invalid_token_also_returns_consistent_401(): void
    {
        $response = $this->getJson('/api/profil', [
            'Authorization' => 'Bearer this-token-does-not-exist',
        ]);

        $response->assertStatus(401)
            ->assertExactJson(['message' => 'Unauthenticated.']);
    }

    public function test_not_found_error_format_is_consistent(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/produk/999999');

        $response->assertStatus(404)
            ->assertExactJson(['message' => 'Data tidak ditemukan.']);
    }

    public function test_generic_server_error_does_not_leak_trace_when_debug_is_off(): void
    {
        Config::set('app.debug', false);

        Route::middleware('api')->get('/api/_test/boom', function () {
            throw new \RuntimeException('sensitive internal detail');
        });

        $response = $this->getJson('/api/_test/boom');

        $response->assertStatus(500)
            ->assertExactJson(['message' => 'Terjadi kesalahan pada server.']);

        $response->assertDontSee('sensitive internal detail');
        $response->assertDontSee('RuntimeException');
    }

    public function test_login_is_rate_limited_after_five_attempts_per_minute(): void
    {
        $payload = ['email' => 'nobody@example.com', 'password' => 'wrong-password'];

        for ($i = 0; $i < 5; $i++) {
            $response = $this->postJson('/api/login', $payload);
            $response->assertStatus(401);
        }

        $this->postJson('/api/login', $payload)->assertStatus(429);
    }

    public function test_register_is_rate_limited_after_five_attempts_per_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/register', [])->assertStatus(422);
        }

        $this->postJson('/api/register', [])->assertStatus(429);
    }

    public function test_pelanggan_cannot_view_another_pelanggans_order_history(): void
    {
        $budi = User::factory()->create();
        $siti = User::factory()->create();
        $product = Product::factory()->create();

        $budiOrder = Order::factory()->create(['user_id' => $budi->id]);
        $budiOrder->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price,
            'subtotal' => $product->price,
        ]);

        Order::factory()->create(['user_id' => $siti->id]);

        $response = $this->actingAs($siti, 'sanctum')->getJson('/api/pesanan/riwayat');

        $response->assertOk();
        $ids = collect($response->json('data'))->pluck('id');

        $this->assertNotContains($budiOrder->id, $ids);
    }

    public function test_profile_endpoints_only_ever_operate_on_the_authenticated_user(): void
    {
        $budi = User::factory()->create(['name' => 'Budi Asli']);
        $siti = User::factory()->create(['name' => 'Siti Asli']);

        $this->actingAs($siti, 'sanctum')
            ->putJson('/api/profil', ['name' => 'Siti Updated'])
            ->assertOk();

        $this->assertSame('Budi Asli', $budi->refresh()->name);
        $this->assertSame('Siti Updated', $siti->refresh()->name);
    }

    public function test_cors_header_present_for_api_requests(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/produk', ['Origin' => 'https://example.com']);

        $response->assertHeader('Access-Control-Allow-Origin');
    }

    public function test_passwords_are_hashed_with_bcrypt(): void
    {
        $user = User::factory()->create();

        $this->assertStringStartsWith('$2y$', $user->password);
    }
}
