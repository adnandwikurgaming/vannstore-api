<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductView;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * Menampilkan katalog produk aktif.
     * Mendukung pencarian, filter kategori, dan pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->active()
            ->with(['category', 'seller'])
            ->search($request->query('q'))
            ->when(
                $request->filled('category_id'),
                fn ($query) => $query->where(
                    'category_id',
                    $request->query('category_id')
                )
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    /**
     * Menampilkan detail produk dan mencatat riwayat kunjungan.
     */
    public function show(Product $product): ProductResource
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'seller']);

        // Hanya kunjungan pembeli yang dipakai untuk rekomendasi.
        $user = request()->user();
        if ($user->hasRole('pembeli')) {
            ProductView::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
        }

        return new ProductResource($product);
    }
}