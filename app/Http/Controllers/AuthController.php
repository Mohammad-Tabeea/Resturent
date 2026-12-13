<?php

namespace App\Http\Controllers;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $service
    ) {
    }

    public function register(RegisterRequest $request)
    {
        $result = $this->service->register(
            RegisterDTO::fromArray($request->validated())
        );

        return redirect($result['redirect'])
            ->with('email', $result['email']);
    }

    public function login(LoginRequest $request)
    {
        $this->service->login(
            LoginDTO::fromArray($request->validated())
        );

        return redirect()->route('home');
    }

    public function verifyOtp(VerifyOtpRequest $request)
    {
        $result = $this->service->verifyOtp(
            $request->email,
            $request->otp
        );

        return redirect()
            ->route('home')
            ->with('success', 'Email verified successfully');
    }

    public function logout()
    {
        $this->service->logout();

        return redirect()->route('home');
    }
}
