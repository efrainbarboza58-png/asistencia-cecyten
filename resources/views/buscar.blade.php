<!DOCTYPE html>
<html>

<head>
<title>Buscar alumnos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<a href="/" class="btn btn-secondary">Volver</a>

<h3>Resultados de búsqueda: "{{ $q }}"</h3>

<table class="table table-bordered mt-3">

<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Sexo</th>
</tr>
</thead>

<tbody>

@foreach($alumnos as $a)

<tr>
<td>{{ $a->id }}</td>
<td>{{ $a->apellido_paterno }} {{ $a->apellido_materno }} {{ $a->nombre }}</td>
<td>{{ $a->sexo }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</body>
</html>