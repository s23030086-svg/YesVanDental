<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "Iniciar sesión",
        description: "Autentica al usuario y genera un token de acceso.",
        tags: ["Autenticación"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(
                        property: "email",
                        type: "string",
                        format: "email",
                        example: "admin@yesvandental.com"
                    ),
                    new OA\Property(
                        property: "password",
                        type: "string",
                        format: "password",
                        example: "password"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Inicio de sesión exitoso",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "token",
                            type: "string",
                            example: "1|abc123..."
                        ),
                        new OA\Property(
                            property: "usuario",
                            type: "object",
                            description: "Datos del usuario autenticado"
                        ),
                        new OA\Property(
                            property: "roles",
                            type: "array",
                            items: new OA\Items(type: "string"),
                            example: ["Administrador"]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Credenciales incorrectas"
            ),
            new OA\Response(
                response: 422,
                description: "Datos de validación incorrectos"
            )
        ]
    )]
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $usuario = User::where('email', $request->email)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json([
                'mensaje' => 'Credenciales incorrectas'
            ], 401);
        }

        $token = $usuario->createToken('token-yesvandental')->plainTextToken;

        return response()->json([
            'token' => $token,
            'usuario' => $usuario,
            'roles' => $usuario->getRoleNames()
        ], 200);
    }

    #[OA\Post(
        path: "/api/logout",
        summary: "Cerrar sesión",
        description: "Cierra la sesión eliminando el token actual.",
        tags: ["Autenticación"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Sesión cerrada correctamente"
            ),
            new OA\Response(
                response: 401,
                description: "No autenticado"
            )
        ]
    )]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'mensaje' => 'Sesion cerrada correctamente'
        ], 200);
    }
}
