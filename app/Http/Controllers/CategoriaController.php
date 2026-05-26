<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::latest()
            ->paginate(10);

        return view(
            'inventario.categorias.index',
            compact('categorias')
        );
    }

    public function create()
    {
        return view(
            'inventario.categorias.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'nombre' => 'required|unique:categorias',

        ]);

        // IMAGEN

        $imagen = null;

        if ($request->hasFile('imagen')) {

            $imagen = $request->file('imagen')
                ->store('categorias', 'public');

        }

        Categoria::create([

            'nombre' => $request->nombre,

            'slug' => Str::slug($request->nombre),

            'descripcion' => $request->descripcion,

            'imagen' => $imagen,

            'icono' => $request->icono,

            'color' => $request->color,

            'estado' => $request->estado ?? 1,

        ]);

        return redirect()
            ->route('categorias.index')
            ->with(
                'success',
                'Categoría registrada'
            );
    }

    public function edit(Categoria $categoria)
    {
        return view(
            'inventario.categorias.edit',
            compact('categoria')
        );
    }

    public function update(
        Request $request,
        Categoria $categoria
    ) {

        $request->validate([

            'nombre' =>
                'required|unique:categorias,nombre,' . $categoria->id,

        ]);

        // IMAGEN

        if ($request->hasFile('imagen')) {

            $imagen = $request->file('imagen')
                ->store('categorias', 'public');

            $categoria->imagen = $imagen;
        }

        $categoria->nombre = $request->nombre;

        $categoria->slug =
            Str::slug($request->nombre);

        $categoria->descripcion =
            $request->descripcion;

        $categoria->icono =
            $request->icono;

        $categoria->color =
            $request->color;

        $categoria->estado =
            $request->estado ?? 0;

        $categoria->save();

        return redirect()
            ->route('categorias.index')
            ->with(
                'success',
                'Categoría actualizada'
            );
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with(
                'success',
                'Categoría eliminada'
            );
    }
}