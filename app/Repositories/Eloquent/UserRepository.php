<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function findByPhone(string $phone): ?User
    {
        return User::where('phone', $phone)->first();
    }

    public function create(array $data): User   
    {
        if (isset($data['phone']) && User::where('phone', $data['phone'])->exists()) {
            throw new \Exception('رقم الهاتف مستخدم مسبقًا');
        }

        if (isset($data['email']) && User::where('email', $data['email'])->exists()) {
            throw new \Exception('البريد الإلكتروني مستخدم مسبقًا');
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return User::create($data); 
    }

    public function updatePassword(int $userId, string $newPassword): ?User
    {
        $user = User::find($userId);
        if (!$user) {
            return null;
        }
        $user->password = Hash::make($newPassword);
        $user->save();
        return $user;
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function update(int $userId, array $data): bool
    {
        $user = User::find($userId);
        if (!$user) {
            return false;
        }
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        return $user->update($data);
    }

    public function delete(int $userId): bool
    {
        $user = User::find($userId);
        if (!$user) {
            return false;
        }
        return $user->delete();
    }

    public function all(): array
    {
        return User::all()->toArray();
    }
}
