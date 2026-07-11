<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'likesCount' => $this->likes_count,
            'parentId' => $this->parent_id,
            'author' => new PostAuthorResource($this->whenLoaded('author')),
            'replies' => CommentResource::collection($this->whenLoaded('children')),
            'createdAt' => $this->humanCreatedAt(),
        ];
    }

    /**
     * Human-friendly timestamp: relative time within the last week,
     * otherwise a date ("20 July" / "20 July 2024").
     */
    private function humanCreatedAt(): string
    {
        $date = $this->created_at;

        if ($date->greaterThan(now()->subWeek())) {
            return $date->diffForHumans();
        }

        return $date->isCurrentYear()
            ? $date->format('j F')
            : $date->format('j F Y');
    }
}
