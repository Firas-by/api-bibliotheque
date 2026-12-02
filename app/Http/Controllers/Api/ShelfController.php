<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShelfResource;
use App\Models\Shelf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ShelfController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $shelves = Shelf::withCount(['books' => fn (Builder $query) => $query->available()])
            ->orderBy('name')
            ->get();

        return ShelfResource::collection($shelves);
    }

    public function show(Shelf $shelf): ShelfResource
    {
        return new ShelfResource(
            $shelf->loadCount(['books' => fn (Builder $query) => $query->available()])
        );
    }
}
