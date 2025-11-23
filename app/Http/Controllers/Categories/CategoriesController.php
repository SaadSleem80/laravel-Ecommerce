<?php

namespace App\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryResource;
use App\Services\Interfaces\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Category\CategoryCreateRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\RecordNotFoundException;

class CategoriesController extends Controller
{
    private $categoriesService;

    public function __construct(CategoryServiceInterface $categoriesService)
    {
        $this->categoriesService = $categoriesService;
    }

    /**
     * Get all categories
     *
     * Used to get all categories
     * @group Categories
     * @unauthenticated
     * @param Request $request
     * @queryParam paginate boolean to enable pagination. Default: 0
     * @queryParam page int The page number. Default: 1
     * @queryParam perPage int The number of items per page. Default: 15
     * @queryParam search string The search term. Default: ''
     * @queryParam active boolean The active status. Default: 1
     * @queryParam orderBy string The sort order. Default: 'id'
     * @queryParam orderType string The sort direction. Default: 'desc'
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $response = $this->categoriesService->list($request);
        
        if($response instanceof LengthAwarePaginator)
            return $this->paginatedResponse('success', CategoryResource::collection($response), Response::HTTP_OK);

        return $this->response('success', CategoryResource::collection($response), Response::HTTP_OK);
    }

    /**
     * Get category by id
     *
     * Used to get category by id
     * @group Categories
     * @unauthenticated
     * @param int $id
     * @return JsonResponse
     * @throws RecordNotFoundException
     */
    public function show(int $id): JsonResponse
    {
        $response = $this->categoriesService->find($id);
        return $this->response('success', new CategoryResource($response), Response::HTTP_OK);
    }

    /**
     * Create new category
     *
     * Used to create new category
     * @group Categories
     * @authenticated
     * @param CategoryCreateRequest $request
     * @return JsonResponse
     */
    public function store(CategoryCreateRequest $request): JsonResponse
    {
        $response = $this->categoriesService->create($request);
        return $this->response('success', new CategoryResource($response), Response::HTTP_CREATED);
    }

    /**
     * Update category by id
     *
     * Used to update category by id
     * @group Categories
     * @authenticated
     * @param int $id
     * @param CategoryUpdateRequest $request
     * @return JsonResponse
     * @throws RecordNotFoundException
     */
    public function update(int $id, CategoryUpdateRequest $request): JsonResponse
    {
        $response = $this->categoriesService->update($id, $request);
        return $this->response('success', new CategoryResource($response), Response::HTTP_ACCEPTED);
    }

    /**
     * Delete category by id
     *
     * Used to delete category by id
     * @group Categories
     * @authenticated
     * @param int $id
     * @return JsonResponse
     * @throws RecordNotFoundException
     */
    public function destroy(int $id): JsonResponse
    {
        $this->categoriesService->delete($id);
        return $this->response('success', null, Response::HTTP_OK);
    }
}
