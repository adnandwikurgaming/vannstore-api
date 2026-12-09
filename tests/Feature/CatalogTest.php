<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_hanya_menampilkan_produk_aktif(): void
    {
        $pembeli = User::factory()->pembeli()->create();
        Product::factory()->count(2)->create();
        Product::factory()->inactive()->create();

        $this->actingAs($pembeli)->getJson('/api/v1/products')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'price', 'stock', 'is_available', 'category', 'seller']], 'meta']);
    }

    public function test_katalog_bisa_dicari_dan_difilter_kategori(): void
    {
        $pembeli = User::factory()->pembeli()->create();
        $rajutan = Category::factory()->create();
        $kayu = Category::factory()->create();
        Product::factory()->create(['name' => 'Tas Rajut', 'category_id' => $rajutan->id]);
        Product::factory()->create(['name' => 'Talenan Kayu', 'category_id' => $kayu->id]);

        $this->actingAs($pembeli)->getJson('/api/v1/products?q=rajut')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Tas Rajut');

        $this->actingAs($pembeli)->getJson('/api/v1/products?category_id='.$kayu->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Talenan Kayu');
    }

    public function test_detail_produk_mencatat_kunjungan_pembeli(): void
    {
        $pembeli = User::factory()->pembeli()->create();
        $produk = Product::factory()->create();

        $this->actingAs($pembeli)->getJson('/api/v1/products/'.$produk->id)
            ->assertOk()
            ->assertJsonPath('data.id', $produk->id);

        $this->assertDatabaseHas('product_views', ['user_id' => $pembeli->id, 'product_id' => $produk->id]);
    }

    public function test_detail_produk_oleh_penjual_tidak_dicatat_sebagai_kunjungan(): void
    {
        $penjual = User::factory()->penjual()->create();
        $produk = Product::factory()->create();

        $this->actingAs($penjual)->getJson('/api/v1/products/'.$produk->id)->assertOk();

        $this->assertDatabaseCount('product_views', 0);
    }

    public function test_detail_produk_nonaktif_404(): void
    {
        $pembeli = User::factory()->pembeli()->create();
        $produk = Product::factory()->inactive()->create();

        $this->actingAs($pembeli)->getJson('/api/v1/products/'.$produk->id)->assertNotFound();
    }

    public function test_daftar_kategori(): void
    {
        $pembeli = User::factory()->pembeli()->create();
        Category::factory()->count(3)->create();

        $this->actingAs($pembeli)->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'slug']]]);
    }

    public function test_katalog_butuh_login(): void
    {
        $this->getJson('/api/v1/products')->assertUnauthorized();
    }
}
