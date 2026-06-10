<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Grupo {{ $grupo->nombre }}</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.presente{
    background:#198754;
    color:white;
}

.retardo{
    background:#ffc107;
}

.ausente{
    background:#dc3545;
    color:white;
}

</style>

</head>

<body>

<div class="container mt-4">

<!-- BOTÓN VOLVER -->
<a href="/"
class="btn btn-secondary mb-3">
← Volver al Dashboard
</a>

<h1>Grupo {{ $grupo->nombre }}</h1>

<h5>
Total: {{ $grupo->alumnos->count() }} alumnos
</h5>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<!-- FORMULARIO DE ASISTENCIA -->
<form action="{{ route('asistencia.guardar') }}" method="POST">
@csrf

<div class="row mb-3">

    <div class="col-md-4">
        <label>Fecha</label>
        <input type="date"
               name="fecha"
               class="form-control"
               max="{{ date('Y-m-d') }}"
               value="{{ date('Y-m-d') }}"
               required>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-success w-100">
            Confirmar Asistencia
        </button>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <a href="{{ route('grupo.historial',$grupo->id) }}"
           class="btn btn-primary w-100">
            Ver Historial
        </a>
    </div>

</div>

<table class="table table-bordered">

<thead>
<tr>
    <th>ID</th>
    <th>Alumno</th>
    <th>Sexo</th>
    <th>Acciones</th>
    <th>Asistencia</th>
</tr>
</thead>

<tbody>

@foreach($grupo->alumnos->sortBy('apellido_paterno') as $alumno)

<tr>

    <td>{{ $alumno->id }}</td>

    <td>
        {{ $alumno->apellido_paterno }}
        {{ $alumno->apellido_materno }}
        {{ $alumno->nombre }}
    </td>

    <td>{{ $alumno->sexo }}</td>

    <!-- ELIMINAR ALUMNO (SIN FORMULARIO ANIDADO) -->
    <td>
        <a href="{{ route('alumno.eliminar',$alumno->id) }}"
           class="btn btn-danger btn-sm"
           onclick="return confirm('¿Eliminar alumno?')">
            Eliminar
        </a>
    </td>

    <!-- ASISTENCIA -->
    <td>
        <select name="estatus[{{ $alumno->id }}]"
                class="form-select">

            <option value="Presente">Presente</option>
            <option value="Retardo">Retardo</option>
            <option value="Ausente">Ausente</option>

        </select>
    </td>

</tr>

@endforeach

</tbody>

</table>

</form>

</div>

</body>
</html>