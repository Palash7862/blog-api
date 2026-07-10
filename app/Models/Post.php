<?php

namespace App\Models;

use App\Enums\PostVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'content', 'image_path', 'visibility', 'likes_count', 'comments_count'])]
class Post extends Model
{
    protected function casts(): array
    {
        return [
            'visibility' => PostVisibility::class,
        ];
    }
}
