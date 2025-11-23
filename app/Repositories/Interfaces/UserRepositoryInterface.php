<?php 

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;

interface UserRepositoryInterface
{
    public function list(array $filters = []): Collection|LengthAwarePaginator;
    public function find(int $id): ?User;
    public function create(array $request): User;
    public function update(int $id, array $request): ?User;
    public function delete(int $id): void;
}