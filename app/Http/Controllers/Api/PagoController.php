<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Pago;
use App\Http\Resources\PagoResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StorePagoRequest;
use App\Http\Requests\UpdatePagoRequest;
use OpenApi\Attributes as OA;

class PagoController extends Controller
{
    #[OA\Get(
        path: "/api/pagos",
        summary: "Listar pagos",
        description: "Obtiene todos los pagos registrados. Requiere permiso Ver pagos.",
        security: [["sanctum" => []]],
        tags: ["Pagos"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de pagos obtenida correctamente"
            ),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para consultar pagos")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver pagos');

        return PagoResource::collection(Pago::all());
    }

    #[OA\Get(
        path: "/api/pagos/{pago}",
        summary: "Consultar un pago",
        description: "Obtiene la información de un pago específico.",
        security: [["sanctum" => []]],
        tags: ["Pagos"],
        parameters: [
            new OA\Parameter(
                name: "pago",
                in: "path",
                required: true,
                description: "ID del pago",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Pago encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso"),
            new OA\Response(response: 404, description: "Pago no encontrado")
        ]
    )]
    public function show(Pago $pago)
    {
        Gate::authorize('Ver pagos');

        return new PagoResource($pago);
    }

    #[OA\Post(
        path: "/api/pagos",
        summary: "Registrar un pago",
        description: "Registra un nuevo pago asociado a una cita. Requiere permiso Registrar pagos.",
        security: [["sanctum" => []]],
        tags: ["Pagos"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["id_cita", "monto", "fecha_pago", "metodo_pago"],
                properties: [
                    new OA\Property(property: "id_cita", type: "integer", example: 1),
                    new OA\Property(property: "monto", type: "number", format: "float", example: 500.00),
                    new OA\Property(property: "fecha_pago", type: "string", format: "date", example: "2026-12-04"),
                    new OA\Property(property: "metodo_pago", type: "string", enum: ["Efectivo", "Tarjeta", "Transferencia"], example: "Efectivo")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Pago registrado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para registrar pagos"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StorePagoRequest $request)
    {
        Gate::authorize('Registrar pagos');

        $pago = Pago::create($request->validated());

        return response()->json(new PagoResource($pago), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: "/api/pagos/{pago}",
        summary: "Actualizar un pago",
        description: "Modifica la información de un pago existente.",
        security: [["sanctum" => []]],
        tags: ["Pagos"],
        parameters: [
            new OA\Parameter(
                name: "pago",
                in: "path",
                required: true,
                description: "ID del pago",
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id_cita", type: "integer", example: 1),
                    new OA\Property(property: "monto", type: "number", format: "float", example: 650.00),
                    new OA\Property(property: "fecha_pago", type: "string", format: "date", example: "2026-12-04"),
                    new OA\Property(property: "metodo_pago", type: "string", enum: ["Efectivo", "Tarjeta", "Transferencia"], example: "Tarjeta")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Pago actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para actualizar pagos"),
            new OA\Response(response: 404, description: "Pago no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdatePagoRequest $request, Pago $pago)
    {
        Gate::authorize('Actualizar pagos');

        $pago->update($request->validated());

        return response()->json(new PagoResource($pago), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: "/api/pagos/{pago}",
        summary: "Eliminar un pago",
        description: "Elimina un pago existente. Requiere permiso Eliminar pagos.",
        security: [["sanctum" => []]],
        tags: ["Pagos"],
        parameters: [
            new OA\Parameter(
                name: "pago",
                in: "path",
                required: true,
                description: "ID del pago",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Pago eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "No tiene permiso para eliminar pagos"),
            new OA\Response(response: 404, description: "Pago no encontrado")
        ]
    )]
    public function destroy(Pago $pago)
    {
        Gate::authorize('Eliminar pagos');

        $pago->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
