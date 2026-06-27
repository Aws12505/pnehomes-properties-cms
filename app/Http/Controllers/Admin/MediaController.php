<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadMediaRequest;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    /** POST /api/admin/media — multipart upload, returns { url, type }. */
    public function store(UploadMediaRequest $request): JsonResponse
    {
        $result = $this->media->store(
            $request->file('file'),
            $request->user()?->id,
        );

        return response()->json($result, 201);
    }
}
