<?php 

namespace App\Services;

use App\Http\Requests\Category\CategoryCreateRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Services\Interfaces\CategoryServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Database\RecordNotFoundException;

class CategoryService implements CategoryServiceInterface
{
    private $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Get list of categories
     * 
     * @param Request $filters
     * @return Collection|LengthAwarePaginator
     */
    public function list(Request $filters): Collection|LengthAwarePaginator
    {
        return $this->categoryRepository->list($filters->all());
    }

    /**
     * Get category by id 
     * 
     * @param int $id
     * @return ?Category
     * @throws RecordNotFoundException
     */
    public function find(int $id): ?Category
    {
        return $this->categoryRepository->find($id);
    }

    /**
     * Create new category
     * 
     * @param array $data
     * @return Category
     */
    public function create(CategoryCreateRequest $request): Category
    {
        //validate request
        $request = $request->validated();

        $category = $this->categoryRepository->create($request);

        // Create image
        if (isset($request['image'])) 
            $category->addMediaFromRequest('image')->toMediaCollection('image');

        return $category;
    }

    /**
     * Update category
     * 
     * @param int $id
     * @param array $data
     * @return ?Category
     */
    public function update(int $id, CategoryUpdateRequest $request): ?Category
    {
        //validate request
        $request = $request->validated();

        $category = $this->categoryRepository->update($id, $request);

        // Update image
        if (isset($request['image'])) { 
            $category->clearMediaCollection('image');
            $category->addMediaFromRequest('image')->toMediaCollection('image');
        }

        // Delete image
        if (isset($request['delete_image']))
            $category->clearMediaCollection('image');

        return $category;
    }

    /**
     * Delete category
     * 
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        $this->categoryRepository->delete($id);
    }
}