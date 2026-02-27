<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'title'   => $this->title,
            'content' => $this->content,

            'user' => [
                'id'    => $this->user?->id,
                'name'  => $this->user?->name,
                'image' => $this->user?->image,
            ],

            'category' => $this->category ? [
                'id'    => $this->category->id,
                'title' => $this->category->title,
                'image' => $this->category->image,
            ] : null,

            'tags' => $this->tags?->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
            ])->values(),

            'comments' => $this->whenLoaded('comments', function () {
                return $this->comments->map(fn($c) => [
                    'id' => $c->id,
                    'comment' => $c->comment,
                    'user' => [
                        'id' => $c->user?->id,
                        'name' => $c->user?->name,
                        'image' => $c->user?->image,
                    ],
                ]);
            }),
        ];
    }
}
