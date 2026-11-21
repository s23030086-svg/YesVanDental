<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Http\Resources\PacienteResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use Illuminate\Support\Facades\Gate;

class PacienteController extends Controller
{
    public function index()
    {
        Gate::authorize('Ver pacientes');

        return PacienteResource::collection(Paciente::all());
    }

    public function show(Paciente $paciente)
    {
        Gate::authorize('Ver pacientes');

        return new PacienteResource($paciente);
    }

    public function store(StorePacienteRequest $request)
    {
        Gate::authorize('Crear pacientes');

        $paciente = Paciente::create($request->validated());

        return response()->json(
            new PacienteResource($paciente),
            Response::HTTP_CREATED
        );
    }

    public function update(UpdatePacienteRequest $request, Paciente $paciente)
    {
        Gate::authorize('Actualizar pacientes');

        $paciente->update($request->validated());

        return response()->json(
            new PacienteResource($paciente),
            Response::HTTP_OK
        );
    }

    public function destroy(Paciente $paciente)
    {
        Gate::authorize('Eliminar pacientes');

        $paciente->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
