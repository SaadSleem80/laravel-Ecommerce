<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'slug'          => $this->slug,
            'image'         => $this->getFirstMediaUrl('image'),
            'description'   => $this->description,
            'parent'        => new CategoryResource($this->whenLoaded('parent')),
            'children'      => CategoryResource::collection($this->whenLoaded('children')),
            'active'        => $this->active,
            'sort'          => $this->sort,
            'created_at'    => $this->created_at->toDateTimeString(),
            'updated_at'    => $this->updated_at->toDateTimeString(),
        ];
    }
}
