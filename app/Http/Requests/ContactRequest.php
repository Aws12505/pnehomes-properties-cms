<?php

namespace App\Http\Requests;

use App\Enums\ContactType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Mirrors the frontend ContactFormData validation (Modal.tsx).
 */
class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // Rules mirror the frontend validator in Modal.tsx exactly. The frontend
        // enforces no maximum on name/message; the caps here are non-binding,
        // DB-safe ceilings (first_name/last_name = varchar(255), message = TEXT).
        return [
            'type' => ['required', Rule::in(ContactType::values())],
            'firstName' => ['required', 'string', 'min:2', 'max:255'],
            'lastName' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^\+?[\d\s\-().]{7,15}$/'],
            'message' => ['required', 'string', 'min:10', 'max:65535'],
        ];
    }
}
