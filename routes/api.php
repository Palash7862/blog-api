<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {

    Route::post('signup', [AuthenticationController::class, 'signup']);
    Route::post('login', [AuthenticationController::class, 'login']);
    Route::post('logout', [AuthenticationController::class, 'logout'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('posts', [PostController::class, 'recentFeed']);
    Route::post('create-post', [PostController::class, 'createPost']);
    Route::post('like-unlike-post', [LikeController::class, 'postLikeUnlike']);

    Route::get('parent-comments', [CommentController::class, 'parentComments']);
    Route::get('child-comments', [CommentController::class, 'childComments']);
    Route::post('create-comment', [CommentController::class, 'createComment']);

    Route::post('like-comment', [LikeController::class, 'toggleCommentLike']);
});
