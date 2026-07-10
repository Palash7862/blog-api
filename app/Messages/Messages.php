<?php

namespace App\Messages;

enum Messages: string
{
    public const SIGNUP_SUCCESS = 'Signup successfully';
    public const SIGNUP_FAILED = 'Signup failed';
    public const LOGIN_SUCCESS = 'Login successfully';
    public const LOGIN_FAILED = 'Invalid credentials';
    public const LOGOUT_SUCCESS = 'Logout successfully';
    public const LOGOUT_FAILED = 'Logout failed';
}
