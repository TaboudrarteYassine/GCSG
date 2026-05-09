<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLicenceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_id'     => 'required|exists:clients,id',
            'product_id'    => 'required|exists:products,id',
            'licence_key'   => 'required|string|unique:licences,licence_key,' . $this->licence->id,
            'purchase_date' => 'required|date',
            'expiry_date'   => 'required|date|after:purchase_date',
            'seats'         => 'required|integer|min:1',
            'notes'         => 'nullable|string|max:2000',
            'status'        => 'nullable|in:active,expired,expiring_soon,suspended',
        ];
    }
}
