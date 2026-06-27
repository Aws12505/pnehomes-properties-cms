<?php

namespace App\Services;

use App\Models\ContactSubmission;
use Illuminate\Support\Facades\Log;

class ContactService
{
    /**
     * Persist a contact inquiry from the public site.
     *
     * @param  array<string, mixed>  $data  Validated ContactFormData (camelCase keys).
     */
    public function store(array $data): ContactSubmission
    {
        $submission = ContactSubmission::create([
            'type' => $data['type'],
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
        ]);

        // Lightweight notification hook (MAIL_MAILER defaults to "log").
        Log::info('New contact submission', [
            'id' => $submission->id,
            'type' => $submission->type,
            'email' => $submission->email,
        ]);

        return $submission;
    }
}
