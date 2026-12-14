<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

// login da API com Laravel Sanctum: devolve um Bearer Token
final class AuthController extends Controller
{
    // POST /api/login -> 200 com o token (ou 401 se errar a senha)
    public function login(LoginRequest $request): JsonResponse
    {
        $usuario = User::where('email', $request->validated('email'))->first();

        if (! $usuario || ! Hash::check($request->validated('password'), $usuario->password)) {
            return response()->json(['message' => 'E-mail ou senha incorretos.'], Response::HTTP_UNAUTHORIZED);
        }

        $token = $usuario->createToken('api-inkart')->plainTextToken;

        return response()->json([
            'token' => $token,
            'tipo' => 'Bearer',
            'usuario' => ['id' => $usuario->id, 'nome' => $usuario->name, 'email' => $usuario->email],
        ]);
    }

    // POST /api/logout -> 204 (apaga o token usado na requisicao)
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
