<?php 

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\RecordNotFoundException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class UserRepository implements UserRepositoryInterface
{
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Get list of users
     * 
     * @param array $filters
     * @return Collection|LengthAwarePaginator
     */
    public function list(array $filters = []): Collection|LengthAwarePaginator
    {
        $cacheKey = 'users:' . md5(json_encode($filters));

        return Cache::tags('users')->remember($cacheKey, 60, function () use ($filters) {
            $query = $this->user->query();

            if (isset($filters['paginate'])) 
                return $query->paginate($filters['perPage'] ?? config('default.perPage'));

            return $query->get();   
        });
    }

    /**
     * Get user by id
     * 
     * @param int $id
     * @return User
     * @throws RecordNotFoundException
     */
    public function find(int $id): ?User
    {
        $cacheKey = 'user:' . $id;

        return Cache::tags('users')->remember($cacheKey, 60, function () use ($id) {
            $user = $this->user->find($id);

            if (!$user) throw new RecordNotFoundException('User not found');

            return $user;
        });
    }

    /**
     * Create new user
     * 
     * @param array $data
     * @return User
     */
    public function create(array $data): User
    {
        $user = $this->user->create($data);

        // Clear cache
        Cache::tags('users')->flush();

        return $user;
    }

    /**
     * Update user
     * 
     * @param int $id
     * @param array $data
     * @return User
     * @throws RecordNotFoundException
     */
    public function update(int $id, array $data): ?User
    {
        $user = $this->user->find($id);

        if (!$user) throw new RecordNotFoundException('User not found');

        $user->update($data);

        // Clear cache
        Cache::tags('users')->flush();

        return $user;
    }

    /**
     * Delete user
     * 
     * @param int $id
     * @return void
     * @throws RecordNotFoundException
     */
    public function delete(int $id): void  
    {
        $user = $this->user->find($id);

        if (!$user) throw new RecordNotFoundException('User not found');

        $user->delete();

        // Clear cache
        Cache::tags('users')->flush();

        $user->clearMediaCollection('image');
    }
}