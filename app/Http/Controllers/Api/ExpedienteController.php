<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Expediente;
use App\Http\Resources\ExpedienteResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreExpedienteRequest;
use App\Http\Requests\UpdateExpedienteRequest;
use OpenApi\Attributes as OA;

class ExpedienteController extends Controller
{
    #[OA\Get(
        path: "/api/expedientes",
        summary: "Listar expedientes",
        description: "Obtiene todos los expedientes registrados. Requiere permiso Ver expedientes.",
        security: [["sanctum" => []]],
        tags: ["Expedientes"],
        responses: [
            new OA\Response(response: 200, description: "Lista de expedientes obtenida correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para consultar expedientes")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver expedientes');

        return ExpedienteResource::collection(Expediente::all());
    }

    #[OA\Get(
        path: "/api/expedientes/{expediente}",
        summary: "Consultar un expediente",
        description: "Obtiene la información de un expediente específico.",
        security: [["sanctum" => []]],
        tags: ["Expedientes"],
        parameters: [
            new OA\Parameter(
                name: "expediente",
                in: "path",
                required: true,
                description: "ID del expediente",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Expediente encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso"),
            new OA\Response(response: 404, description: "Expediente no encontrado")
        ]
    )]
    public function show(Expediente $expediente)
    {
        Gate::authorize('Ver expedientes');

        return new ExpedienteResource($expediente);
    }

    #[OA\Post(
        path: "/api/expedientes",
        summary: "Crear un expediente",
        description: "Registra un expediente asociado a un paciente. Requiere permiso Crear expedientes.",
        security: [["sanctum" => []]],
        tags: ["Expedientes"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["id_paciente", "fecha_creacion"],
                properties: [
                    new OA\Property(property: "id_paciente", type: "integer", example: 1),
                    new OA\Property(property: "antecedentes_medicos", type: "string", nullable: true, example: "Sin antecedentes médicos relevantes"),
                    new OA\Property(property: "alergias", type: "string", nullable: true, example: "Ninguna conocida"),
                    new OA\Property(property: "fecha_creacion", type: "string", format: "date", example: "2026-12-04")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Expediente creado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para crear expedientes"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreExpedienteRequest $request)
    {
        Gate::authorize('Crear expedientes');

        $expediente = Expediente::create($request->validated());

        return response()->json(new ExpedienteResource($expediente), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: "/api/expedientes/{expediente}",
        summary: "Actualizar un expediente",
        description: "Modifica la información de un expediente existente.",
        security: [["sanctum" => []]],
        tags: ["Expedientes"],
        parameters: [
            new OA\Parameter(
                name: "expediente",
                in: "path",
                required: true,
                description: "ID del expediente",
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id_paciente", type: "integer", example: 1),
                    new OA\Property(property: "antecedentes_medicos", type: "string", nullable: true, example: "Antecedentes actualizados"),
                    new OA\Property(property: "alergias", type: "string", nullable: true, example: "Ninguna conocida"),
                    new OA\Property(property: "fecha_creacion", type: "string", format: "date", example: "2026-12-04")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Expediente actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para actualizar expedientes"),
            new OA\Response(response: 404, description: "Expediente no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateExpedienteRequest $request, Expediente $expediente)
    {
        Gate::authorize('Actualizar expedientes');

        $expediente->update($request->validated());

        return response()->json(new ExpedienteResource($expediente), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: "/api/expedientes/{expediente}",
        summary: "Eliminar un expediente",
        description: "Elimina un expediente existente. Requiere permiso Eliminar expedientes.",
        security: [["sanctum" => []]],
        tags: ["Expedientes"],
        parameters: [
            new OA\Parameter(
                name: "expediente",
                in: "path",
                required: true,
                description: "ID del expediente",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Expediente eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para eliminar expedientes"),
            new OA\Response(response: 404, description: "Expediente no encontrado")
        ]
    )]
    public function destroy(Expediente $expediente)
    {
        Gate::authorize('Eliminar expedientes');

        $expediente->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
