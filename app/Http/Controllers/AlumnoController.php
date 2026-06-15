<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;

class AlumnoController extends Controller
{
    public function index()
    {
        $materiales = Material::where(
            'carrera_id',
            Auth::user()->carrera_id
        )->get();

        return view('alumno.index', compact('materiales'));
    }
}
