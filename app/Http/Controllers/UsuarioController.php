<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Carrera;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Validation\ValidatesRequests;

class UsuarioController extends Controller
{
    use ValidatesRequests;
    public function index(){
        $usuarios = User::all();
        return view('admin.usuarios.index',compact('usuarios'));
    }
    public function create(){
        return view('admin.usuarios.create');

    }
    public function edit($id)
{
    $usuario = User::findOrFail($id);
    $carreras = Carrera::all();

    return view('admin.usuarios.edit',
        compact('usuario','carreras'));
}
public function update(Request $request, $id)
{
    $usuario = User::findOrFail($id);

    $usuario->name = $request->name;
    $usuario->email = $request->email;
    $usuario->rol = $request->rol;
    $usuario->carrera_id = $request->carrera_id;

    if(!empty($request->password)){
        $usuario->password = Hash::make($request->password);
    }

    $usuario->save();

    return redirect()
        ->route('admin.usuarios.index')
        ->with('mensaje','Usuario actualizado correctamente');
}
    public function store(Request $request){
        $request->validate([
            'name' => 'required|max:250',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);
        $usuario = new User();
        $usuario->name = $request->input('name');
        $usuario->email = $request->input('email');
        $usuario->password = Hash::make($request->input('password'));
        $usuario->save();

        return redirect()->route('admin.usuarios.index');
    }
    public function destroy($id)
{
    $usuario = User::findOrFail($id);

    $usuario->delete();

    return redirect()
        ->route('admin.usuarios.index')
        ->with('mensaje', 'Usuario eliminado correctamente');
}



}
