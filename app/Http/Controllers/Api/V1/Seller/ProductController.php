<?php

namespace App\Http\Controllers\Api\V1\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\UpdateStockRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * GET /api/v1/seller/products
     * Menampilkan produk milik penjual yang sedang login.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->where('seller_id', $request->user()->id)
            ->with(['category', 'seller'])
            ->latest()
            ->paginate(15);

        return ProductResource::collection($products);
    }

    /**
     * POST /api/v1/seller/products
     * Menambahkan produk baru.
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $this->authorize('create', Product::class);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')
                ->store('products', 'public');
        }

        unset($data['photo']);

        $data['seller_id'] = $request->user()->id;
        $data['is_active'] = true;

        $product = Product::create($data);

        return (new ProductResource(
            $product->load(['category', 'seller'])
        ))->additional([
            'message' => 'Produk berhasil ditambahkan.',
        ]);
    }

    /**
     * PATCH /api/v1/seller/products/{product}
     * Mengubah informasi produk milik penjual.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): ProductResource {
        $this->authorize('update', $product);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($product->photo_path) {
                Storage::disk('public')->delete($product->photo_path);
            }

            $data['photo_path'] = $request->file('photo')
                ->store('products', 'public');
        }

        unset($data['photo']);

        $product->update($data);

        return (new ProductResource(
            $product->load(['category', 'seller'])
        ))->additional([
            'message' => 'Produk berhasil diperbarui.',
        ]);
    }

    /**
     * PATCH /api/v1/seller/products/{product}/stock
     * Mengubah stok produk milik penjual.
     */
    public function updateStock(
        UpdateStockRequest $request,
        Product $product
    ): ProductResource {
        $this->authorize('updateStock', $product);

        $product->update($request->validated());

        return (new ProductResource(
            $product->load(['category', 'seller'])
        ))->additional([
            'message' => 'Stok produk berhasil diperbarui.',
        ]);
    }
}