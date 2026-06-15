<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->rol == 'profesor') {
            return redirect()->route('admin.index');
        }

        if (Auth::user()->rol == 'alumno') {
            return redirect()->route('alumno.index');
        }

        abort(403);
    }
}
