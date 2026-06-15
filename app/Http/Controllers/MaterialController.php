<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materiales = Material::with('carrera')->get();
        return view('admin.materiales.index', compact('materiales'));
    }

    public function create()
    {
        $carreras = Carrera::all();
        return view('admin.materiales.create', compact('carreras'));
    }

    public function store(Request $request)
    {
        $pdf = null;

        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf')->store('materiales', 'public');
        }

        Material::create([
            'carrera_id' => $request->carrera_id,
            'titulo' => $request->titulo,
            'pdf' => $pdf,
            'link' => $request->link
        ]);

        return redirect()->route('admin.materiales.index');
    }
    public function update(Request $request, $id)
{
    $material = Material::findOrFail($id);

    $material->update([
        'carrera_id' => $request->carrera_id,
        'titulo' => $request->titulo,
        'link' => $request->link,
    ]);

    return redirect()->route('admin.materiales.index')
                     ->with('mensaje', 'Material actualizado correctamente');
}
    public function edit($id)
{
    $material = Material::findOrFail($id);
    $carreras = Carrera::all();

    return view('admin.materiales.edit', compact('material', 'carreras'));
}

    public function destroy($id)
    {
        Material::destroy($id);
        return redirect()->route('admin.materiales.index');
    }
}
