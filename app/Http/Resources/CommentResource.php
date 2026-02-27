<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'comment' => $this->comment,
            'user'    => [
                'id'    => $this->user?->id,
                'name'  => $this->user?->name,
                'image' => $this->user?->image,
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
