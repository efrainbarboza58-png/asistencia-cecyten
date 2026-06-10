<?php

namespace App\Http\Controllers;

use App\Models\Grupo;

class GrupoController extends Controller
{
    public function show($id)
    {
        $grupo = Grupo::with('alumnos')->findOrFail($id);

        return view('grupo', compact('grupo'));
    }
}