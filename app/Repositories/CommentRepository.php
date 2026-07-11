<?php

namespace App\Repositories;

use App\Models\Comment;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Collection;

readonly class CommentRepository
{
    public function __construct(private Comment $comment) {}

    /**
     * create new comment.
     */
    public function create(array $data): Comment
    {
        return $this->comment->create($data);
    }

    /**
     * Find a comment by id.
     */
    public function findById(int $commentId): ?Comment
    {
        return $this->comment->find($commentId);
    }

    /**
     * Get top-level comments for a post.
     */
    public function getParentComments(array $filters): CursorPaginator
    {
        $perPage = isset($filters['per_page']) ? (int) $filters['per_page'] : 30;

        return $this->comment
            ->with('author:id,first_name,last_name')
            ->where('post_id', $filters['post_id'])
            ->whereNull('parent_id')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage);
    }

    /**
     * Get child comments of a parent comment by a post.
     */
    public function getChildComments(array $filters): Collection
    {
        return $this->comment
            ->with(['author:id,first_name,last_name', 'children'])
            ->where('post_id', (int)$filters['post_id'])
            ->where('parent_id', (int)$filters['parent_id'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }
}
