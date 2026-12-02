<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CancionController extends Controller
{
    public function readAll()
    {
        $canciones = Cancion::with('cantante')
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'mensaje' => 'Lista de canciones obtenida correctamente',
            'canciones' => $canciones,
        ], 200);
    }

    public function readOne($id)
    {
        $cancion = Cancion::with('cantante')->find($id);

        if (! $cancion) {
            return response()->json([
                'mensaje' => 'Cancion no encontrada',
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Cancion encontrada correctamente',
            'cancion' => $cancion,
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:canciones,nombre',
            'cantante_id' => 'required|integer|exists:cantantes,id',
            'duracion' => 'required|integer|min:1',
            'activo' => 'sometimes|boolean',
        ]);

        $cancion = Cancion::create($data);
        $cancion->load('cantante');

        return response()->json([
            'mensaje' => 'Cancion registrada correctamente',
            'cancion' => $cancion,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return response()->json([
                'mensaje' => 'Cancion no encontrada',
            ], 404);
        }

        $data = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('canciones', 'nombre')->ignore($cancion->id),
            ],
            'cantante_id' => 'required|integer|exists:cantantes,id',
            'duracion' => 'required|integer|min:1',
            'activo' => 'sometimes|boolean',
        ]);

        $cancion->update($data);
        $cancion->load('cantante');

        return response()->json([
            'mensaje' => 'Cancion actualizada correctamente',
            'cancion' => $cancion,
        ], 200);
    }

    public function toggleActive($id)
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return response()->json([
                'mensaje' => 'Cancion no encontrada',
            ], 404);
        }

        $cancion->update([
            'activo' => ! $cancion->activo,
        ]);

        return response()->json([
            'mensaje' => $cancion->activo
                ? 'Cancion activada correctamente'
                : 'Cancion desactivada correctamente',
            'cancion' => $cancion,
        ], 200);
    }

    public function delete($id)
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return response()->json([
                'mensaje' => 'Cancion no encontrada',
            ], 404);
        }

        $cancion->delete();

        return response()->json([
            'mensaje' => 'Cancion eliminada correctamente',
        ], 200);
    }

    public function obtenerDuracion($orden)
    {
        $orden = strtolower($orden);

        if (! in_array($orden, ['asc', 'desc'], true)) {
            return response()->json([
                'mensaje' => 'El parametro de orden debe ser "asc" o "desc"',
            ], 400);
        }

        $canciones = Cancion::with('cantante')
            ->orderBy('duracion', $orden)
            ->get();

        return response()->json([
            'mensaje' => "Canciones ordenadas por duracion ({$orden})",
            'canciones' => $canciones,
        ], 200);
    }
}
