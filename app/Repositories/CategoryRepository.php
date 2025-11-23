<?php 

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Database\RecordNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryRepository implements CategoryRepositoryInterface
{
    private $categoryModel;

    public function __construct(Category $categoryModel)
    {
        $this->categoryModel = $categoryModel;
    }
    
    /**
     * Get list of categories
     * 
     * @param array $filters
     * @return Collection|LengthAwarePaginator
     */
    public function list(array $filters = []): Collection|LengthAwarePaginator
    {
        // Cache key based on filters
        $cacheKey = 'categories:' . md5(json_encode($filters));
            
        $categories = Cache::tags('categories')->remember($cacheKey, 60, function () use ($filters) {
            $query = $this->categoryModel
                ->query()
                ->active($filters['active'] ?? config('default.active'))
                ->orderBy($filters['orderBy'] ?? config('default.orderBy'), $filters['orderType'] ?? config('default.orderType'));

            if (isset($filters['paginate'])) 
                return $query->paginate($filters['perPage'] ?? config('default.perPage'));

            return $query->get();
        });

        return $categories;
    }

    /**
     * Get category by id 
     * 
     * @param int $id
     * @return Category
     * @throws RecordNotFoundException
     */
    public function find(int $id): ?Category
    {
        $cacheKey = 'category:' . $id;

        $category = Cache::tags('categories')->remember($cacheKey, 60, function () use ($id) {
            $category = $this->categoryModel
                ->with(['parent', 'children'])
                ->find($id);

            if (!$category) throw new RecordNotFoundException('Category not found');

            return $category;
        });

        return $category;
    }

    /**
     * Create new category
     * 
     * @param array $data
     * @return Category
     */
    public function create(array $data): Category
    {
        $category = $this->categoryModel->create($data);

        // Clear cache
        Cache::tags('categories')->flush();

        return $category;
    }

    /**
     * Update category
     * 
     * @param int $id
     * @param array $data   
     * @return Category
     * @throws RecordNotFoundException
     */
    public function update(int $id, array $data): ?Category
    {
        $category = $this->categoryModel->find($id);

        if (!$category) throw new RecordNotFoundException('Category not found');
        
        $category->update($data);

        // Clear cache
        Cache::tags('categories')->flush();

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
        $category = $this->categoryModel->find($id);

        if (!$category) throw new RecordNotFoundException('Category not found');

        $category->delete();

        // Delete image
        $category->clearMediaCollection('image');

        // Clear cache
        Cache::tags('categories')->flush();
    }
}