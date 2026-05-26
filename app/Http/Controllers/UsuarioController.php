<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sucursal;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('roles', 'sucursal')
            ->latest()
            ->paginate(10);

        return view(
            'seguridad.usuarios.index',
            compact('usuarios')
        );
    }

    public function create()
    {
        $roles = Role::all();
        $sucursales = Sucursal::where('estado', 1)->get();

        return view(
            'seguridad.usuarios.create',
            compact('roles', 'sucursales')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'rol' => 'required',
            'sucursal_id' => 'required',

        ]);

        // FOTO

        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')
                ->store('usuarios', 'public');

        }

        // USER

        $usuario = User::create([

            'name' => $request->name,
            'email' => $request->email,
            'telefono' => $request->telefono,

            'password' => Hash::make($request->password),

            'foto' => $foto,

            'estado' => $request->estado ?? 1,

            'sucursal_id' => $request->sucursal_id,

        ]);

        // ASIGNAR ROL

        $usuario->assignRole($request->rol);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario registrado');
    }

    public function edit(User $usuario)
    {
        $roles = Role::all();

        $sucursales = Sucursal::where('estado', 1)->get();

        return view(
            'seguridad.usuarios.edit',
            compact(
                'usuario',
                'roles',
                'sucursales'
            )
        );
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([

            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'rol' => 'required',
            'sucursal_id' => 'required',

        ]);

        // FOTO

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')
                ->store('usuarios', 'public');

            $usuario->foto = $foto;
        }

        // UPDATE

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->telefono = $request->telefono;
        $usuario->estado = $request->estado;
        $usuario->sucursal_id = $request->sucursal_id;

        if ($request->password) {

            $usuario->password = Hash::make($request->password);

        }

        $usuario->save();

        // ROLES

        $usuario->syncRoles([$request->rol]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario eliminado');
    }
}