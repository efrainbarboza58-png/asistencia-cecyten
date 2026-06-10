<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asistencia;
use App\Models\Grupo;

class AsistenciaController extends Controller
{
    /* ================= GUARDAR ASISTENCIA ================= */
   public function guardar(Request $request)
{
    $request->validate([
        'fecha' => 'required|date'
    ]);

    foreach ($request->estatus as $alumno_id => $estatus) {

        Asistencia::updateOrCreate(
            [
                'alumno_id' => $alumno_id,
                'fecha' => $request->fecha
            ],
            [
                'estatus' => $estatus
            ]
        );
    }

    return back()->with(
        'success',
        'Asistencia confirmada correctamente'
    );
}

    /* ================= HISTORIAL ================= */
    public function historial($id)
    {
        $grupo = Grupo::findOrFail($id);

        $fechas = Asistencia::join('alumnos', 'asistencias.alumno_id', '=', 'alumnos.id')
            ->where('alumnos.grupo_id', $id)
            ->select('asistencias.fecha')
            ->distinct()
            ->orderByDesc('asistencias.fecha')
            ->get();

        return view('historial', compact('grupo', 'fechas'));
    }

    /* ================= VER FECHA ================= */
    public function verFecha($id, $fecha)
    {
        $grupo = Grupo::findOrFail($id);

        $asistencias = Asistencia::join('alumnos', 'alumnos.id', '=', 'asistencias.alumno_id')
            ->where('alumnos.grupo_id', $id)
            ->where('asistencias.fecha', $fecha)
            ->select(
                'asistencias.id',
                'asistencias.estatus',
                'alumnos.nombre',
                'alumnos.apellido_paterno',
                'alumnos.apellido_materno'
            )
            ->orderBy('alumnos.apellido_paterno')
            ->get();

        return view('fecha', compact('grupo', 'fecha', 'asistencias'));
    }

    /* ================= ACTUALIZAR ASISTENCIA ================= */
    public function actualizar(Request $request, $grupo, $fecha)
    {
        foreach ($request->estatus as $id => $estatus) {
            Asistencia::where('id', $id)
                ->update([
                    'estatus' => $estatus
                ]);
        }

        return back()->with('success', 'Asistencia actualizada correctamente');
    }

    /* ================= RANGO DE FECHAS ================= */
    public function rango(Request $request, $id)
    {
        $grupo = Grupo::findOrFail($id);

        $query = Asistencia::join('alumnos', 'asistencias.alumno_id', '=', 'alumnos.id')
            ->where('alumnos.grupo_id', $id);

        if ($request->filled('desde') && $request->filled('hasta')) {
            $query->whereBetween('asistencias.fecha', [
                $request->desde,
                $request->hasta
            ]);
        }

        $fechas = $query->select('asistencias.fecha')
            ->distinct()
            ->orderByDesc('asistencias.fecha')
            ->get();

        return view('rango', compact('grupo', 'fechas'));
    }

    public function eliminarLista($grupo, $fecha)
{
    $alumnos = \App\Models\Alumno::where(
        'grupo_id',
        $grupo
    )->pluck('id');

    \App\Models\Asistencia::whereIn(
        'alumno_id',
        $alumnos
    )
    ->where(
        'fecha',
        $fecha
    )
    ->delete();

    return redirect()
        ->route('grupo.historial', $grupo)
        ->with(
            'success',
            'Lista eliminada correctamente'
        );
}
}