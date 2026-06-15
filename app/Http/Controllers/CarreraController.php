<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::all();
        return view('admin.carreras.index', compact('carreras'));
    }

    public function create()
    {
        return view('admin.carreras.create');
    }

    public function store(Request $request)
    {
        Carrera::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->route('admin.carreras.index');
    }

    public function edit($id)
    {
        $carrera = Carrera::findOrFail($id);
        return view('admin.carreras.edit', compact('carrera'));
    }

    public function update(Request $request, $id)
    {
        $carrera = Carrera::findOrFail($id);

        $carrera->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->route('admin.carreras.index');
    }

    public function destroy($id)
    {
        Carrera::destroy($id);
        return redirect()->route('admin.carreras.index');
    }
}
