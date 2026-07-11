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

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)
            ->whereNull('parent_id');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function likeByUserId(int $userId)
    {
        return $this->morphMany(Like::class, 'likeable')
            ->where('user_id', $userId);
    }
}
