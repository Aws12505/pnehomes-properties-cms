<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSectionRequest;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentController extends Controller
{
    public function __construct(private readonly ContentService $content) {}

    /** GET /api/admin/content — full content document. */
    public function index(): JsonResponse
    {
        return response()->json($this->content->getDocument());
    }

    /** PUT /api/admin/content/{section} — upsert one section. */
    public function update(UpdateSectionRequest $request, string $section): JsonResponse
    {
        if (! ContentService::isValidSection($section)) {
            return response()->json(['message' => "Unknown section: {$section}"], 404);
        }

        $saved = $this->content->updateSection($section, $request->validated(), $request->user());

        return response()->json([
            'section' => $section,
            'data' => $saved,
            'meta' => $this->content->meta(),
        ]);
    }

    /** GET /api/admin/export — downloadable JSON snapshot. */
    public function export(): StreamedResponse
    {
        $snapshot = $this->content->exportSnapshot();
        $json = json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return response()->streamDownload(
            fn () => print($json),
            'pne-content-export.json',
            ['Content-Type' => 'application/json'],
        );
    }
}
