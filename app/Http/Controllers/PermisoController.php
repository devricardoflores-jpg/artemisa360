<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Spatie\Permission\Models\Permission;

class PermisoController extends Controller
{
    public function index()
    {
        $permisos = Permission::latest()->paginate(10);

        return view(
            'seguridad.permisos.index',
            compact('permisos')
        );
    }

    public function create()
    {
        return view('seguridad.permisos.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|unique:permissions,name'

        ]);

        Permission::create([

            'name' => $request->name

        ]);

        return redirect()
            ->route('permisos.index')
            ->with('success', 'Permiso registrado');
    }

   public function edit($id)
{
    $permiso = Permission::findOrFail($id);

    return view(
        'seguridad.permisos.edit',
        compact('permiso')
    );
}
   

public function update(Request $request, $id)
{
    $permiso = Permission::findOrFail($id);

    $request->validate([

        'name' => 'required|unique:permissions,name,' . $permiso->id

    ]);

    $permiso->update([

        'name' => $request->name

    ]);

    return redirect()
        ->route('permisos.index')
        ->with('success', 'Permiso actualizado');
}


public function destroy($id)
{
    $permiso = Permission::findOrFail($id);

    $permiso->delete();

    return redirect()
        ->route('permisos.index')
        ->with('success', 'Permiso eliminado');
}


}