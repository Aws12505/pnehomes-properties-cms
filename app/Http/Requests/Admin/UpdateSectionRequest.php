<?php

namespace App\Http\Requests\Admin;

use App\Enums\UnitStatus;
use App\Services\ContentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates PUT /api/admin/content/{section}. Rules are selected by the
 * {section} route param and mirror each frontend admin section's
 * VALIDATORS/maxChars (real-estate/src/app/realestateadmins/sections/*).
 */
class UpdateSectionRequest extends FormRequest
{
    private const URL_RULE = ['required', 'string', 'url', 'max:2048'];

    private const MEDIA_TYPE_RULE = ['required', 'string', 'in:image,video'];

    public function authorize(): bool
    {
        return true;
    }

    public function section(): string
    {
        return (string) $this->route('section');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return match ($this->section()) {
            'hero' => $this->heroRules(),
            'about' => $this->aboutRules(),
            'residents', 'owners' => $this->chapterSectionRules(),
            'footer' => $this->footerRules(),
            'reviews' => $this->reviewsRules(),
            'units' => $this->unitsRules(),
            default => [],
        };
    }

    /** @return array<string, mixed> */
    private function mediaRules(string $key, bool $required = true): array
    {
        return [
            $key => [$required ? 'required' : 'nullable', 'array'],
            "$key.url" => self::URL_RULE,
            "$key.type" => self::MEDIA_TYPE_RULE,
        ];
    }

    /** @return array<string, mixed> */
    private function heroRules(): array
    {
        return [
            'badge' => ['required', 'string', 'max:80'],
            'heading1' => ['required', 'string', 'max:60'],
            'heading2' => ['required', 'string', 'max:60'],
            'tagline' => ['required', 'string', 'max:150'],
            ...$this->mediaRules('backgroundMedia'),
        ];
    }

    /** @return array<string, mixed> */
    private function aboutRules(): array
    {
        return [
            'badge' => ['required', 'string', 'max:50'],
            'heading' => ['required', 'string', 'max:100'],
            'paragraph1' => ['required', 'string', 'max:600'],
            'paragraph2' => ['required', 'string', 'max:600'],
            ...$this->mediaRules('image'),
            'stats' => ['required', 'array', 'size:3'],
            'stats.*.value' => ['required', 'string', 'max:10'],
            'stats.*.label' => ['required', 'string', 'max:30'],
        ];
    }

    /** Residents & Owners share the chapter + section shape. @return array<string, mixed> */
    private function chapterSectionRules(): array
    {
        return [
            'chapter' => ['required', 'array'],
            'chapter.badge' => ['required', 'string', 'max:50'],
            'chapter.headingLine1' => ['required', 'string', 'max:40'],
            'chapter.headingLine2' => ['required', 'string', 'max:40'],
            'chapter.headingLine3' => ['required', 'string', 'max:40'],
            'chapter.headingAccent' => ['required', 'string', 'max:40'],
            'chapter.description' => ['required', 'string', 'max:400'],
            ...$this->mediaRules('chapter.backgroundMedia'),

            'section' => ['required', 'array'],
            'section.heading' => ['required', 'string', 'max:60'],
            'section.tagline' => ['required', 'string', 'max:120'],
            ...$this->mediaRules('section.image'),
            'section.services' => ['required', 'array', 'min:1'],
            'section.services.*.id' => ['required', 'string'],
            'section.services.*.icon' => ['nullable', 'string', 'max:4'],
            'section.services.*.title' => ['required', 'string', 'max:60'],
            'section.services.*.description' => ['required', 'string', 'max:200'],
        ];
    }

    /** @return array<string, mixed> */
    private function footerRules(): array
    {
        return [
            'brandDescription' => ['required', 'string', 'max:400'],
            'contactAddress' => ['nullable', 'string', 'max:100'],
            'contactPhone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[\d\s\-().]{7,20}$/'],
            'contactEmail' => ['nullable', 'email', 'max:255'],
            'serviceAreas' => ['present', 'array'],
            'serviceAreas.*' => ['string', 'max:50'],
            'socialLinks' => ['present', 'array'],
            'socialLinks.*.id' => ['required', 'string'],
            'socialLinks.*.platform' => ['required', 'string', 'in:facebook,instagram,x,linkedin,youtube,tiktok,google,other'],
            'socialLinks.*.url' => ['nullable', 'string', 'url', 'max:2048'],
        ];
    }

    /** @return array<string, mixed> */
    private function reviewsRules(): array
    {
        return [
            'items' => ['present', 'array'],
            'items.*.id' => ['nullable', 'string'],
            'items.*.name' => ['required', 'string', 'max:60'],
            'items.*.role' => ['required', 'string', 'max:50'],
            'items.*.rating' => ['required', 'integer', 'min:1', 'max:5'],
            'items.*.text' => ['required', 'string', 'min:20', 'max:300'],
        ];
    }

    /** @return array<string, mixed> */
    private function unitsRules(): array
    {
        return [
            'items' => ['present', 'array'],
            'items.*.id' => ['nullable', 'string'],
            'items.*.city' => ['required', 'string', 'max:60'],
            'items.*.price' => ['required', 'numeric', 'gt:0'],
            'items.*.beds' => ['required', 'integer', 'min:0'],
            'items.*.baths' => ['required', 'integer', 'min:0'],
            'items.*.sqft' => ['required', 'integer', 'min:0'],
            'items.*.address' => ['required', 'string', 'max:120'],
            'items.*.available' => ['nullable', 'string', 'max:30'],
            'items.*.imageUrl' => ['required', 'string', 'url', 'max:2048'],
            'items.*.images' => ['present', 'array', 'max:5'],
            'items.*.images.*' => ['string', 'url', 'max:2048'],
            'items.*.listingUrl' => ['nullable', 'string', 'url', 'max:2048'],
            'items.*.status' => ['required', Rule::in(UnitStatus::values())],
            'items.*.description' => ['nullable', 'string', 'max:600'],
        ];
    }
}
