<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(
        protected Category $model
    ) {}

    /**
     * Get all categories with pagination and optional search.
     */
    public function paginate(int $perPage = 15, string $search = ''): LengthAwarePaginator
    {
        $query = $this->model->query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('sort_order')
                     ->orderBy('name')
                     ->paginate($perPage);
    }

    /**
     * Get all active categories ordered by sort_order.
     */
    public function getActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    /**
     * Find a category by its ID.
     */
    public function findById(int $id): ?Category
    {
        return $this->model->find($id);
    }

    /**
     * Find a category by its slug.
     */
    public function findBySlug(string $slug): ?Category
    {
        return $this->model->where('slug', $slug)->first();
    }

    /**
     * Create a new category.
     */
    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing category.
     */
    public function update(int $id, array $data): Category
    {
        $category = $this->findById($id);
        $category->update($data);
        return $category->fresh();
    }

    /**
     * Delete a category by its ID.
     */
    public function delete(int $id): bool
    {
        $category = $this->findById($id);
        return $category->delete();
    }

    /**
     * Toggle the is_active status of a category.
     */
    public function toggleStatus(int $id): Category
    {
        $category = $this->findById($id);
        $category->update(['is_active' => !$category->is_active]);
        return $category->fresh();
    }
}