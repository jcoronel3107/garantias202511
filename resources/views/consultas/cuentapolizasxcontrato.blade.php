	@extends( "layouts.plantilla" )

	@section( "cabeza" )


	@endsection

	@section( "cuerpo" )
		<h1 class="mt-5 shadow p-3 mb-5 bg-white rounded text-danger">Consulta Cantidad Polizas x Contrato</h1>
		<ul class="nav justify-content-end">
		  <li class="nav-item">
		  	  <a class="btn btn-outline-primary" href="/consultas/">Regresar</a>
		      <a class="btn btn-outline-success" href="/polizas10/export10/">Exporta Excel</a> 

		    </li>
		</ul>

		<hr style="border:2px;">
		<form method="get" action="/consult/polizas10/" autocomplete="off" role="search" >
			<div class="form-group col-12">
				<div class="input-group "> {{csrf_field()}}
					<input type="text" class="form-control" value="{{$query}}" name="searchText" placeholder="Buscar x Contrato..." >
					<span class="input-group-append">
						<button type="submit" class="btn btn-primary">Buscar</button>
					</span>
				</div>

			</div>
		</form>
		<table name="resultados" id="resultados" class="table table-hover table-responsive table_condensed">
			<li>Cant de Polizas registradas por Contrato </li>
			<thead>
				<tr class="table-primary">
					
					<td>Cant_polizas</td>
					<td>codigo Contrato</td>
					<td>NombreContrato</td>
					<td>Administrador</td>
					<td>Codigo_poliza</td>
					<td>Estado</td>
					<td>Tipo_Poliza</td>
					<td>Afianzado_id</td>
					<td>Afianzado</td>
					
			</thead>
			<tbody>
				
				@foreach($polizas as $poliza)
				
				
				<tr>
					<td>{{$poliza->cant_Polizas}}</td>
					<td>{{$poliza->Codigo_Contrato}}</td>
					<td>USD${{$poliza->Nombre_Contrato}}</td>
					<td>{{$poliza->administrador}}</td>
					<td>{{$poliza->Codigo_Poliza}}</td>
					<td>{{$poliza->Estado}}</td>
					<td>{{$poliza->Tipo_Poliza}}</td>
					<td>{{$poliza->Afianzado_id}}</td>
					<td>{{$poliza->afianzado}}</td>
					
					

				</tr>
				
				@endforeach
				</tr>
			</tbody>
			</table>
			{{ $polizas -> appends(['searchText' => $query]) -> links() }}
@endsection
@section( "piepagina" ) @endsection