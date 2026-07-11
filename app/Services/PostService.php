<?php

namespace App\Services;

use App\Enums\PostVisibility;
use App\Messages\Messages;
use App\Models\Post;
use App\Repositories\PostRepository;
use Exception;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PostService
{
    public function __construct(
        private readonly PostRepository $postRepository,
    ) {}

    /**
     * Get most recent public posts.
     */
    public function getMostResentPublicPost(array $filters): CursorPaginator
    {
        return $this->postRepository->getMostResentPublicPost($filters);
    }

    /**
     * Create a new post.
     */
    public function createPost(array $data): ?Post
    {
        try {

            $visibility = isset($data['visibility']) ? PostVisibility::from($data['visibility']) : PostVisibility::PUBLIC;

            $postData = [
                'user_id' => Auth::id(),
                'visibility' => $visibility,
                'content' => $data['content'] ?? null,
            ];

            if (isset($data['image'])) {
                $postData['image_path'] = $this->uploadImage($data['image']);
            }
            unset($data['image']);

            $post = $this->postRepository->create($postData);
            $post->refresh()->load('author');

            return $post;
        } catch (Exception $e) {
            Log::error(Messages::POST_CREATE_FAILED, ['message' => $e->getMessage()]);
        }

        return null;
    }

    private function uploadImage(UploadedFile|null $file): ?string
    {
        if ($file instanceof UploadedFile) {
            return $file->store('posts');
        }
        return null;
    }
}
