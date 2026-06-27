<?php

namespace App\Services;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UnitService
{
    /**
     * All units ordered for public/admin display.
     *
     * @return Collection<int, Unit>
     */
    public function all(): Collection
    {
        return Unit::orderBy('sort_order')->orderBy('id')->get();
    }

    /**
     * Replace the whole units collection with the supplied list.
     * Client-supplied `id`s are preserved as `code`; missing ones are generated.
     * Order is preserved via `sort_order`.
     *
     * @param  array<int, array<string, mixed>>  $units
     * @return Collection<int, Unit>
     */
    public function replaceAll(array $units): Collection
    {
        DB::transaction(function () use ($units) {
            Unit::query()->delete();

            foreach (array_values($units) as $index => $u) {
                Unit::create([
                    'code' => $this->code($u['id'] ?? null),
                    'city' => $u['city'],
                    'price' => (int) $u['price'],
                    'beds' => (int) ($u['beds'] ?? 0),
                    'baths' => (int) ($u['baths'] ?? 0),
                    'sqft' => (int) ($u['sqft'] ?? 0),
                    'address' => $u['address'],
                    'available' => $u['available'] ?? null,
                    'image_url' => $u['imageUrl'],
                    'images' => array_values($u['images'] ?? []),
                    'listing_url' => $u['listingUrl'] ?? null,
                    'status' => $u['status'] ?? 'Available',
                    'description' => $u['description'] ?? null,
                    'sort_order' => $index,
                ]);
            }
        });

        return $this->all();
    }

    private function code(?string $id): string
    {
        $id = is_string($id) ? trim($id) : '';

        return $id !== '' ? $id : 'unit-'.Str::lower(Str::random(10));
    }
}
