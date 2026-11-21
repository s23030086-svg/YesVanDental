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

class PagoController extends Controller
{
    public function index()
    {
        Gate::authorize('Ver pagos');

        return PagoResource::collection(Pago::all());
    }

    public function show(Pago $pago)
    {
        Gate::authorize('Ver pagos');

        return new PagoResource($pago);
    }

    public function store(StorePagoRequest $request)
    {
        Gate::authorize('Registrar pagos');

        $pago = Pago::create($request->validated());

        return response()->json(new PagoResource($pago), Response::HTTP_CREATED);
    }

    public function update(UpdatePagoRequest $request, Pago $pago)
    {
        Gate::authorize('Actualizar pagos');

        $pago->update($request->validated());

        return response()->json(new PagoResource($pago), Response::HTTP_OK);
    }

    public function destroy(Pago $pago)
    {
        Gate::authorize('Eliminar pagos');

        $pago->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
