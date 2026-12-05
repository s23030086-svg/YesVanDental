<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Odontologo;
use App\Http\Resources\OdontologoResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreOdontologoRequest;
use App\Http\Requests\UpdateOdontologoRequest;
use OpenApi\Attributes as OA;

class OdontologoController extends Controller
{
    #[OA\Get(
        path: "/api/odontologos",
        summary: "Obtener todos los odontólogos",
        tags: ["Odontólogos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de odontólogos"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar odontólogos")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver odontologos');

        return OdontologoResource::collection(Odontologo::all());
    }

    #[OA\Get(
        path: "/api/odontologos/{odontologo}",
        summary: "Obtener un odontólogo por ID",
        tags: ["Odontólogos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "odontologo",
                in: "path",
                required: true,
                description: "ID del odontólogo",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Odontólogo encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar odontólogos"),
            new OA\Response(response: 404, description: "Odontólogo no encontrado")
        ]
    )]
    public function show(Odontologo $odontologo)
    {
        Gate::authorize('Ver odontologos');

        return new OdontologoResource($odontologo);
    }

    #[OA\Post(
        path: "/api/odontologos",
        summary: "Registrar un odontólogo",
        tags: ["Odontólogos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Ana"),
                    new OA\Property(property: "apellido", type: "string", example: "García"),
                    new OA\Property(property: "especialidad", type: "string", example: "Odontopediatría"),
                    new OA\Property(property: "telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "correo", type: "string", format: "email", example: "ana@example.com")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Odontólogo registrado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para registrar odontólogos"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreOdontologoRequest $request)
    {
        Gate::authorize('Crear odontologos');

        $odontologo = Odontologo::create($request->validated());

        return response()->json(
            new OdontologoResource($odontologo),
            Response::HTTP_CREATED
        );
    }

    #[OA\Put(
        path: "/api/odontologos/{odontologo}",
        summary: "Actualizar un odontólogo",
        tags: ["Odontólogos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "odontologo",
                in: "path",
                required: true,
                description: "ID del odontólogo",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Ana"),
                    new OA\Property(property: "apellido", type: "string", example: "García"),
                    new OA\Property(property: "especialidad", type: "string", example: "Odontopediatría"),
                    new OA\Property(property: "telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "correo", type: "string", format: "email", example: "ana@example.com")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Odontólogo actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para actualizar odontólogos"),
            new OA\Response(response: 404, description: "Odontólogo no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateOdontologoRequest $request, Odontologo $odontologo)
    {
        Gate::authorize('Actualizar odontologos');

        $odontologo->update($request->validated());

        return response()->json(
            new OdontologoResource($odontologo),
            Response::HTTP_OK
        );
    }

    #[OA\Delete(
        path: "/api/odontologos/{odontologo}",
        summary: "Eliminar un odontólogo",
        tags: ["Odontólogos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "odontologo",
                in: "path",
                required: true,
                description: "ID del odontólogo",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Odontólogo eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para eliminar odontólogos"),
            new OA\Response(response: 404, description: "Odontólogo no encontrado")
        ]
    )]
    public function destroy(Odontologo $odontologo)
    {
        Gate::authorize('Eliminar odontologos');

        $odontologo->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
