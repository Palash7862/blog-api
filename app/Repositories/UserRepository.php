<?php

namespace App\Repositories;

use App\Models\User;

readonly class UserRepository
{
    public function __construct(private User $user) {}

    /**
     * create user.
     */
    public function create(array $data): User
    {
        return $this->user->create($data);
    }

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User
    {
        return $this->user->where('email', $email)->first();
    }

    public function deleteAccessToken(User $user): bool
    {
        return $user->currentAccessToken()->delete();
    }
}
