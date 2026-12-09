<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_hanya_melihat_produk_sendiri(): void
    {
        $penjual = User::factory()->penjual()->create();
        Product::factory()->count(2)->create(['seller_id' => $penjual->id]);
        Product::factory()->create();

        $this->actingAs($penjual)->getJson('/api/v1/seller/products')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.seller.id', $penjual->id);
    }

    public function test_penjual_menambah_produk(): void
    {
        $penjual = User::factory()->penjual()->create();
        $kategori = Category::factory()->create();

        $this->actingAs($penjual)->postJson('/api/v1/seller/products', [
            'category_id' => $kategori->id,
            'name' => 'Tas Anyaman',
            'description' => 'Tas anyaman pandan.',
            'price' => 85000,
            'stock' => 4,
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Tas Anyaman')
            ->assertJsonPath('data.is_active', true);

        $this->assertDatabaseHas('products', ['name' => 'Tas Anyaman', 'seller_id' => $penjual->id]);
    }

    public function test_tambah_produk_kosong_422(): void
    {
        $penjual = User::factory()->penjual()->create();

        $this->actingAs($penjual)->postJson('/api/v1/seller/products', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id', 'name', 'description', 'price', 'stock']);
    }

    public function test_pembeli_tidak_bisa_akses_produk_penjual(): void
    {
        $pembeli = User::factory()->pembeli()->create();

        $this->actingAs($pembeli)->getJson('/api/v1/seller/products')->assertForbidden();
    }

    public function test_penjual_mengubah_produk_dan_stok_sendiri(): void
    {
        $penjual = User::factory()->penjual()->create();
        $produk = Product::factory()->create(['seller_id' => $penjual->id, 'price' => 10000, 'stock' => 1]);

        $this->actingAs($penjual)->patchJson('/api/v1/seller/products/'.$produk->id, ['price' => 12000])
            ->assertOk()
            ->assertJsonPath('data.price', 12000);

        $this->actingAs($penjual)->patchJson('/api/v1/seller/products/'.$produk->id.'/stock', ['stock' => 7])
            ->assertOk()
            ->assertJsonPath('data.stock', 7);
    }

    public function test_penjual_tidak_bisa_mengubah_produk_penjual_lain(): void
    {
        $penjual = User::factory()->penjual()->create();
        $produkLain = Product::factory()->create(['price' => 10000]);

        $this->actingAs($penjual)->patchJson('/api/v1/seller/products/'.$produkLain->id, ['price' => 1])
            ->assertForbidden();
        $this->actingAs($penjual)->patchJson('/api/v1/seller/products/'.$produkLain->id.'/stock', ['stock' => 0])
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $produkLain->id, 'price' => 10000]);
    }

    public function test_stok_negatif_422(): void
    {
        $penjual = User::factory()->penjual()->create();
        $produk = Product::factory()->create(['seller_id' => $penjual->id]);

        $this->actingAs($penjual)->patchJson('/api/v1/seller/products/'.$produk->id.'/stock', ['stock' => -1])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['stock']);
    }
}
