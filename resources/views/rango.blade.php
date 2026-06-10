<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Rango de Fechas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
}

.card-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="container mt-4">

<a href="{{ route('grupo.show',$grupo->id) }}"
class="btn btn-secondary mb-3">

Volver

</a>

<h2>Grupo {{ $grupo->nombre }}</h2>

<div class="card-box mt-3">

<form method="GET"
action="{{ route('grupo.rango',$grupo->id) }}">

<div class="row">

<div class="col-md-5">
<label>Desde</label>
<input type="date"
name="desde"
class="form-control"
value="{{ request('desde') }}">
</div>

<div class="col-md-5">
<label>Hasta</label>
<input type="date"
name="hasta"
class="form-control"
value="{{ request('hasta') }}">
</div>

<div class="col-md-2 d-flex align-items-end">
<button class="btn btn-primary w-100">
Buscar
</button>
</div>

</div>

</form>

</div>

<div class="mt-4">

<h4>Resultados</h4>

<table class="table table-bordered mt-3">

<thead>
<tr>
<th>Fecha</th>
<th>Acción</th>
</tr>
</thead>

<tbody>

@forelse($fechas as $fecha)

<tr>
<td>{{ $fecha->fecha }}</td>

<td>
<a href="{{ route('grupo.fecha',[$grupo->id,$fecha->fecha]) }}"
class="btn btn-success btn-sm">

Ver

</a>
</td>
</tr>

@empty

<tr>
<td colspan="2" class="text-center">
No hay registros en este rango
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</body>
</html>