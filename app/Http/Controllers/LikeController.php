<?php

namespace App\Http\Controllers;

use App\Http\Requests\LikeCommentRequest;
use App\Http\Requests\LikePostRequest;
use App\Messages\Messages;
use App\Response\HandleResponse;
use App\Services\LikeService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class LikeController extends Controller
{
    public function __construct(
        private readonly LikeService $likeService,
    ) {}

    /**
     * Like or unlike a post.
     */
    public function postLikeUnlike(LikePostRequest $request): JsonResponse
    {
        $result = $this->likeService->postLikeUnlike($request->validated());

        $message = $result['liked'] ? Messages::POST_LIKED : Messages::POST_UNLIKED;

        return $result
            ? HandleResponse::success($result, $message)
            : HandleResponse::error(Messages::POST_LIKE_UNLIKED_FAILED, Response::HTTP_NOT_FOUND);
    }

    /**
     * Like or unlike comment.
     */
    public function toggleCommentLike(LikeCommentRequest $request): JsonResponse
    {
        $result = $this->likeService->commentLikeUnlike($request->validated());

        $message = $result['liked'] ? Messages::COMMENT_LIKED : Messages::COMMENT_UNLIKED;

        return $result
            ? HandleResponse::success($result, $message)
            : HandleResponse::error(Messages::COMMENT_LIKE_UNLIKED_FAILED, Response::HTTP_NOT_FOUND);
    }
}
