<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * Maps a Review model to the `Review` shape the frontend expects.
 * `initial` is derived from the name (used for avatar badges).
 */
class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $name = (string) $this->name;

        return [
            'id' => $this->code,
            'name' => $name,
            'initial' => $name !== '' ? Str::upper(Str::substr($name, 0, 1)) : '',
            'role' => $this->role,
            'rating' => (int) $this->rating,
            'text' => $this->text,
        ];
    }
}
