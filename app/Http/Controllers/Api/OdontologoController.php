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

class OdontologoController extends Controller
{
    public function index()
    {
        Gate::authorize('Ver odontologos');

        return OdontologoResource::collection(Odontologo::all());
    }

    public function show(Odontologo $odontologo)
    {
        Gate::authorize('Ver odontologos');

        return new OdontologoResource($odontologo);
    }

    public function store(StoreOdontologoRequest $request)
    {
        Gate::authorize('Crear odontologos');

        $odontologo = Odontologo::create($request->validated());

        return response()->json(
            new OdontologoResource($odontologo),
            Response::HTTP_CREATED
        );
    }

    public function update(UpdateOdontologoRequest $request, Odontologo $odontologo)
    {
        Gate::authorize('Actualizar odontologos');

        $odontologo->update($request->validated());

        return response()->json(
            new OdontologoResource($odontologo),
            Response::HTTP_OK
        );
    }

    public function destroy(Odontologo $odontologo)
    {
        Gate::authorize('Eliminar odontologos');

        $odontologo->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
