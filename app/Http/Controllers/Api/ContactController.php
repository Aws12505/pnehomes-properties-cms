<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(private readonly ContactService $contacts) {}

    /** POST /api/contact — public inquiry submission. */
    public function store(ContactRequest $request): JsonResponse
    {
        $submission = $this->contacts->store($request->validated());

        return response()->json([
            'ok' => true,
            'id' => $submission->id,
        ], 201);
    }
}
