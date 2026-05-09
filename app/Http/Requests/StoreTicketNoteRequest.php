<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketNoteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'note'        => 'required|string|max:5000',
            'type'        => 'nullable|in:comment,status_change,assignment,resolution',
            'is_internal' => 'boolean',
        ];
    }
}
