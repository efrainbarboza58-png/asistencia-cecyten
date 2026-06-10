<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Asistencia</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<a href="{{ route('grupo.historial',$grupo->id) }}"
class="btn btn-secondary mb-3">

← Regresar

</a>

<h2>

Grupo {{ $grupo->nombre }}

</h2>

<h4>

Fecha: {{ $fecha }}

</h4>
<form
action="{{ route('asistencia.eliminarLista',[$grupo->id,$fecha]) }}"
method="POST"
class="mb-3"
onsubmit="return confirm('¿Eliminar toda la lista?')">

@csrf
@method('DELETE')

<button
class="btn btn-danger">

Eliminar Lista Completa

</button>

</form>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<form action="{{ route('asistencia.actualizar',[$grupo->id,$fecha]) }}"
method="POST">

@csrf

<table class="table table-bordered">

<thead>

<tr>

<th>Alumno</th>

<th>Estatus</th>

</tr>

</thead>

<tbody>

@foreach($asistencias as $a)

<tr>

<td>

{{ $a->apellido_paterno }}

{{ $a->apellido_materno }}

{{ $a->nombre }}

</td>

<td>

<select
name="estatus[{{ $a->id }}]"
class="form-select">

<option value="Presente"
{{ $a->estatus=='Presente' ? 'selected':'' }}>
Presente
</option>

<option value="Retardo"
{{ $a->estatus=='Retardo' ? 'selected':'' }}>
Retardo
</option>

<option value="Ausente"
{{ $a->estatus=='Ausente' ? 'selected':'' }}>
Ausente
</option>

</select>

</td>

</tr>

@endforeach

</tbody>

</table>

<button class="btn btn-success">

Actualizar Asistencia

</button>

</form>

</div>

</body>
</html>