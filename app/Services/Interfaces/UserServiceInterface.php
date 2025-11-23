<?php 

namespace App\Services\Interfaces;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserServiceInterface
{
    public function list(Request $filters): Collection|LengthAwarePaginator;
    public function find(int $id): ?User;
    public function create(array $request): User;
    public function update(int $id, array $request): ?User;
    public function delete(int $id): void;
}