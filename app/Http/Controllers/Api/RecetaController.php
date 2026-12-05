<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Receta;
use App\Http\Resources\RecetaResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreRecetaRequest;
use App\Http\Requests\UpdateRecetaRequest;
use OpenApi\Attributes as OA;

class RecetaController extends Controller
{
    #[OA\Get(
        path: "/api/recetas",
        summary: "Listar recetas",
        description: "Obtiene todas las recetas registradas. Requiere permiso Ver recetas.",
        security: [["sanctum" => []]],
        tags: ["Recetas"],
        responses: [
            new OA\Response(response: 200, description: "Lista de recetas obtenida correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para consultar recetas")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver recetas');

        return RecetaResource::collection(Receta::all());
    }

    #[OA\Get(
        path: "/api/recetas/{receta}",
        summary: "Consultar una receta",
        description: "Obtiene la información de una receta específica.",
        security: [["sanctum" => []]],
        tags: ["Recetas"],
        parameters: [
            new OA\Parameter(
                name: "receta",
                in: "path",
                required: true,
                description: "ID de la receta",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Receta encontrada"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso"),
            new OA\Response(response: 404, description: "Receta no encontrada")
        ]
    )]
    public function show(Receta $receta)
    {
        Gate::authorize('Ver recetas');

        return new RecetaResource($receta);
    }

    #[OA\Post(
        path: "/api/recetas",
        summary: "Crear una receta",
        description: "Registra una receta asociada a una cita. Requiere permiso Crear recetas.",
        security: [["sanctum" => []]],
        tags: ["Recetas"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["id_cita", "medicamentos", "indicaciones"],
                properties: [
                    new OA\Property(property: "id_cita", type: "integer", example: 1),
                    new OA\Property(property: "medicamentos", type: "string", example: "Medicamento indicado por el odontólogo"),
                    new OA\Property(property: "indicaciones", type: "string", example: "Seguir las indicaciones del especialista")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Receta creada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para crear recetas"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreRecetaRequest $request)
    {
        Gate::authorize('Crear recetas');

        $receta = Receta::create($request->validated());

        return response()->json(new RecetaResource($receta), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: "/api/recetas/{receta}",
        summary: "Actualizar una receta",
        description: "Modifica la información de una receta existente.",
        security: [["sanctum" => []]],
        tags: ["Recetas"],
        parameters: [
            new OA\Parameter(
                name: "receta",
                in: "path",
                required: true,
                description: "ID de la receta",
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id_cita", type: "integer", example: 1),
                    new OA\Property(property: "medicamentos", type: "string", example: "Medicamento actualizado"),
                    new OA\Property(property: "indicaciones", type: "string", example: "Indicaciones actualizadas")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Receta actualizada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para actualizar recetas"),
            new OA\Response(response: 404, description: "Receta no encontrada"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateRecetaRequest $request, Receta $receta)
    {
        Gate::authorize('Actualizar recetas');

        $receta->update($request->validated());

        return response()->json(new RecetaResource($receta), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: "/api/recetas/{receta}",
        summary: "Eliminar una receta",
        description: "Elimina una receta existente. Requiere permiso Eliminar recetas.",
        security: [["sanctum" => []]],
        tags: ["Recetas"],
        parameters: [
            new OA\Parameter(
                name: "receta",
                in: "path",
                required: true,
                description: "ID de la receta",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Receta eliminada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para eliminar recetas"),
            new OA\Response(response: 404, description: "Receta no encontrada")
        ]
    )]
    public function destroy(Receta $receta)
    {
        Gate::authorize('Eliminar recetas');

        $receta->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
