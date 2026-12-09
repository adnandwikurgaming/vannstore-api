<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    /**
     * GET /api/v1/admin/categories
     * Menampilkan seluruh kategori.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return CategoryResource::collection($categories);
    }

    /**
     * POST /api/v1/admin/categories
     * Menambahkan kategori baru.
     */
    public function store(StoreCategoryRequest $request): CategoryResource
    {
        $category = Category::create($request->validated());

        return (new CategoryResource($category))
            ->additional([
                'message' => 'Kategori berhasil ditambahkan.',
            ]);
    }

    /**
     * PATCH /api/v1/admin/categories/{category}
     * Mengubah kategori.
     */
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): CategoryResource {
        $category->update($request->validated());

        return (new CategoryResource($category))
            ->additional([
                'message' => 'Kategori berhasil diperbarui.',
            ]);
    }
}