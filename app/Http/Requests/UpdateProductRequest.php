<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'type'        => 'required|in:software,hardware,licence,other',
            'description' => 'nullable|string|max:2000',
            'price'       => 'required|numeric|min:0',
            'is_active'   => 'boolean',
        ];
    }
}
