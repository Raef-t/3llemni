<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{

    public function findByPhone(string $phone): ?User;


    public function create(array $data): User;


    public function updatePassword(int $userId, string $newPassword): ?User;

    public function findById(int $id): ?User;


    public function update(int $userId, array $data): bool;


    public function delete(int $userId): bool;


    public function all(): array;
}
