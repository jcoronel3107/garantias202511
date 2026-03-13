	@extends( "layouts.plantilla" )

	@section( "cabeza" )


	@endsection

	@section( "cuerpo" )
		<h1 class="mt-5 shadow p-3 mb-5 bg-white rounded text-danger">Registro Información de Polizas</h1>
		@can('create polizas')
		
			@if(count($errors)>0)
				@foreach($errors->all() as $error)
					<div class="alert alert-danger" role="alert">{{$error}}</div>
				@endforeach
			@endif
			<form method="post" action="/poliza">
				<div class="form-row">
					{{csrf_field()}}
					<div class="form-group input-group col-md-6 col-sm-12">
						<div class="input-group-prepend">
								<span class="input-group-text">Es Renovacion?</span>
						</div>		
						<select class="form-control" required="" onchange="habilitar(this.value);" id="qrenov" name="qrenov">
							<option value="" >Seleccione...</option>
							<option value="1">SI</option>
							<option value="2">NO</option>
						</select>
					
					</div>
				</div>
				<div class="form-row">
					<div class="form-group input-group  col-md-6 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Codigo_Poliza</span>
						</div>
						<input type="text" required="" maxlength="50" name="Codigo_Poliza" id="Codigo_Poliza" placeholder="Digite el Codigo de la poliza" class="form-control">
						<div class="input-group-append" id="BtnConsulta">
								<button type="button"><i class="fas fa-search"></i></button>
						</div>
					</div>
					
					<div class="form-group input-group  col-md-6 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Tipo_Poliza</span>
						</div>
						<select class="form-control" required="" name="Tipo_Poliza" id="Tipo_Poliza">
							<option value="">Seleccione...</option>
							<option>Buen Uso Anticipo</option>
							<option>Fiel_Cumplimiento</option>
						</select>
					</div>
					
				</div>	
				<div class="form-row">
					<div id="rowrenov" class="form-group input-group col-md-6 col-sm-12">
						<div class="input-group-prepend ">
								<span class="input-group-text"># Renovacion</span>
						</div>
						<select  class="form-control" id="Renovacion" name="Renovacion">
							<option value="">Seleccione...</option>
							<option>0</option>
							<option>1</option>
							<option>2</option>
							<option>3</option>
							<option>4</option>
                            <option>5</option>
                            <option>6</option>
                            <option>7</option>
                            <option>8</option>
							<option>9</option>
							<option>10</option>
							<option>11</option>
							<option>12</option>
							<option>13</option>
							 <option>14</option>
                            <option>15</option>
							<option>16</option>
							<option>17</option>
							<option>18</option>
							<option>19</option>
							<option>20</option>
						</select>
					</div>	
				</div>
				
				
				<div class="form-row">
					<div class="form-group input-group col-md-12 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Contrato para Asociar</span>
						</div>
						<select class="form-control" required=""  name="contrato_id" id="contrato_id">
						<option value=""></option>
							@foreach($contratos as $contrato)
								<option value="{{$contrato->id}}">{{$contrato->Nombre_Contrato}}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group input-group  col-md-6 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Valor_Poliza</span>
						</div>
						<input type="number" required="" step="0.01" name="Valor_Poliza" id="Valor_Poliza" placeholder="Digite el Valor de la Poliza" class="form-control">
					</div>
					<div class="form-group input-group  col-md-6 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Aseguradora</span>
						</div>
						<select class="form-control selectpicker" name="Aseguradora" id="Aseguradora" data-live-search="true" required="">
							<option value=""></option>
							@foreach($aseguradoras as $aseguradora)
								<option value="{{$aseguradora->id}}">{{$aseguradora->Razon_Social}}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group input-group  col-md-6 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Plazo</span>
						</div>
						<input type="number" required="" name="Plazo" id="Plazo" placeholder="Digite el plazo de la poliza en dias" class="form-control">
					</div>
					
					<div class="form-group input-group col-md-6 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Vigencia_Desde</span>
						</div>
						<input type="date" required="" name="Vigencia_Desde" id="Vigencia_Desde" class="form-control" placeholder="Digite Fecha de emision Poliza">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group input-group col-lg-12 col-md-12 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Observaciones</span>
						</div>
						<textarea type="text" maxlength="500" rows="2" spellcheck="true" name="observaciones" id="observaciones" class="form-control"></textarea>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group input-group col-md-3 col-sm-12">
						<div class="input-group-prepend">
							<span class="input-group-text">Estado</span>
						</div>
						<input type="text" disabled name="Estado" id="Estado" class="form-control" value="Activa">
					</div>
					
				</div>
				<div class="form-group">
					<button type="submit" name="Enviar" value="Enviar" class="btn btn-success">Registrar</button>
					<a class="btn btn btn-primary" role="button"
						href="{{ route('poliza.index')}}">Cancelar
					</a>
					<button type="reset" name="Borrar" value="Borrar" class="btn btn-danger">Borrar Formulario</button>
				</div> {{-- Div Botones --}}
			</form>

			
		@else
  			<p>Lo sentimos, No Tienes Permisos de Creación.</p>
		@endcan
		 @push('scripts')
    		<script type="text/javascript">
    			$.ajaxSetup({
        		  headers: {
          			  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          			}
        		});
    			$(document).ready(function(){
    				document.getElementById("BtnConsulta").hidden=true;
					$('#BtnConsulta').click(function(){
						objPoliza = $('#Codigo_Poliza').val();
						
						ConsultaInfo('/'+objPoliza);
						ConsultaNumRenovacion('/'+objPoliza);
               		 });
    			});

    			function habilitar(value){		
					if(value=="1" || value==true)
					{
						$('#Renovacion').prop('required',true);
						document.getElementById("Renovacion").value="";
						document.getElementById("BtnConsulta").hidden=false;
					}
					else if(value=="2" || value==false)
					{	
						document.getElementById("BtnConsulta").hidden=true;
						document.getElementById("Renovacion").value=0;
						document.getElementById("Renovacion").select=0;
						$('#Renovacion').prop('required',false);
						
						document.getElementById("Tipo_Poliza").disabled=false;
						document.getElementById("Renovacion").disabled=false;
						document.getElementById("contrato_id").disabled=false;
					};
				};

                function ConsultaInfo(accion){
                  //we will send data and recive data fom our Controller
		            id = $('#Codigo_Poliza').val()
		            var select = ''
		            $.ajax({
		            	type: 'GET',
		            	url:'/polizas/'+ id,
						dataType: "json",
		               	success:  function (data) {
							if(data)
							{
								for (var i = 0; i < data.length; i++)
								{
									select = data[i];
									$('#Tipo_Poliza').val(select.Tipo_Poliza);
									$('#contrato_id').val(select.contrato_id);
									$('#Aseguradora').val(select.aseguradora_id);
									$('#Valor_Poliza').val(select.Valor_Poliza);
								}
							}
							else
							{
								alert( "No Records" );
							}
		               },
		               // código a ejecutar si la petición falla;
						// son pasados como argumentos a la función
						// el objeto de la petición en crudo y código de estatus de la petición
						error : function(xhr, status) {
							alert('Disculpe, existió un problema');
						},
	            	})
					.done(function(data) {
						if(data)
							{
								document.getElementById("Tipo_Poliza").disabled=true;
								document.getElementById("contrato_id").disabled=true;
								document.getElementById("Aseguradora").disabled=true;
								document.getElementById("Valor_Poliza").disabled=true;
								alert( "SQLSuccess" );
							}
							else
							{
								alert( "No Records" );
							}
  					})
					  
					
            	};

            	function ConsultaNumRenovacion(accion){
                  //we will send data and recive data fom our AjaxController
		            id = $('#Codigo_Poliza').val();
		            var select='';
		            $.ajax({
		            	type: 'GET',
		            	url:'/renovacion/'+ id,
						dataType: "json",
		                success:  function (data) {
							if(data)
							{
								document.getElementById("Renovacion").disabled=true;
								document.getElementById("Renovacion").hidden=true;
								$('<input/>').attr({type:'number',id:'Renovacion',name:'Renovacion'}).appendTo('#rowrenov');
							}
							else
							{
								alert( "No Records" );
							}							
		               },
		                // código a ejecutar si la petición falla;
						// son pasados como argumentos a la función
						// el objeto de la petición en crudo y código de estatus de la petición
						error : function(xhr, status) {
							alert('Disculpe, existió un problema');
						},
	            	})
					.done(function(data) {
						if(data)
							{
								let valores = Object.values(data);
								for(let i=0; i< valores.length; i++){
								console.log(valores[i]);
								}
							}
							else
							{
								alert( "No Records" );
							}	
  					})
            	};
    		</script>
    	 @endpush('scripts')
		

@endsection @section( "piepagina" ) @endsection