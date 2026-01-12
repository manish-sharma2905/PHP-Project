<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ApiToken;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization');

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return response()->json(['error' => 'Missing token'], 401);
        }

        $plainToken = substr($header, 7);
        $hash = hash('sha256', $plainToken);

        $token = ApiToken::where('token_hash', $hash)
            ->where('revoked', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$token) {
            return response()->json(['error' => 'Invalid or expired token'], 401);
        }

        $request->attributes->set('auth_user_id', $token->user_id);

        return $next($request);
    }
}
