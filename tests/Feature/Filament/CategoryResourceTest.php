<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryResourceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_access_category_list(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/categories')
            ->assertOk();
    }

    public function test_pelanggan_cannot_access_category_list(): void
    {
        $pelanggan = User::factory()->create();

        $this->actingAs($pelanggan)
            ->get('/admin/categories')
            ->assertForbidden();
    }

    public function test_table_shows_categories(): void
    {
        $category = Category::factory()->create(['name' => 'Roti']);

        Livewire::actingAs($this->admin())
            ->test(ListCategories::class)
            ->assertCanSeeTableRecords([$category]);
    }

    public function test_admin_can_create_category(): void
    {
        Livewire::actingAs($this->admin())
            ->test(CreateCategory::class)
            ->fillForm(['name' => 'Minuman'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Minuman']);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::factory()->create(['name' => 'Roti']);

        Livewire::actingAs($this->admin())
            ->test(CreateCategory::class)
            ->fillForm(['name' => 'Roti'])
            ->call('create')
            ->assertHasFormErrors(['name']);
    }

    public function test_deleting_category_does_not_delete_its_products(): void
    {
        $category = Category::factory()->create(['name' => 'Roti']);
        $product = Product::factory()->create(['category_id' => $category->id]);

        Livewire::actingAs($this->admin())
            ->test(ListCategories::class)
            ->callTableAction('delete', $category);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'category_id' => null]);
    }
}
