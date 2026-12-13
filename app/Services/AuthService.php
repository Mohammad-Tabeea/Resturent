<?php

namespace App\Services;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Mail\SendOtpMail;
use App\Models\OtpCode;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private AuthRepositoryInterface $repository,
        private OtpService $otpService
    ) {
    }

    public function register(RegisterDTO $dto)
    {
        $user = $this->repository->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'password' => Hash::make($dto->password),
        ]);

        $user->assignRole('user');

        $otp = $this->otpService->generate($user);

        Mail::to($user->email)->send(new SendOtpMail($otp));

        return [
            'redirect' => route('verify-email'),
            'email' => $user->email,
        ];
    }

    public function login(LoginDTO $dto)
    {
        $user = $this->repository->findByEmail($dto->email);

        if (! $user || ! Hash::check($dto->password, $user->password)) {
            throw new Exception('Invalid credentials');
        }

        Auth::login($user);
        session()->regenerate();

        return $user;
    }

    public function verifyOtp(
        string $email,
        string $otp
    ) {
        $user = $this->repository
            ->findByEmail($email);

        $record = OtpCode::query()
            ->where('user_id', $user->id)
            ->where('code', $otp)
            ->where('is_used', false)
            ->first();

        if (! $record) {
            throw ValidationException::withMessages([
                'otp' => 'Invalid OTP',
            ]);
        }

        if ($record->expires_at < now()) {
            throw ValidationException::withMessages([
                'otp' => 'OTP expired',
            ]);
        }

        $record->update([
            'is_used' => true,
        ]);

        $user->update([
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    }
}
