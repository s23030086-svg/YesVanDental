<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Http\Resources\PacienteResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes as OA;

class PacienteController extends Controller
{
    #[OA\Get(
        path: "/api/pacientes",
        summary: "Obtener todos los pacientes",
        tags: ["Pacientes"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de pacientes obtenida correctamente"
            ),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para consultar pacientes")
        ]
    )]
    public function index()
    {
        Gate::authorize('Ver pacientes');

        return PacienteResource::collection(Paciente::all());
    }

    #[OA\Get(
        path: "/api/pacientes/{paciente}",
        summary: "Obtener un paciente por su ID",
        tags: ["Pacientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "paciente",
                in: "path",
                required: true,
                description: "ID del paciente",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Paciente encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos"),
            new OA\Response(response: 404, description: "Paciente no encontrado")
        ]
    )]
    public function show(Paciente $paciente)
    {
        Gate::authorize('Ver pacientes');

        return new PacienteResource($paciente);
    }

    #[OA\Post(
        path: "/api/pacientes",
        summary: "Registrar un nuevo paciente",
        tags: ["Pacientes"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nombre", "apellido", "fecha_nacimiento", "sexo", "telefono", "correo", "direccion"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Juan"),
                    new OA\Property(property: "apellido", type: "string", example: "Perez"),
                    new OA\Property(property: "fecha_nacimiento", type: "string", format: "date", example: "2010-05-15"),
                    new OA\Property(property: "sexo", type: "string", example: "M"),
                    new OA\Property(property: "telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "correo", type: "string", format: "email", example: "juan@gmail.com"),
                    new OA\Property(property: "direccion", type: "string", example: "Ciudad Hidalgo, Michoacan")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Paciente registrado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para crear pacientes"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StorePacienteRequest $request)
    {
        Gate::authorize('Crear pacientes');

        $paciente = Paciente::create($request->validated());

        return response()->json(
            new PacienteResource($paciente),
            Response::HTTP_CREATED
        );
    }

    #[OA\Put(
        path: "/api/pacientes/{paciente}",
        summary: "Actualizar los datos de un paciente",
        tags: ["Pacientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "paciente",
                in: "path",
                required: true,
                description: "ID del paciente",
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Juan"),
                    new OA\Property(property: "apellido", type: "string", example: "Perez"),
                    new OA\Property(property: "fecha_nacimiento", type: "string", format: "date", example: "2010-05-15"),
                    new OA\Property(property: "sexo", type: "string", example: "M"),
                    new OA\Property(property: "telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "correo", type: "string", format: "email", example: "juan@gmail.com"),
                    new OA\Property(property: "direccion", type: "string", example: "Ciudad Hidalgo, Michoacan")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Paciente actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para actualizar pacientes"),
            new OA\Response(response: 404, description: "Paciente no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdatePacienteRequest $request, Paciente $paciente)
    {
        Gate::authorize('Actualizar pacientes');

        $paciente->update($request->validated());

        return response()->json(
            new PacienteResource($paciente),
            Response::HTTP_OK
        );
    }

    #[OA\Delete(
        path: "/api/pacientes/{paciente}",
        summary: "Eliminar un paciente",
        tags: ["Pacientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "paciente",
                in: "path",
                required: true,
                description: "ID del paciente",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Paciente eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos para eliminar pacientes"),
            new OA\Response(response: 404, description: "Paciente no encontrado")
        ]
    )]
    public function destroy(Paciente $paciente)
    {
        Gate::authorize('Eliminar pacientes');

        $paciente->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
