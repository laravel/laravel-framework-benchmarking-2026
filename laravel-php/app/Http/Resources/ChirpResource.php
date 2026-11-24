<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChirpResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'author_id' => $this->author_id,
            'created_at' => $this->created_at?->toJSON(),
            'updated_at' => $this->updated_at?->toJSON(),
            'author' => $this->whenLoaded('author', fn ($author) => [
                'id' => $author->id,
                'username' => $author->username,
                'created_at' => $author->created_at?->toJSON(),
                'updated_at' => $author->updated_at?->toJSON(),
            ]),
        ];
    }
}
