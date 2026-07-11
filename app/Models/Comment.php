<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['post_id', 'user_id', 'parent_id', 'content', 'likes_count'])]
class Comment extends Model
{
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Comment::class, 'parent_id')
            ->orderBy('created_at')
            ->orderBy('id')
            ->with(['author:id,first_name,last_name', 'children']);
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
