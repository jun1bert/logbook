<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConcernCategoryRequest extends FormRequest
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
            ]);
        }
    }

    public function rules(): array
    {
        $concern = $this->route('concern');

        return [
            'name' => [
                'required',
                'string',
                'max:150',

                Rule::unique(
                    'concern_categories',
                    'name'
                )->ignore($concern->id),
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

            'sort_order.min' =>
                'Display order cannot be negative.',

            'sort_order.max' =>
                'Display order must not exceed 9999.',

            'description.max' =>
                'The description must not exceed 255 characters.',
        ];
    }
}
