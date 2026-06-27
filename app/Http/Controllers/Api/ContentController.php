<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;

class ContentController extends Controller
{
    public function __construct(private readonly ContentService $content) {}

    /** GET /api/content — public, full content document for the homepage. */
    public function show(): JsonResponse
    {
        return response()->json($this->content->getDocument());
    }
}
