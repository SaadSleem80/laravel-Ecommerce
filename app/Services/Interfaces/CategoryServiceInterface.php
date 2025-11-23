<?php 

namespace App\Services\Interfaces;

use App\Http\Requests\Category\CategoryCreateRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CategoryServiceInterface
{
    public function list(Request $filters): Collection|LengthAwarePaginator;
    public function find(int $id): ?Category;
    public function create(CategoryCreateRequest $request): Category;
    public function update(int $id, CategoryUpdateRequest $request): ?Category;
    public function delete(int $id): void;
}