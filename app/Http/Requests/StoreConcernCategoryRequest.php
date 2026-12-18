<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreConcernCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            && $this->user()->is_active
            && $this->user()->isSuperAdmin();
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');

        if (is_string($name)) {
            $this->merge([
                'name' => trim($name),
                'slug' => Str::slug($name),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:concern_categories,name',
            ],

            'slug' => [
                'required',
                'string',
                'max:150',
                'unique:concern_categories,slug',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'requires_details' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' =>
                'Please enter the concern category name.',

            'name.unique' =>
                'This concern category already exists.',

            'slug.unique' =>
                'A category with this identifier already exists.',

            'slug.required' =>
                'Please enter a valid category name.',

            'sort_order.min' =>
                'Display order cannot be negative.',

            'sort_order.max' =>
                'Display order must not exceed 9999.',

            'description.max' =>
                'The description must not exceed 255 characters.',
        ];
    }
}
