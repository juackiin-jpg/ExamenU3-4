<?php

namespace App\Http\Middleware;

use App\Models\Token;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InicioSesion
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $jwt = $request->bearerToken();

        if (! $jwt) {
            return response()->json([
                'message' => 'No autorizado: token no proporcionado',
            ], 401);
        }

        try {
            $secret = env('JWT_SECRET', config('app.key'));
            $decoded = JWT::decode($jwt, new Key($secret, 'HS256'));
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'No autorizado, token invalido o expirado',
            ], 401);
        }

        $tokenRecord = Token::where('token', $jwt)
            ->where('activo', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();

        if (! $tokenRecord) {
            return response()->json([
                'message' => 'No autorizado: sesion cerrada o token revocado',
            ], 401);
        }

        $request->attributes->set('auth_user_id', $decoded->sub);

        return $next($request);
    }
}
