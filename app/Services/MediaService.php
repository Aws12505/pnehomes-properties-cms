<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    /**
     * Store an uploaded media file on the public disk and register it.
     *
     * @return array{url: string, type: string}
     */
    public function store(UploadedFile $file, ?int $userId = null): array
    {
        $type = str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'image';

        $path = $file->store('uploads', 'public');
        $url = $this->resolveUrl($path);

        Media::create([
            'disk' => 'public',
            'path' => $path,
            'url' => $url,
            'type' => $type,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => $userId,
        ]);

        return ['url' => $url, 'type' => $type];
    }

    /**
     * Resolve a stored media reference to a fully-qualified URL.
     * External http(s) URLs pass through unchanged; storage paths are
     * expanded against the public disk (which uses APP_URL).
     */
    public function resolveUrl(string $value): string
    {
        $value = trim($value);

        if ($value === '' || preg_match('#^https?://#i', $value)) {
            return $value;
        }

        return Storage::disk('public')->url(ltrim($value, '/'));
    }
}
