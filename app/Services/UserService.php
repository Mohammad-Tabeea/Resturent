<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserService
{
    protected UserRepository $repo;

    public function __construct(UserRepository $repo)
    {
        $this->repo = $repo;
    }

    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->repo->create($data);

        // يمكن إضافة أي منطق تجاري إضافي مثل إرسال إيميل تأكيد
        return $user;
    }

    public function login(string $email, string $password): bool
    {
        $credentials = ['email' => $email, 'password' => $password];
        return Auth::attempt($credentials);
    }

    public function logout()
    {
        Auth::logout();
    }
}