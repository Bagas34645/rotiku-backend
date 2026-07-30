<?php

namespace Tests\Feature\Filament;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Widgets\OrderStatsWidget;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrderResourceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function orderWithItem(array $orderAttributes = []): Order
    {
        $order = Order::factory()->create($orderAttributes);
        $product = Product::factory()->create();

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => $product->price,
            'subtotal' => $product->price * 2,
        ]);

        return $order->refresh();
    }

    public function test_admin_can_access_order_list(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/orders')
            ->assertOk();
    }

    public function test_pelanggan_cannot_access_order_list(): void
    {
        $pelanggan = User::factory()->create();

        $this->actingAs($pelanggan)
            ->get('/admin/orders')
            ->assertForbidden();
    }

    public function test_table_shows_orders(): void
    {
        $order = $this->orderWithItem();

        Livewire::actingAs($this->admin())
            ->test(ListOrders::class)
            ->assertCanSeeTableRecords([$order]);
    }

    public function test_status_filter_only_returns_matching_orders(): void
    {
        $diproses = $this->orderWithItem(['status' => OrderStatus::Diproses]);
        $selesai = $this->orderWithItem(['status' => OrderStatus::Selesai]);

        Livewire::actingAs($this->admin())
            ->test(ListOrders::class)
            ->filterTable('status', OrderStatus::Diproses->value)
            ->assertCanSeeTableRecords([$diproses])
            ->assertCanNotSeeTableRecords([$selesai]);
    }

    public function test_search_by_customer_name(): void
    {
        $budi = User::factory()->create(['name' => 'Budi Santoso']);
        $siti = User::factory()->create(['name' => 'Siti Aminah']);

        $orderBudi = $this->orderWithItem(['user_id' => $budi->id]);
        $orderSiti = $this->orderWithItem(['user_id' => $siti->id]);

        Livewire::actingAs($this->admin())
            ->test(ListOrders::class)
            ->searchTable('Budi')
            ->assertCanSeeTableRecords([$orderBudi])
            ->assertCanNotSeeTableRecords([$orderSiti]);
    }

    public function test_no_delete_action_available_on_table_or_bulk(): void
    {
        $order = $this->orderWithItem();

        Livewire::actingAs($this->admin())
            ->test(ListOrders::class)
            ->assertTableActionDoesNotExist('delete')
            ->assertTableBulkActionDoesNotExist('delete');
    }

    public function test_valid_status_transition_succeeds(): void
    {
        $order = $this->orderWithItem(['status' => OrderStatus::Diproses]);

        Livewire::actingAs($this->admin())
            ->test(ListOrders::class)
            ->callTableAction('updateStatus', $order, data: [
                'status' => OrderStatus::Dikirim->value,
            ]);

        $this->assertEquals(OrderStatus::Dikirim, $order->refresh()->status);
    }

    public function test_terminal_status_hides_update_action(): void
    {
        $order = $this->orderWithItem(['status' => OrderStatus::Selesai]);

        Livewire::actingAs($this->admin())
            ->test(ListOrders::class)
            ->assertTableActionHidden('updateStatus', $order);
    }

    public function test_view_page_shows_customer_and_location_details(): void
    {
        $order = $this->orderWithItem([
            'latitude' => -6.914744,
            'longitude' => 107.609810,
        ]);

        Livewire::actingAs($this->admin())
            ->test(ViewOrder::class, ['record' => $order->id])
            ->assertOk()
            ->assertSee($order->user->name)
            ->assertSee($order->user->email)
            ->assertSee('Buka di Google Maps');
    }

    public function test_dashboard_widget_shows_correct_stats(): void
    {
        $this->orderWithItem(['status' => OrderStatus::Diproses, 'total_price' => 50000]);
        $this->orderWithItem(['status' => OrderStatus::Selesai, 'total_price' => 100000]);
        $this->orderWithItem(['status' => OrderStatus::Dibatalkan, 'total_price' => 999999]);

        Livewire::actingAs($this->admin())
            ->test(OrderStatsWidget::class)
            ->assertSee('Rp150.000')
            ->assertSee('1');
    }
}
