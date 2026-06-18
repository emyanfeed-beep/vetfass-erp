<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    /**
     * Get paginated products with optional search.
     */
    public function getPaginated(int $perPage = 15, string $search = '', ?int $categoryId = null): LengthAwarePaginator
    {
        $query = Product::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->orderBy('sort_order')
                     ->orderBy('name')
                     ->paginate($perPage);
    }

    /**
     * Get all active products ordered by sort_order.
     */
    public function getActive(): Collection
    {
        return Product::active()->ordered()->get();
    }

    /**
     * Find a product by ID.
     */
    public function findById(int $id): ?Product
    {
        return Product::with('category')->find($id);
    }

    /**
     * Find a product by slug.
     */
    public function findBySlug(string $slug): ?Product
    {
        return Product::with('category')->where('slug', $slug)->first();
    }

    /**
     * Create a new product with auto-generated slug.
     */
    public function create(array $data): Product
    {
        $data['slug'] = Product::generateSlug($data['name']);

        return Product::create($data);
    }

    /**
     * Update an existing product with auto-generated slug.
     */
    public function update(int $id, array $data): Product
    {
        $data['slug'] = Product::generateSlug($data['name'], $id);

        $product = Product::findOrFail($id);
        $product->update($data);

        return $product->fresh('category');
    }

    /**
     * Delete a product.
     */
    public function delete(int $id): bool
    {
        $product = Product::findOrFail($id);
        return $product->delete();
    }

    /**
     * Toggle product active status.
     */
    public function toggleStatus(int $id): Product
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
        return $product->fresh('category');
    }
}