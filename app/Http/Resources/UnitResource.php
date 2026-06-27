<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Maps a Unit model to the exact `Unit` shape the frontend expects
 * (see real-estate/src/types/index.ts). Media URLs are resolved to
 * fully-qualified URLs.
 */
class UnitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $media = app(MediaService::class);

        return [
            'id' => $this->code,
            'city' => $this->city,
            'price' => (int) $this->price,
            'beds' => (int) $this->beds,
            'baths' => (int) $this->baths,
            'sqft' => (int) $this->sqft,
            'address' => $this->address,
            'available' => $this->available ?? '',
            'imageUrl' => $media->resolveUrl((string) $this->image_url),
            'images' => array_map(
                fn ($url) => $media->resolveUrl((string) $url),
                $this->images ?? []
            ),
            'listingUrl' => $this->listing_url ?? '',
            'status' => $this->status,
            'description' => $this->description ?? '',
        ];
    }
}
