<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PostResource extends JsonResource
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
            'imagePath' => $this->image_path ? Storage::url($this->image_path) : null,
            'visibility' => [
                'value' => $this->visibility->value,
                'label' => $this->visibility->getLabel(),
            ],
            'likesCount' => $this->likes_count,
            'commentsCount' => $this->comments_count,
            'author' => new PostAuthorResource($this->whenLoaded('author')),
            'createdAt' => $this->humanCreatedAt(),
        ];
    }

    /**
     * Human-friendly datetime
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
