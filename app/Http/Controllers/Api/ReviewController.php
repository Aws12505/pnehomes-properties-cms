<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviews) {}

    /** GET /api/reviews — public list in the frontend `Review[]` shape (incl. initial). */
    public function index(): AnonymousResourceCollection
    {
        return ReviewResource::collection($this->reviews->all());
    }
}
