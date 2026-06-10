<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Historial</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<a href="{{ route('grupo.show',$grupo->id) }}"
class="btn btn-secondary mb-3">

← Regresar al Grupo

</a>

<h2>

Historial de Asistencias

Grupo {{ $grupo->nombre }}

</h2>

<table class="table table-bordered">

<thead>

<tr>

<th>Fecha</th>

<th>Acción</th>

</tr>

</thead>

<tbody>

@foreach($fechas as $f)

<tr>

<td>

{{ $f->fecha }}

</td>

<td>

<a href="{{ route('grupo.fecha',[$grupo->id,$f->fecha]) }}"
class="btn btn-primary">

Ver Lista

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</body>
</html>