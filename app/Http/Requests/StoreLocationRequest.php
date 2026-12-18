<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class StoreLocationRequest extends FormRequest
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
                'max:255',
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                'unique:locations,slug',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'allow_computer_usage' => [
                'required',
                'boolean',
            ],

            'allow_uconnect' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                if (
                    $this->boolean('is_active')
                    && !$this->boolean('allow_computer_usage')
                    && !$this->boolean('allow_uconnect')
                ) {
                    $validator->errors()->add(
                        'services',
                        'An active location must have at least one enabled service.'
                    );
                }

            },
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' =>
                'Please enter the location name.',

            'slug.required' =>
                'Please enter a location name that can generate a valid kiosk URL.',

            'slug.unique' =>
                'A location with this kiosk URL already exists.',

            'description.max' =>
                'The description must not exceed 255 characters.',
        ];
    }
}
