<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    /**
     * PATCH /api/v1/admin/products/{product}/deactivate
     * Menonaktifkan produk.
     */
    public function deactivate(Product $product): ProductResource
    {
        $this->authorize('deactivate', Product::class);

        $product->update([
            'is_active' => false,
        ]);

        return (new ProductResource(
            $product->load(['category', 'seller'])
        ))->additional([
            'message' => 'Produk berhasil dinonaktifkan.',
        ]);
    }
}