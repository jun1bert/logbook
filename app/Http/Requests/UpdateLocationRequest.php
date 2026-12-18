<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            && $this->user()->is_active
            && $this->user()->isSuperAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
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

            'description.max' =>
                'The description must not exceed 255 characters.',
        ];
    }
}
