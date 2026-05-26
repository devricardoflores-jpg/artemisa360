<?php

namespace App\Http\Controllers;

use App\Models\UnidadMedida;

use Illuminate\Http\Request;

class UnidadMedidaController extends Controller
{
    public function index()
    {
        $unidades = UnidadMedida::latest()
            ->paginate(10);

        return view(
            'inventario.unidades.index',
            compact('unidades')
        );
    }

    public function create()
    {
        return view(
            'inventario.unidades.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'nombre' => 'required|unique:unidades_medida',

            'abreviatura' => 'required'

        ]);

        UnidadMedida::create([

            'nombre' => $request->nombre,

            'abreviatura' => strtoupper(
                $request->abreviatura
            ),

            'descripcion' => $request->descripcion,

            'estado' => $request->estado ?? 1,

        ]);

        return redirect()
            ->route('unidades-medida.index')
            ->with(
                'success',
                'Unidad registrada'
            );
    }

    public function edit(UnidadMedida $unidades_medida)
    {
        return view(
            'inventario.unidades.edit',
            [
                'unidad' => $unidades_medida
            ]
        );
    }

    public function update(
        Request $request,
        UnidadMedida $unidades_medida
    ) {

        $request->validate([

            'nombre' =>
                'required|unique:unidades_medida,nombre,' . $unidades_medida->id,

            'abreviatura' => 'required'

        ]);

        $unidades_medida->update([

            'nombre' => $request->nombre,

            'abreviatura' => strtoupper(
                $request->abreviatura
            ),

            'descripcion' => $request->descripcion,

            'estado' => $request->estado ?? 0,

        ]);

        return redirect()
            ->route('unidades-medida.index')
            ->with(
                'success',
                'Unidad actualizada'
            );
    }

    public function destroy(UnidadMedida $unidades_medida)
    {
        $unidades_medida->delete();

        return redirect()
            ->route('unidades-medida.index')
            ->with(
                'success',
                'Unidad eliminada'
            );
    }
}