<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignupRequest;
use App\Messages\Messages;
use App\Response\HandleResponse;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticationController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    /**
     * Signup user.
     */
    public function signup(SignupRequest $request): JsonResponse
    {
        $result = $this->userService->register($request->validated());

        return $result
            ? HandleResponse::success($result, Messages::SIGNUP_SUCCESS)
            : HandleResponse::error(Messages::SIGNUP_FAILED, Response::HTTP_NOT_FOUND);
    }

    /**
     * Login user.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->userService->login($request->validated());

        return $result
            ? HandleResponse::success($result, Messages::LOGIN_SUCCESS)
            : HandleResponse::error(Messages::LOGIN_FAILED, Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Logout user.
     */
    public function logout(Request $request): JsonResponse
    {
        $result = $this->userService->logout($request);

        return $result
                    ? HandleResponse::success([], Messages::LOGOUT_SUCCESS)
                    : HandleResponse::error(Messages::LOGOUT_FAILED, Response::HTTP_BAD_REQUEST);
    }
}
