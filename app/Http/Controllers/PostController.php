<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\MostRecentFeedRequest;
use App\Http\Resources\PostResource;
use App\Messages\Messages;
use App\Response\HandleResponse;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class PostController extends Controller
{
    public function __construct(
        private readonly PostService $postService,
    ) {}

    /**
     * Get most recent public posts.
     */
    public function recentFeed(MostRecentFeedRequest $request): JsonResponse|JsonResource
    {
        $filters = $request->validated() ?? [];
        $posts = $this->postService->getMostResentPublicPost($filters);

        return $posts
            ? HandleResponse::success(PostResource::collection($posts), Messages::POSTS_RETRIEVE_SUCCESS)
            : HandleResponse::error(Messages::POSTS_RETRIEVE_FAILED, Response::HTTP_NOT_FOUND);
    }

    /**
     * Create a new post.
     */
    public function createPost(CreatePostRequest $request): JsonResponse|JsonResource
    {
        $post = $this->postService->createPost($request->validated());

        return $post
            ? HandleResponse::success(new PostResource($post), Messages::POST_CREATE_SUCCESS, Response::HTTP_CREATED)
            : HandleResponse::error(Messages::POST_CREATE_FAILED, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
