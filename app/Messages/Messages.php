<?php

namespace App\Messages;

enum Messages: string
{
    // auth related messages
    public const SIGNUP_SUCCESS = 'Signup successfully';
    public const SIGNUP_FAILED = 'Signup failed';
    public const LOGIN_SUCCESS = 'Login successfully';
    public const LOGIN_FAILED = 'Invalid credentials';
    public const LOGOUT_SUCCESS = 'Logout successfully';
    public const LOGOUT_FAILED = 'Logout failed';

    // post related messages
    public const POSTS_RETRIEVE_SUCCESS = 'Posts retrieved successfully';
    public const POSTS_RETRIEVE_FAILED = 'Posts retrieve failed';
    public const POST_CREATE_SUCCESS = 'Post created successfully';
    public const POST_CREATE_FAILED = 'Post create failed';

    // comment related messages
    public const COMMENTS_RETRIEVE_SUCCESS = 'Comments retrieved successfully';
    public const COMMENTS_RETRIEVE_FAILED = 'Comments retrieve failed';
    public const COMMENT_CREATE_SUCCESS = 'Comment created successfully';
    public const COMMENT_CREATE_FAILED = 'Comment create failed';

    // like related messages
    public const POST_LIKED = 'Post liked';
    public const POST_UNLIKED = 'Post unliked';
    public const POST_LIKE_UNLIKED_FAILED = 'Post like or unliked failed';

    public const COMMENT_LIKED = 'Comment liked';
    public const COMMENT_UNLIKED = 'Comment unliked';
    public const COMMENT_LIKE_UNLIKED_FAILED = 'Comment Like or unliked failed';
}
