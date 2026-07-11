<?php

namespace App\Repositories;

use App\Models\Like;
use Illuminate\Database\Eloquent\Model;

readonly class LikeRepository
{
    /**
     * Find like by user and model.
     */
    public function findLikeByModelAndUser(Model $likeable, int $userId): ?Like
    {
        return $likeable->likes()->where('user_id', $userId)->first();
    }

    /**
     * Add post like or comment like.
     */
    public function add(Model $likeable, int $userId): Like
    {
        return $likeable->likes()->create(['user_id' => $userId]);
    }

    /**
     * Remove an existing like.
     */
    public function remove(Like $like): void
    {
        $like->delete();
    }
}
