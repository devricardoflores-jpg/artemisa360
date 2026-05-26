<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    public function index()
    {
        $sucursales = Sucursal::latest()->paginate(10);

        return view(
            'configuracion.sucursales.index',
            compact('sucursales')
        );
    }

    public function create()
    {
        return view('configuracion.sucursales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'codigo' => 'required|unique:sucursales',
        ]);

        Sucursal::create([

            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'estado' => 1,

        ]);

        return redirect()
            ->route('sucursales.index')
            ->with('success', 'Sucursal registrada correctamente');
    }

    public function edit(Sucursal $sucursale)
    {
        return view(
            'configuracion.sucursales.edit',
            compact('sucursale')
        );
    }

    public function update(Request $request, Sucursal $sucursale)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'codigo' => 'required|unique:sucursales,codigo,' . $sucursale->id,
        ]);

        $sucursale->update([

            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'correo' => $request->correo,

        ]);

        return redirect()
            ->route('sucursales.index')
            ->with('success', 'Sucursal actualizada');
    }

    public function destroy(Sucursal $sucursale)
    {
        $sucursale->delete();

        return redirect()
            ->route('sucursales.index')
            ->with('success', 'Sucursal eliminada');
    }
}