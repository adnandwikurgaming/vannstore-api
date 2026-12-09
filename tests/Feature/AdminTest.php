<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menambah_kategori_tanpa_slug(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->postJson('/api/v1/admin/categories', ['name' => 'Gerabah Hias'])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'gerabah-hias');
    }

    public function test_kategori_duplikat_422(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Gerabah', 'slug' => 'gerabah']);

        $this->actingAs($admin)->postJson('/api/v1/admin/categories', ['name' => 'Gerabah'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_admin_mengubah_nama_kategori_slug_ikut_berubah(): void
    {
        $admin = User::factory()->admin()->create();
        $kategori = Category::factory()->create(['name' => 'Lama', 'slug' => 'lama']);

        $this->actingAs($admin)->patchJson('/api/v1/admin/categories/'.$kategori->id, ['name' => 'Kerajinan Bambu'])
            ->assertOk()
            ->assertJsonPath('data.slug', 'kerajinan-bambu');
    }

    public function test_bukan_admin_ditolak_dengan_pesan_indonesia(): void
    {
        $pembeli = User::factory()->pembeli()->create();

        $this->actingAs($pembeli)->getJson('/api/v1/admin/categories')
            ->assertForbidden()
            ->assertJsonPath('message', 'Anda tidak memiliki akses');
    }

    public function test_admin_menonaktifkan_produk_dan_hilang_dari_katalog(): void
    {
        $admin = User::factory()->admin()->create();
        $pembeli = User::factory()->pembeli()->create();
        $produk = Product::factory()->create();

        $this->actingAs($admin)->patchJson('/api/v1/admin/products/'.$produk->id.'/deactivate')
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->actingAs($pembeli)->getJson('/api/v1/products/'.$produk->id)->assertNotFound();
        $this->actingAs($pembeli)->getJson('/api/v1/products')->assertJsonCount(0, 'data');
    }

    public function test_penjual_tidak_bisa_menonaktifkan_produk(): void
    {
        $penjual = User::factory()->penjual()->create();
        $produk = Product::factory()->create(['seller_id' => $penjual->id]);

        $this->actingAs($penjual)->patchJson('/api/v1/admin/products/'.$produk->id.'/deactivate')
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $produk->id, 'is_active' => true]);
    }
}
