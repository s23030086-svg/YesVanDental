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

class TratamientoController extends Controller
{
    public function index()
    {
        Gate::authorize('Ver tratamientos');

        return TratamientoResource::collection(Tratamiento::all());
    }

    public function show(Tratamiento $tratamiento)
    {
        Gate::authorize('Ver tratamientos');

        return new TratamientoResource($tratamiento);
    }

    public function store(StoreTratamientoRequest $request)
    {
        Gate::authorize('Crear tratamientos');

        $tratamiento = Tratamiento::create($request->validated());

        return response()->json(
            new TratamientoResource($tratamiento),
            Response::HTTP_CREATED
        );
    }

    public function update(UpdateTratamientoRequest $request, Tratamiento $tratamiento)
    {
        Gate::authorize('Actualizar tratamientos');

        $tratamiento->update($request->validated());

        return response()->json(
            new TratamientoResource($tratamiento),
            Response::HTTP_OK
        );
    }

    public function destroy(Tratamiento $tratamiento)
    {
        Gate::authorize('Eliminar tratamientos');

        $tratamiento->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
