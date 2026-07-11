<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChildCommentRequest;
use App\Http\Requests\CreateCommentRequest;
use App\Http\Requests\ParentCommentRequest;
use App\Http\Resources\CommentResource;
use App\Messages\Messages;
use App\Response\HandleResponse;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentService $commentService,
    ) {}

    /**
     * List top-level comments for a post.
     */
    public function parentComments(ParentCommentRequest $request): JsonResponse|JsonResource
    {
        $comments = $this->commentService->getParentComments($request->validated());

        return $comments
            ? HandleResponse::success(CommentResource::collection($comments), Messages::COMMENTS_RETRIEVE_SUCCESS)
            : HandleResponse::error(Messages::COMMENTS_RETRIEVE_FAILED, Response::HTTP_NOT_FOUND);
    }

    /**
     * List child comments of a parent comment by a post.
     */
    public function childComments(ChildCommentRequest $request): JsonResponse|JsonResource
    {
        $comments = $this->commentService->getChildComments($request->validated());

        return $comments
            ? HandleResponse::success(CommentResource::collection($comments), Messages::COMMENTS_RETRIEVE_SUCCESS)
            : HandleResponse::error(Messages::COMMENTS_RETRIEVE_FAILED, Response::HTTP_NOT_FOUND);
    }

    /**
     * Create a comment or reply comment.
     */
    public function createComment(CreateCommentRequest $request): JsonResponse|JsonResource
    {
        $comment = $this->commentService->createComment($request->validated());

        return $comment
            ? HandleResponse::success(new CommentResource($comment), Messages::COMMENT_CREATE_SUCCESS, Response::HTTP_CREATED)
            : HandleResponse::error(Messages::COMMENT_CREATE_FAILED, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
