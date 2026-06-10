<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Sistema Asistencia Cecyten</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
}

.header{
    background:#198754;
    color:white;
    padding:18px;
    border-radius:10px;
    text-align:center;
}

.card-grupo{
    border:none;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
    transition:.2s;
}

.card-grupo:hover{
    transform:scale(1.03);
}

.btn-cecyten{
    background:#198754;
    color:white;
}

.btn-cecyten:hover{
    background:#146c43;
    color:white;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="header">
    <h2>📚 Sistema de Asistencia Cecyten</h2>
</div>

@if(session('success'))
<div class="alert alert-success mt-3">
    {{ session('success') }}
</div>
@endif

{{-- FORMULARIO ALUMNO --}}
<div class="card mt-4 p-3">

<h4>Registrar Alumno</h4>

<form action="{{ route('alumnos.store') }}" method="POST">

@csrf

<div class="row">

<div class="col-md-3">
<input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
</div>

<div class="col-md-3">
<input type="text" name="apellido_paterno" class="form-control" placeholder="Apellido Paterno" required>
</div>

<div class="col-md-3">
<input type="text" name="apellido_materno" class="form-control" placeholder="Apellido Materno" required>
</div>

<div class="col-md-3">
<input type="text" name="curp" class="form-control" placeholder="CURP" maxlength="18" required>
</div>

</div>

<div class="row mt-3">

<div class="col-md-6">

<select name="grupo_id" class="form-control" required>

<option value="">Seleccionar Grupo</option>

@forelse($grupos as $grupo)
    <option value="{{ $grupo->id }}">
        {{ $grupo->nombre }}
    </option>
@empty
    <option disabled>No hay grupos registrados</option>
@endforelse

</select>

</div>

<div class="col-md-6">
<button class="btn btn-cecyten w-100">
Agregar Alumno
</button>
</div>

</div>

</form>

</div>

{{-- GRUPOS --}}
<div class="row mt-4">

@forelse($grupos as $grupo)

<div class="col-md-3 mb-3">

<div class="card card-grupo p-3 text-center">

<h3>{{ $grupo->nombre }}</h3>

<p>
Alumnos: {{ $grupo->alumnos->count() }}
</p>

<a href="{{ route('grupo.show',$grupo->id) }}"
class="btn btn-cecyten">

Abrir Grupo

</a>

</div>

</div>

@empty

<div class="col-12">
<div class="alert alert-warning text-center">
No hay grupos en la base de datos
</div>
</div>

@endforelse

</div>

</div>

</body>
</html>