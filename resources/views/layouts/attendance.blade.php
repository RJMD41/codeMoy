@extends('layouts.app')

@section('content')
		<section>
		<div class="container">
		<table class="tabla">
		<h3> Lista de asistencia / EnerGym </h3>
		<thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Estado</th>
            <th>Asistencias</th>
            <th>Días restantes</th>
            <th>  Accion</th>
        </tr>
		</thead>
		<tbody>
			<tr>
				<td> 000001</td>
				<td> Moises Rojas</td>
				<td> 01/02/2026</td>
				<td> 01/03/2026</td>
				<td> Activo </td>
				<td> 20</td>
				<td> 10</td>
				<td>  <a href="">Registrar</a> </td>
			</tr>
		</tbody>
	</table>
	</div>	
		</section>
		
@endsection