<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CantanteController extends Controller
{
    public function readAll()
    {
        $cantantes = Cantante::with('canciones')
            ->orderBy('nombre_artistico')
            ->get();

        return response()->json([
            'mensaje' => 'Lista de cantantes obtenida correctamente',
            'cantantes' => $cantantes,
        ], 200);
    }

    public function readOne($id)
    {
        $cantante = Cantante::with('canciones')->find($id);

        if (! $cantante) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado',
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Cantante encontrado correctamente',
            'cantante' => $cantante,
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_artistico' => 'required|string|max:255|unique:cantantes,nombre_artistico',
            'fecha_nacimiento' => 'required|date',
            'activo' => 'sometimes|boolean',
        ]);

        $cantante = Cantante::create($data);
        $cantante->load('canciones');

        return response()->json([
            'mensaje' => 'Cantante registrado correctamente',
            'cantante' => $cantante,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado',
            ], 404);
        }

        $data = $request->validate([
            'nombre_artistico' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cantantes', 'nombre_artistico')->ignore($cantante->id),
            ],
            'fecha_nacimiento' => 'required|date',
            'activo' => 'sometimes|boolean',
        ]);

        $cantante->update($data);
        $cantante->load('canciones');

        return response()->json([
            'mensaje' => 'Cantante actualizado correctamente',
            'cantante' => $cantante,
        ], 200);
    }

    public function toggleActive($id)
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado',
            ], 404);
        }

        $cantante->update([
            'activo' => ! $cantante->activo,
        ]);

        return response()->json([
            'mensaje' => $cantante->activo
                ? 'Cantante activado correctamente'
                : 'Cantante desactivado correctamente',
            'cantante' => $cantante,
        ], 200);
    }

    public function delete($id)
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado',
            ], 404);
        }

        $cantante->delete();

        return response()->json([
            'mensaje' => 'Cantante eliminado correctamente',
        ], 200);
    }
}
