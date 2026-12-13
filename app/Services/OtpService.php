<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;
class OtpService
{
    public function generate(User $user): string
    {
        $code = rand(100000,999999);

        OtpCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(5)
        ]);

        return $code;
    }
}