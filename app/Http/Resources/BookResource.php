<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'published_year' => $this->published_year,
            'is_available' => $this->is_available,
            'owner' => $this->whenLoaded('user', fn () => $this->user->name),
            'shelf' => new ShelfResource($this->whenLoaded('shelf')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
