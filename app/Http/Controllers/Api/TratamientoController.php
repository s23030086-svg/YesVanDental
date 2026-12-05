<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Tratamiento;
use App\Http\Resources\TratamientoResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreTratamientoRequest;
use App\Http\Requests\UpdateTratamientoRequest;
use OpenApi\Attributes as OA;

class TratamientoController extends Controller
{
    #[OA\Get(
        path: "/api/tratamientos",
        summary: "Obtener todos los tratamientos",
        tags: ["Tratamientos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de tratamientos"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar tratamientos")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver tratamientos');

        return TratamientoResource::collection(Tratamiento::all());
    }

    #[OA\Get(
        path: "/api/tratamientos/{tratamiento}",
        summary: "Obtener un tratamiento por ID",
        tags: ["Tratamientos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "tratamiento",
                in: "path",
                required: true,
                description: "ID del tratamiento",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Tratamiento encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar tratamientos"),
            new OA\Response(response: 404, description: "Tratamiento no encontrado")
        ]
    )]
    public function show(Tratamiento $tratamiento)
    {
        Gate::authorize('Ver tratamientos');

        return new TratamientoResource($tratamiento);
    }

    #[OA\Post(
        path: "/api/tratamientos",
        summary: "Registrar un tratamiento",
        tags: ["Tratamientos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Limpieza dental"),
                    new OA\Property(property: "descripcion", type: "string", example: "Limpieza dental con ultrasonido"),
                    new OA\Property(property: "costo", type: "number", format: "float", example: 500.00)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Tratamiento registrado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para registrar tratamientos"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreTratamientoRequest $request)
    {
        Gate::authorize('Crear tratamientos');

        $tratamiento = Tratamiento::create($request->validated());

        return response()->json(
            new TratamientoResource($tratamiento),
            Response::HTTP_CREATED
        );
    }

    #[OA\Put(
        path: "/api/tratamientos/{tratamiento}",
        summary: "Actualizar un tratamiento",
        tags: ["Tratamientos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "tratamiento",
                in: "path",
                required: true,
                description: "ID del tratamiento",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Limpieza dental"),
                    new OA\Property(property: "descripcion", type: "string", example: "Limpieza dental con ultrasonido"),
                    new OA\Property(property: "costo", type: "number", format: "float", example: 550.00)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Tratamiento actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para actualizar tratamientos"),
            new OA\Response(response: 404, description: "Tratamiento no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateTratamientoRequest $request, Tratamiento $tratamiento)
    {
        Gate::authorize('Actualizar tratamientos');

        $tratamiento->update($request->validated());

        return response()->json(
            new TratamientoResource($tratamiento),
            Response::HTTP_OK
        );
    }

    #[OA\Delete(
        path: "/api/tratamientos/{tratamiento}",
        summary: "Eliminar un tratamiento",
        tags: ["Tratamientos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "tratamiento",
                in: "path",
                required: true,
                description: "ID del tratamiento",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Tratamiento eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para eliminar tratamientos"),
            new OA\Response(response: 404, description: "Tratamiento no encontrado")
        ]
    )]
    public function destroy(Tratamiento $tratamiento)
    {
        Gate::authorize('Eliminar tratamientos');

        $tratamiento->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
