<?php

namespace App\Services;

use App\Messages\Messages;
use App\Models\Comment;
use App\Repositories\CommentRepository;
use App\Repositories\PostRepository;
use Exception;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommentService
{
    public function __construct(
        private readonly CommentRepository $commentRepository,
        private readonly PostRepository $postRepository,
    ) {}

    /**
     * Get top-level comments for a post.
     */
    public function getParentComments(array $filters): CursorPaginator
    {
        return $this->commentRepository->getParentComments($filters);
    }

    /**
     * Get child comments of a parent comment by a post.
     */
    public function getChildComments(array $filters): Collection
    {
        return $this->commentRepository->getChildComments($filters);
    }

    /**
     * Create a comment or reply comment.
     * increase the comment count in post
     */
    public function createComment(array $data): ?Comment
    {
        try {
            $data['user_id'] = Auth::id();

            $comment = DB::transaction(function () use ($data) {
                $comment = $this->commentRepository->create($data);
                $this->postRepository->incrementCommentsCount((int) $data['post_id']);

                return $comment;
            });

            return $comment->refresh()->load('author');
        } catch (Exception $e) {
            Log::error(Messages::COMMENT_CREATE_FAILED, ['message' => $e->getMessage()]);
        }

        return null;
    }
}
