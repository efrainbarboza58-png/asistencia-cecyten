<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use App\Models\Grupo;

class AlumnoController extends Controller
{
    public function index()
    {
        // Trae TODOS los grupos (esto evita que el select salga vacío)
        $grupos = Grupo::all();

        return view('dashboard', compact('grupos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'curp' => 'required',
            'grupo_id' => 'required'
        ]);

        $curp = strtoupper($request->curp);

        // Sexo automático desde CURP (posición 11)
        $sexo = (substr($curp, 10, 1) === 'H') ? 'Hombre' : 'Mujer';

        Alumno::create([
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'curp' => $curp,
            'sexo' => $sexo,
            'grupo_id' => $request->grupo_id
        ]);

        return back()->with('success', 'Alumno agregado correctamente');
    }

    public function destroy($id)
{
    $alumno = \App\Models\Alumno::findOrFail($id);

    \App\Models\Asistencia::where('alumno_id', $alumno->id)->delete();

    $alumno->delete();

    return back()->with('success', 'Alumno eliminado correctamente');
}
}