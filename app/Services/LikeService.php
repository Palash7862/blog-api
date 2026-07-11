<?php

namespace App\Services;

use App\Repositories\CommentRepository;
use App\Repositories\LikeRepository;
use App\Repositories\PostRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Messages\Messages;
use Illuminate\Support\Facades\Log;

class LikeService
{
    public function __construct(
        private readonly LikeRepository $likeRepository,
        private readonly PostRepository $postRepository,
        private readonly CommentRepository $commentRepository,
    ) {}

    /**
     * Like or unlike a post.
     */
    public function postLikeUnlike(array $data): ?array
    {
        try {
            $userId = Auth::id();
            $likeable = $this->postRepository->findById($data['post_id']);

            return DB::transaction(function () use ($likeable, $userId) {
                $existing = $this->likeRepository->findLikeByModelAndUser($likeable, $userId);

                if($existing){
                    $this->likeRepository->remove($existing);
                    $likeable->decrement('likes_count');
                    $liked = false;
                } else {
                    $this->likeRepository->add($likeable, $userId);
                    $likeable->increment('likes_count');
                    $liked = true;
                }

                return [
                    'liked' => $liked,
                    'likesCount' => (int) $likeable->refresh()->likes_count,
                ];
            });
        } catch (Exception $e) {
            Log::error(Messages::POST_LIKE_UNLIKED_FAILED, ['message' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * Like or unlike a Comment.
     */
    public function commentLikeUnlike(array $data): ?array
    {
        try {
            $userId = Auth::id();
            $likeable = $this->commentRepository->findById($data['comment_id']);

            return DB::transaction(function () use ($likeable, $userId) {
                $existing = $this->likeRepository->findLikeByModelAndUser($likeable, $userId);

                if($existing){
                    $this->likeRepository->remove($existing);
                    $likeable->decrement('likes_count');
                    $liked = false;
                } else {
                    $this->likeRepository->add($likeable, $userId);
                    $likeable->increment('likes_count');
                    $liked = true;
                }

                return [
                    'liked' => $liked,
                    'likesCount' => (int) $likeable->refresh()->likes_count,
                ];
            });
        } catch (Exception $e) {
            Log::error(Messages::COMMENT_LIKE_UNLIKED_FAILED, ['message' => $e->getMessage()]);
        }

        return null;
    }
}
