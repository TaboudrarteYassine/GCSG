<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_id'   => 'required|exists:clients,id',
            'assigned_to' => 'nullable|exists:users,id',
            'licence_id'  => 'nullable|exists:licences,id',
            'subject'     => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high,critical',
            'status'      => 'required|in:open,in_progress,resolved,closed',
            'category'    => 'required|in:technical,billing,licence,general',
        ];
    }
}
