<?php

namespace App\Services;

use App\Http\Resources\ReviewResource;
use App\Http\Resources\UnitResource;
use App\Models\ContentAuditLog;
use App\Models\ContentSection;
use App\Models\User;
use Illuminate\Support\Carbon;

class ContentService
{
    /** Sections persisted as a single JSON document row. */
    public const OBJECT_SECTIONS = ['hero', 'about', 'residents', 'owners', 'footer'];

    /** Sections backed by normalized collections. */
    public const COLLECTION_SECTIONS = ['units', 'reviews'];

    public function __construct(
        private readonly UnitService $units,
        private readonly ReviewService $reviews,
    ) {}

    /** All valid section keys. */
    public static function sections(): array
    {
        return array_merge(self::OBJECT_SECTIONS, self::COLLECTION_SECTIONS);
    }

    public static function isValidSection(string $section): bool
    {
        return in_array($section, self::sections(), true);
    }

    /**
     * Assemble the full content document expected by the frontend.
     *
     * @return array<string, mixed>
     */
    public function getDocument(): array
    {
        $rows = ContentSection::whereIn('section', self::OBJECT_SECTIONS)
            ->get()
            ->keyBy('section');

        $document = [];
        foreach (self::OBJECT_SECTIONS as $section) {
            $document[$section] = $rows->get($section)?->payload ?? new \stdClass();
        }

        $document['reviews'] = ReviewResource::collection($this->reviews->all())->resolve();
        $document['units'] = UnitResource::collection($this->units->all())->resolve();
        $document['meta'] = $this->meta();

        return $document;
    }

    /**
     * Upsert a single section. Returns the saved payload (array for object
     * sections, a mapped collection for unit/review sections).
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSection(string $section, array $data, User $user): array
    {
        if ($section === 'units') {
            $units = $this->units->replaceAll($data['items'] ?? []);
            $this->recordAudit($user, 'update_section', $section);

            return UnitResource::collection($units)->resolve();
        }

        if ($section === 'reviews') {
            $reviews = $this->reviews->replaceAll($data['items'] ?? []);
            $this->recordAudit($user, 'update_section', $section);

            return ReviewResource::collection($reviews)->resolve();
        }

        $row = ContentSection::firstOrNew(['section' => $section]);
        $row->payload = $data;
        $row->version = (int) ($row->version ?? 0) + 1;
        $row->updated_by = $user->id;
        $row->save();

        $this->recordAudit($user, 'update_section', $section, $data);

        return $data;
    }

    /**
     * Build the full document as a downloadable snapshot.
     *
     * @return array<string, mixed>
     */
    public function exportSnapshot(): array
    {
        return $this->getDocument();
    }

    /**
     * @return array{version: int, updatedAt: string|null, updatedBy: string}
     */
    public function meta(): array
    {
        $lastAudit = ContentAuditLog::with('user')->latest('created_at')->first();

        $version = max(1, ContentAuditLog::where('action', 'update_section')->count());

        $updatedAt = $lastAudit?->created_at
            ?? ContentSection::max('updated_at')
            ?? null;

        if ($updatedAt instanceof Carbon) {
            $updatedAt = $updatedAt->toIso8601String();
        } elseif (is_string($updatedAt) && $updatedAt !== '') {
            $updatedAt = Carbon::parse($updatedAt)->toIso8601String();
        }

        return [
            'version' => $version,
            'updatedAt' => $updatedAt,
            'updatedBy' => $lastAudit?->user?->name ?? $lastAudit?->user?->email ?? 'system',
        ];
    }

    private function recordAudit(User $user, string $action, ?string $section = null, ?array $snapshot = null): void
    {
        ContentAuditLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'section' => $section,
            'snapshot' => $snapshot,
            'created_at' => now(),
        ]);
    }
}
