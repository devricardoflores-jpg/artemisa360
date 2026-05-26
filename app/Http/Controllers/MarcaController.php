<?php

namespace App\Http\Controllers;

use App\Models\Marca;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::latest()
            ->paginate(10);

        return view(
            'inventario.marcas.index',
            compact('marcas')
        );
    }

    public function create()
    {
        return view(
            'inventario.marcas.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'nombre' => 'required|unique:marcas',

        ]);

        // LOGO

        $logo = null;

        if ($request->hasFile('logo')) {

            $logo = $request->file('logo')
                ->store('marcas', 'public');

        }

        Marca::create([

            'nombre' => $request->nombre,

            'slug' => Str::slug($request->nombre),

            'descripcion' => $request->descripcion,

            'logo' => $logo,

            'estado' => $request->estado ?? 1,

        ]);

        return redirect()
            ->route('marcas.index')
            ->with(
                'success',
                'Marca registrada'
            );
    }

    public function edit(Marca $marca)
    {
        return view(
            'inventario.marcas.edit',
            compact('marca')
        );
    }

    public function update(
        Request $request,
        Marca $marca
    ) {

        $request->validate([

            'nombre' =>
                'required|unique:marcas,nombre,' . $marca->id,

        ]);

        // LOGO

        if ($request->hasFile('logo')) {

            $logo = $request->file('logo')
                ->store('marcas', 'public');

            $marca->logo = $logo;
        }

        $marca->nombre = $request->nombre;

        $marca->slug =
            Str::slug($request->nombre);

        $marca->descripcion =
            $request->descripcion;

        $marca->estado =
            $request->estado ?? 0;

        $marca->save();

        return redirect()
            ->route('marcas.index')
            ->with(
                'success',
                'Marca actualizada'
            );
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();

        return redirect()
            ->route('marcas.index')
            ->with(
                'success',
                'Marca eliminada'
            );
    }
}