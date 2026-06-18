<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    /**
     * Get paginated categories with optional search.
     */
    public function getPaginated(int $perPage = 15, string $search = ''): LengthAwarePaginator
    {
        return $this->categoryRepository->paginate($perPage, $search);
    }

    /**
     * Get all active categories.
     */
    public function getActive(): Collection
    {
        return $this->categoryRepository->getActive();
    }

    /**
     * Find a category by ID.
     */
    public function findById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    /**
     * Find a category by slug.
     */
    public function findBySlug(string $slug): ?Category
    {
        return $this->categoryRepository->findBySlug($slug);
    }

    /**
     * Create a new category with auto-generated slug.
     */
    public function create(array $data): Category
    {
        $data['slug'] = Category::generateSlug($data['name']);

        return $this->categoryRepository->create($data);
    }

    /**
     * Update an existing category with auto-generated slug.
     */
    public function update(int $id, array $data): Category
    {
        $data['slug'] = Category::generateSlug($data['name'], $id);

        return $this->categoryRepository->update($id, $data);
    }

    /**
     * Delete a category.
     */
    public function delete(int $id): bool
    {
        return $this->categoryRepository->delete($id);
    }

    /**
     * Toggle category active status.
     */
    public function toggleStatus(int $id): Category
    {
        return $this->categoryRepository->toggleStatus($id);
    }
}