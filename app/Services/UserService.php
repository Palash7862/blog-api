<?php

namespace App\Services;

use App\Enums\AuthEnum;
use App\Http\Resources\UserBasicResource;
use App\Messages\Messages;
use App\Repositories\UserRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {}

    /**
     * Register new user.
     */
    public function register(array $data): ?array
    {
        try {
            $user = $this->userRepository->create($data);

            $token = $user->createToken(AuthEnum::ACCESS_TOKEN)->plainTextToken;

            return [
                'user' => new UserBasicResource($user),
                'token' => $token,
            ];
        } catch (Exception $e) {
            Log::error(Messages::LOGIN_FAILED, ['message' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * Login user and create access token.
     */
    public function login(array $data): ?array
    {
        try {
            $user = $this->userRepository->findByEmail($data['email']);

            if (! $user || ! Hash::check($data['password'], $user->password)) {
                return null;
            }

            $token = $user->createToken(AuthEnum::ACCESS_TOKEN)->plainTextToken;

            return [
                'user' => new UserBasicResource($user),
                'token' => $token,
            ];
        } catch (Exception $e) {
            Log::error(Messages::LOGIN_FAILED, ['message' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * Logout user and delete current access token.
     */
    public function logout(Request $request): bool
    {
        try {
            if($request->user('sanctum')){
                return $this->userRepository->deleteAccessToken($request->user('sanctum'));
            }

            return false;
        } catch (Exception $e) {
            Log::error(Messages::LOGIN_FAILED, ['message' => $e->getMessage()]);
        }

        return false;
    }
}
