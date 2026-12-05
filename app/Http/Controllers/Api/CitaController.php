<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Cita;
use App\Http\Resources\CitaResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use OpenApi\Attributes as OA;

class CitaController extends Controller
{
    #[OA\Get(
        path: "/api/citas",
        summary: "Obtener todas las citas",
        tags: ["Citas"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de citas"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar citas")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver citas');

        return CitaResource::collection(Cita::all());
    }

    #[OA\Get(
        path: "/api/citas/{cita}",
        summary: "Obtener una cita por ID",
        tags: ["Citas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cita",
                in: "path",
                required: true,
                description: "ID de la cita",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Cita encontrada"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar citas"),
            new OA\Response(response: 404, description: "Cita no encontrada")
        ]
    )]
    public function show(Cita $cita)
    {
        Gate::authorize('Ver citas');

        return new CitaResource($cita);
    }

    #[OA\Post(
        path: "/api/citas",
        summary: "Registrar una cita",
        tags: ["Citas"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: [
                    "id_paciente",
                    "id_odontologo",
                    "id_tratamiento",
                    "fecha",
                    "hora",
                    "motivo"
                ],
                properties: [
                    new OA\Property(property: "id_paciente", type: "integer", example: 1),
                    new OA\Property(property: "id_odontologo", type: "integer", example: 1),
                    new OA\Property(property: "id_tratamiento", type: "integer", example: 1),
                    new OA\Property(property: "fecha", type: "string", format: "date", example: "2026-12-10"),
                    new OA\Property(property: "hora", type: "string", example: "10:30"),
                    new OA\Property(property: "motivo", type: "string", example: "Consulta dental"),
                    new OA\Property(property: "estado", type: "string", enum: ["Pendiente", "Atendida", "Cancelada"], example: "Pendiente")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Cita registrada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para registrar citas"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreCitaRequest $request)
    {
        Gate::authorize('Crear citas');

        $cita = Cita::create($request->validated());

        return response()->json(new CitaResource($cita), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: "/api/citas/{cita}",
        summary: "Actualizar una cita",
        tags: ["Citas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cita",
                in: "path",
                required: true,
                description: "ID de la cita",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id_paciente", type: "integer", example: 1),
                    new OA\Property(property: "id_odontologo", type: "integer", example: 1),
                    new OA\Property(property: "id_tratamiento", type: "integer", example: 1),
                    new OA\Property(property: "fecha", type: "string", format: "date", example: "2026-12-10"),
                    new OA\Property(property: "hora", type: "string", example: "11:00"),
                    new OA\Property(property: "motivo", type: "string", example: "Revisión dental"),
                    new OA\Property(property: "estado", type: "string", enum: ["Pendiente", "Atendida", "Cancelada"], example: "Atendida")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Cita actualizada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para actualizar citas"),
            new OA\Response(response: 404, description: "Cita no encontrada"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateCitaRequest $request, Cita $cita)
    {
        Gate::authorize('Actualizar citas');

        $cita->update($request->validated());

        return response()->json(new CitaResource($cita), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: "/api/citas/{cita}",
        summary: "Eliminar una cita",
        tags: ["Citas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cita",
                in: "path",
                required: true,
                description: "ID de la cita",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Cita eliminada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para eliminar citas"),
            new OA\Response(response: 404, description: "Cita no encontrada")
        ]
    )]
    public function destroy(Cita $cita)
    {
        Gate::authorize('Eliminar citas');

        $cita->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
