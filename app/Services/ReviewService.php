<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewService
{
    /**
     * All reviews ordered for public/admin display.
     *
     * @return Collection<int, Review>
     */
    public function all(): Collection
    {
        return Review::orderBy('sort_order')->orderBy('id')->get();
    }

    /**
     * Replace the whole reviews collection with the supplied list.
     *
     * @param  array<int, array<string, mixed>>  $reviews
     * @return Collection<int, Review>
     */
    public function replaceAll(array $reviews): Collection
    {
        DB::transaction(function () use ($reviews) {
            Review::query()->delete();

            foreach (array_values($reviews) as $index => $r) {
                Review::create([
                    'code' => $this->code($r['id'] ?? null),
                    'name' => $r['name'],
                    'role' => $r['role'],
                    'rating' => (int) $r['rating'],
                    'text' => $r['text'],
                    'sort_order' => $index,
                ]);
            }
        });

        return $this->all();
    }

    private function code(?string $id): string
    {
        $id = is_string($id) ? trim($id) : '';

        return $id !== '' ? $id : 'review-'.Str::lower(Str::random(10));
    }
}
