<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    public function list(array $filters = []): Collection|LengthAwarePaginator;
    public function find(int $id): ?Category;
    public function create(array $request): Category;
    public function update(int $id, array $request): ?Category;
    public function delete(int $id): void;
}