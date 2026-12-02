<?php

namespace App\Http\Controllers;

use App\Models\Token;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function registrar(Request $request)
    {
        $request->validate([
            'nombre'   => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'nombre'   => $request->nombre,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'user'    => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas',
            ], 401);
        }

        $now = time();
        $expiresAt = $now + (60 * 60 * 2);

        $payload = [
            'sub'   => $user->id,
            'email' => $user->email,
            'iat'   => $now,
            'exp'   => $expiresAt,
        ];

        $secret = env('JWT_SECRET', config('app.key'));
        $jwt = JWT::encode($payload, $secret, 'HS256');

        Token::create([
            'user_id'    => $user->id,
            'token'      => $jwt,
            'activo'     => true,
            'expires_at' => now()->addHours(2),
        ]);

        return response()->json([
            'message'    => 'Inicio de sesion exitoso',
            'token'      => $jwt,
            'token_type' => 'Bearer',
            'user'       => $user,
        ], 200);
    }

    public function logout(Request $request)
    {
        $jwt = $request->bearerToken();

        if (! $jwt) {
            return response()->json([
                'message' => 'Token no proporcionado',
            ], 401);
        }

        $tokenRecord = Token::where('token', $jwt)->where('activo', true)->first();

        if (! $tokenRecord) {
            return response()->json([
                'message' => 'Token invalido o sesion ya cerrada',
            ], 401);
        }

        $tokenRecord->update(['activo' => false]);

        return response()->json([
            'message' => 'Sesion cerrada correctamente',
        ], 200);
    }
}
