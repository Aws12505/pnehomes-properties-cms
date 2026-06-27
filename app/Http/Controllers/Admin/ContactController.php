<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactSubmissionResource;
use App\Models\ContactSubmission;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContactController extends Controller
{
    /** GET /api/admin/contacts — persisted inquiry submissions, newest first. */
    public function index(): AnonymousResourceCollection
    {
        return ContactSubmissionResource::collection(
            ContactSubmission::latest()->get()
        );
    }
}
