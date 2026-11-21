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

class RecetaController extends Controller
{
    public function index()
    {
        Gate::authorize('Ver recetas');

        return RecetaResource::collection(Receta::all());
    }

    public function show(Receta $receta)
    {
        Gate::authorize('Ver recetas');

        return new RecetaResource($receta);
    }

    public function store(StoreRecetaRequest $request)
    {
        Gate::authorize('Crear recetas');

        $receta = Receta::create($request->validated());

        return response()->json(new RecetaResource($receta), Response::HTTP_CREATED);
    }

    public function update(UpdateRecetaRequest $request, Receta $receta)
    {
        Gate::authorize('Actualizar recetas');

        $receta->update($request->validated());

        return response()->json(new RecetaResource($receta), Response::HTTP_OK);
    }

    public function destroy(Receta $receta)
    {
        Gate::authorize('Eliminar recetas');

        $receta->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
