<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolController extends Controller
{
    public function index()
    {
        $roles = Role::latest()->paginate(10);

        return view(
            'seguridad.roles.index',
            compact('roles')
        );
    }

    public function create()
    {
        return view('seguridad.roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name'
        ]);

        Role::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol registrado');
    }

    public function edit(Role $role)
    {
        return view(
            'seguridad.roles.edit',
            compact('role')
        );
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol actualizado');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol eliminado');
    }

    // permisos
    public function permisos(Role $role)
{
    $permisos = Permission::all();

    return view(
        'seguridad.roles.permisos',
        compact(
            'role',
            'permisos'
        )
    );
}

public function guardarPermisos(Request $request, Role $role)
{
    $role->syncPermissions(
        $request->permisos ?? []
    );

    return redirect()
        ->route('roles.index')
        ->with(
            'success',
            'Permisos asignados correctamente'
        );
}

}