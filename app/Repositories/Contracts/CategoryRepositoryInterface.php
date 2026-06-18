<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    /**
     * Get all categories with pagination.
     */
    public function paginate(int $perPage = 15, string $search = ''): LengthAwarePaginator;

    /**
     * Get all active categories ordered by sort_order.
     */
    public function getActive(): \Illuminate\Database\Eloquent\Collection;

    /**
     * Find a category by its ID.
     */
    public function findById(int $id): ?Category;

    /**
     * Find a category by its slug.
     */
    public function findBySlug(string $slug): ?Category;

    /**
     * Create a new category.
     */
    public function create(array $data): Category;

    /**
     * Update an existing category.
     */
    public function update(int $id, array $data): Category;

    /**
     * Delete a category by its ID.
     */
    public function delete(int $id): bool;

    /**
     * Toggle the is_active status of a category.
     */
    public function toggleStatus(int $id): Category;
}