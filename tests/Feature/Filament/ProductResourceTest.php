<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_access_product_list(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/products')
            ->assertOk();
    }

    public function test_pelanggan_cannot_access_product_list(): void
    {
        $pelanggan = User::factory()->create();

        $this->actingAs($pelanggan)
            ->get('/admin/products')
            ->assertForbidden();
    }

    public function test_table_shows_products_including_low_stock(): void
    {
        $lowStock = Product::factory()->create(['name' => 'Roti Low Stock', 'stock' => 2]);
        $healthy = Product::factory()->create(['name' => 'Roti Sehat', 'stock' => 50]);

        Livewire::actingAs($this->admin())
            ->test(ListProducts::class)
            ->assertCanSeeTableRecords([$lowStock, $healthy]);
    }

    public function test_low_stock_filter_only_returns_products_under_five(): void
    {
        $lowStock = Product::factory()->create(['stock' => 2]);
        $healthy = Product::factory()->create(['stock' => 50]);

        Livewire::actingAs($this->admin())
            ->test(ListProducts::class)
            ->filterTable('low_stock')
            ->assertCanSeeTableRecords([$lowStock])
            ->assertCanNotSeeTableRecords([$healthy]);
    }

    public function test_admin_can_create_product(): void
    {
        Livewire::actingAs($this->admin())
            ->test(CreateProduct::class)
            ->fillForm([
                'name' => 'Roti Baru',
                'description' => 'Deskripsi roti baru',
                'price' => 20000,
                'stock' => 10,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', ['name' => 'Roti Baru']);
    }

    public function test_deleting_product_soft_deletes_instead_of_removing_row(): void
    {
        $product = Product::factory()->create();

        Livewire::actingAs($this->admin())
            ->test(ListProducts::class)
            ->callTableAction('delete', $product);

        $this->assertSoftDeleted($product);
    }

    public function test_product_with_order_history_cannot_be_force_deleted(): void
    {
        $product = Product::factory()->create();
        $order = Order::factory()->create();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price,
            'subtotal' => $product->price,
        ]);

        $product->delete();

        Livewire::actingAs($this->admin())
            ->test(ListProducts::class)
            ->assertTableActionHidden('forceDelete', $product);
    }

    public function test_product_without_order_history_can_be_force_deleted(): void
    {
        $product = Product::factory()->create();
        $product->delete();

        Livewire::actingAs($this->admin())
            ->test(ListProducts::class)
            ->callTableAction('forceDelete', $product);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
