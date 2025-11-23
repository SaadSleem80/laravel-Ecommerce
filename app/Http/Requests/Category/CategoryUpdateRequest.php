<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'          => ['sometimes', 'nullable', 'array', 'min:1'],
            'name.*'        => ['required', 'string', 'min:1', 'max:255'],
            'slug'          => ['sometimes', 'nullable', 'string', 'min:1', 'max:255', Rule::unique('categories', 'slug')->ignore($this->route('id'))],
            'parent_id'     => ['nullable', 'integer', Rule::exists('categories', 'id')->where('active', true)],
            'description'   => ['sometimes', 'nullable', 'array', 'min:1'],
            'description.*' => ['required', 'string'],
            'image'         => ['sometimes', 'nullable', 'image', 'max:2048'],
            'active'        => ['sometimes', 'nullable', 'boolean'],
            'sort'          => ['sometimes', 'nullable', 'integer'],
            'delete_image'  => ['sometimes', 'nullable', 'boolean'],
        ];
    }
}
