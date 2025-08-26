
<script type="text/javascript">
	
	function toggleadd(){
		element = document.getElementById("toggleadd");
			$("#addHidden").toggle("slow");
	}


</script>
<div class="row">
	<div class="col-md-12">
		<div class="col-md-12 asd" id="puertos" style="display:block;">

					<h3 align="center">Tarifas</h3>
					<hr>

<script>


</script>


		<center>
			<ul id="generalTab" class="nav nav-tabs ul-edit">
		        <li class="active"><a  onclick="ver_t();" href="#note-tab" data-toggle="tab">Ver mis costos</a></li>
		    </ul>  
	    </center> <br>
	
		<div id="ver_tarifas" style="display:block">			
			<div align="center">
				Buscar:<input type="text" id="prefixID" placeholder="Ej: 59">
				
				<button class="btn btn-info btn-xm" onclick="buscar();">Buscar</button>
				<br>
			</div>
		<table id="tarifas" class="table table-bordered table-striped table-condensed cf">
			<tr>
				<th>Prefijo</th>
				<th>Descripcion</th>
				<th>Precio <b style="font-size:xx-small;">Min</b></th>
				<th>Cobro</th>
				<th>Gracia</th>
			</tr>	

			<?php

			if(isset($this->Qdata) AND is_array($this->Qdata)){
				foreach ($this->Qdata as $key => $row){
					echo '<tr>
							<td>'.$row['prefix'].'</td>
							<td>'.$row['descripcion'].'</td>
							<td id="inline_precio_'.$row['Acciones'].'">'.$row['precio'].'</td>
							<td>'.($row['tarificacion'] == 1 ? 'Segundos':($row['tarificacion'] == 60 ? 'Minutos':$row['tarificacion'].' Seg')).'</td>
							<td>'.$row['periodo_gracia'].'</td>
						</tr>';
				}
			}else{
				echo '<tr>
							<td class="" colspan="4">No existen tarifas en este grupo, agregue una.</td>
	  				 </tr>';
			}

			?> 
			</table>

		</div>
		</div>
	</div>
</div>


<style type="text/css">
.editInline{
	color:#E74C3C;
}	

.editInline:hover {
    color:black;
    cursor:pointer; cursor: hand;
}


</style>
<script>

function reqListener () {

  	var res = this.responseText;
  	if(res == "Sesion expirada."){window.location = "index.php";}

  	if(res != '0' && res != 'null' && res != '1'){
  	
  		var rows = JSON.parse(res);

				

		var allTable = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th><th>Cobro</th><th>Gracia</th></tr>	";
		for (var i = rows.length - 1; i >= 0; i--) {
			rows[i].tarificacion = (rows[i].tarificacion == 1 ? 'Segundos' : (rows[i].tarificacion == 60 ? 'Minutos' : rows[i].tarificacion+' Seg'));
			
			
			allTable = allTable + "<tr><td>" + rows[i].prefix +"</td><td>" + rows[i].descripcion +"</td><td id=\"inline_precio_"+rows[i].Acciones+"\">" + rows[i].precio +"</td><td>" + rows[i].tarificacion + "</td><td>" + rows[i].periodo_gracia + "</td></tr>" ;
		};

		document.getElementById("tarifas").innerHTML = allTable;

  	}else if(res == '0'){
  		document.getElementById("tarifas").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th></tr><tr><td colspan=\"4\" align=\"center\"> No se han encontrado resultado para su busqueda... </td></tr>	";
  	}else if(res == '1'){
  		document.getElementById("tarifas").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th></tr><tr><td colspan=\"4\" align=\"center\"> La busqueda debe contenar al menos 1 numero </td></tr>	";
  	}else if(res == 'null'){
  		document.getElementById("tarifas").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th></tr><tr><td colspan=\"4\" align=\"center\"> Error en la busqueda... </td></tr>	";
  	}
    
}

function filter(dff){ 
	var oReq = new XMLHttpRequest();
		oReq.addEventListener("load", reqListener);
		oReq.open("GET", "?ajax_filtro&prefixView="+dff);
		oReq.send();
}

function buscar(){



  	document.getElementById("tarifas").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th></tr><tr><td colspan=\"4\" align=\"center\"> Cargando... </td></tr>	";
	var pref = $("#prefixID").val();

	filter(pref);

}

</script>