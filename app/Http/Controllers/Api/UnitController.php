<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UnitResource;
use App\Services\UnitService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UnitController extends Controller
{
    public function __construct(private readonly UnitService $units) {}

    /** GET /api/units — public list in the frontend `Unit[]` shape. */
    public function index(): AnonymousResourceCollection
    {
        return UnitResource::collection($this->units->all());
    }
}
