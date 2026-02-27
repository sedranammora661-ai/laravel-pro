<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['ok' => false, 'message' => 'Missing token'], 401);
        }

        $hash = hash('sha256', $token);

        $apiToken = ApiToken::with('user')
            ->where('token_hash', $hash)
            ->first();

        if (!$apiToken) {
            return response()->json(['ok' => false, 'message' => 'Invalid token'], 401);
        }

        if ($apiToken->expires_at && $apiToken->expires_at->isPast()) {
            $apiToken->delete();
            return response()->json(['ok' => false, 'message' => 'Token expired'], 401);
        }


        $request->setUserResolver(fn () => $apiToken->user);

        return $next($request);
    }
}
