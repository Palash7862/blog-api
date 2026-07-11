<?php

namespace App\Repositories;

use App\Enums\PostVisibility;
use App\Models\Post;
use Illuminate\Contracts\Pagination\CursorPaginator;

readonly class PostRepository
{
    public function __construct(private Post $post) {}

    /**
     * Get most recent public posts.
     */
    public function getMostResentPublicPost(array $filters): CursorPaginator
    {
        $perPage = isset($filters['per_page']) ? (int)$filters['per_page'] : 10;

        return $this->post
            ->with('author:id,first_name,last_name')
            ->where('visibility', PostVisibility::PUBLIC)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage);
    }

    /**
     * Create a new post.
     */
    public function create(array $data): Post
    {
        return $this->post->create($data);
    }

    /**
     * Increment post comment count.
     */
    public function incrementCommentsCount(int $postId): void
    {
        $this->post->whereKey($postId)->increment('comments_count');
    }

    /**
     * Find a post by id.
     */
    public function findById(int $postId): ?Post
    {
        return $this->post->find($postId);
    }
}
