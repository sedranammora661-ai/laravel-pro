<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }


        $rawToken = Str::random(64);
        $tokenHash = hash('sha256', $rawToken);

        ApiToken::where('user_id', $user->id)->delete();

        ApiToken::create([
            'user_id' => $user->id,
            'token_hash' => $tokenHash,
            'expires_at' => now()->addDays(7),
        ]);

        return ['token' => $rawToken, 'user' => $user];
    }

    public function logout(User $user): void
    {
        ApiToken::where('user_id', $user->id)->delete();
    }
}
