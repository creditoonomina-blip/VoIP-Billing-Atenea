<section class="box-typical">
	<br>
	<div class="box-typical-body">
		<div class="">
				<div align="center">
					<div class="col-md-6 text-right">
						<div class="col-md-4">
							<div class="input-group">
								<div class="input-group-addon">
									<span class="glyphicon glyphicon-sort-by-order" aria-hidden="true"></span>
								</div>
								<select id="filasFilter" class="form-control" onChange="changeLimit();">
									<option value="10">10</option>
									<option value="25">25</option>
									<option value="50" selected="selected">50</option>
									<option value="100">100</option>
									<option value="250">250</option>
									<option value="500">500</option>
								</select>
							</div>
						</div>
						<div class="col-md-3">
								<button class="btn btn-primary-outline" onclick="clearLog();"><i class="glyphicon glyphicon-erase"></i> Limpiar</button>
						</div>
						<div class="col-md-3">
								<button class="btn btn-warning-outline" onclick="startStop(this);"><i class="glyphicon glyphicon-pause"></i> Pausar</button>
						</div>
					</div>
					<div class="col-md-6 text-right">
						<div class="col-md-4" id="aplicado"></div>
						<div class="col-md-5 text-right">
							<div class="input-group">
								<div class="input-group-addon">
									<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
								</div>
								<input class="form-control" placeholder="Filtro.." type="text" id="filt" onkeyup="if (event.keyCode == 13) aply();">
							</div>
						</div>
						<div class="col-md-2 text-left">
							<button class="btn btn-success-outline" onclick="aply()"><i class="glyphicon glyphicon-ok"></i> Aplicar</button>
						</div>
					</div>
				</div><br>


		</div>
<br>

		<style type="text/css">
			.xx tr{line-height: 8px;min-height: 8px;height: 8px;border:none;}
			.xx tr:hover{color:#3e3e3e;font-weight: bold;}
			.xx td{line-height: 8px;min-height: 8px;height: 8px;border:none;}

			.Rfiltrado {
				display:none;
			}

		</style>
		<table class="xx table" id="monTable">
			<thead>
				<th>Numero</th>
				<th>Cuenta</th>
				<th>Hora</th>
			</thead>

			<tbody>
				<tr class="trMon">
					<td></td>
					<td></td>
					<td></td>
					<td></td>
				</tr>

			<tr class="trMon0">
				<td colspan="3" align="center">
					<div class="center" align="center"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>Cargando..</div>
				</td>
			</tr>

			</tbody>
				

		</table>
		<br><br>
		</div>
	</div>
</section>



<script type="text/javascript">
	var TextFilter = "";
	var filtroAplicado = false;
	var theTimer;
	var running = true;

function trMonitor(id){
	$("#rw1"+id).toggle("");
}

function reomveFilter(){
		$(".trMon").show("slow");
		$("#aplicado").html('');
		filtroAplicado = false;
}

function clearLog(){
	$('.trMon').remove();
	$('.trMon0').remove();
}

function startStop(that){

	if(running){
		$(that).html('<i class="glyphicon glyphicon-play"></i> Reanudar');
		$(that).removeClass('btn-warning-outline');
		$(that).addClass('btn-success-outline');
		running = false;	
	}else{
		$(that).html('<i class="glyphicon glyphicon-pause"></i> Pausar');
		$(that).removeClass('btn-success-outline');
		$(that).addClass('btn-warning-outline');
		running = true;
		loadLog();
	}

}

function changeLimit(){

	var logLimit = document.getElementById("filasFilter").value;//51;
	console.log($('.trMon').length);

	for (var i = $('.trMon').length - 1; i >= logLimit; i--) {
		console.log(i);
		$('.trMon:eq('+(i)+')').remove();
		$('.trMon0:eq('+(i)+')').remove();
	}

}


function aply(){
	console.log("filtrar");

	$(".Rfiltrado").removeClass("Rfiltrado");
	if($("#filt").val()!=""){
		$("#aplicado").html('<span onclick="reomveFilter();" class="label label-success"> <i class="fa fa-times"></i> '+$("#filt").val()+'</span>');
		filtroAplicado = true;
		TextFilter = $("#filt").val().toLowerCase();
		console.log("Filtrar:"+TextFilter);

		$.each($(".trMon"), function( i, val ) {
			var nro = $(val).children("td:eq(0)").text().trim();
			var usr = $(val).children("td:eq(1)").text().trim();
			console.log(nro+" - "+usr);
			if(nro.toLowerCase().indexOf(TextFilter)==-1 && usr.toLowerCase().indexOf(TextFilter)==-1){
				$(val).hide("slow");
			}else{
				$(val).show("slow");
			}

		});

	}else{
		$(".trMon").show("slow");
		$("#aplicado").html('');
		filtroAplicado = false;
	}
}

function initCharts(){
	var cont = 0;
	var lastId = "init";

	function loadLog(){

		if(running)$.get("?ajax_opts&log="+lastId,function(resp){
			
			if(lastId=="init"){
				$('#monTable tbody').html("");
			}

			lastId = resp.lastid;
			var filtrado = "";
			for (var i = resp.data.length - 1; i >= 0; i--) {
				
				if(resp.data[i].uniqueid != null){
					resp.data[i].uniqueid = resp.data[i].uniqueid.replace(".","");
					if (document.getElementById("registro"+resp.data[i].uniqueid)==null){
						var text = "";
						filtrado = "";
						if(filtroAplicado && resp.data[i].channel.toLowerCase().indexOf(TextFilter.toLowerCase())==-1 && resp.data[i].user.toLowerCase().indexOf(TextFilter)==-1){
							filtrado = "Rfiltrado";
							console.log("Registro Filtrado");
						}

						text += "<tr id=\"rw0"+resp.data[i].uniqueid+"\" class=\"trMon "+filtrado+"\" onClick=\"trMonitor('"+resp.data[i].uniqueid+"');\">";
						text += "<td><span id=\"icon"+resp.data[i].uniqueid+"\" class=\"\"></span> &nbsp;";
						text += ""+resp.data[i].channel+"</td>";
						text += "<td>"+resp.data[i].user+"<b> &nbsp; &nbsp; &nbsp;</b>"+resp.data[i].clid+"</span></td>";
						text += "<td>"+resp.data[i].hora+"</td>";
						text += "</tr>";			
						text += "<tr style=\"display:none;\" class=\"trMon0\" id=\"rw1"+resp.data[i].uniqueid+"\"><td style=\"line-height: 17px;\" id=\"registro"+resp.data[i].uniqueid+"\" colspan=\"3\"></td></tr>";

						var rows = $(text);

						rows.hide();
						$('#monTable tbody').html(text+$('#monTable tbody').html());
						rows.show("slow");
						$("#rw1"+resp.data[i].uniqueid).hide();

						var logLimit = document.getElementById("filasFilter").value;//51;

						if($('.trMon').length >= logLimit){
							$('.trMon:eq('+(logLimit)+')').remove();
							$('.trMon0:eq('+(logLimit)+')').remove();
						}


					}

					var callStatusIcon = "fa-circle"; 

			    	if(resp.data[i].mensaje.indexOf("CANCEL") !== -1){
			    		callStatusIcon="fa-times";
						color = "#ECECEC";
						color2 = "#6A6A6A";
					}else if(resp.data[i].mensaje.indexOf("NOANSWER") !== -1){
						callStatusIcon="fa-check";
						color = "#FFD78A";
						color2 = "#FBA300";
					}else if(resp.data[i].mensaje.indexOf("ANSWER") !== -1){
						callStatusIcon="fa-check";
						color = "#CEF6CE";
						color2 = "#00BE00";
					}else if(resp.data[i].mensaje.indexOf("CONGESTION") !== -1){
						callStatusIcon="fa-warning";
						color = "#FF9292";
						color2 = "#FF0000";
					}else if(resp.data[i].mensaje.indexOf("Llamando") !== -1){
						callStatusIcon="fa-fax";
						color = "#CED8F6";
						color2 = "#003EF6";
					}else if(resp.data[i].mensaje.indexOf("Marcando") !== -1){
						callStatusIcon="fa-fax";
						color = "#CED8F6";
						color2 = "#003EF6";
					}else if(resp.data[i].mensaje.indexOf("Entrante") !== -1){
						callStatusIcon="fa-arrow-right";
						color = "#000";
						color2 = "#000";
					}else if(resp.data[i].mensaje.indexOf("Salto") !== -1){
						callStatusIcon="fa-random";
						color = "#FFD78A";
						color2 = "#FBA300";
					}else if(resp.data[i].mensaje.indexOf("Saldo insuficiente") !== -1){
						callStatusIcon="fa-dollar";
						color = "#F6D8CE";
						color2 = "#FB5800";
					}else if(resp.data[i].mensaje.indexOf("Sin ruta") !== -1){
						callStatusIcon="fa-minus";
						color = "#F6D8CE";
						color2 = "#FB5800";
					}else if(resp.data[i].mensaje.indexOf("Usuario inactivo") !== -1){
						callStatusIcon="fa-ban";
						color = "#FF0000";
						color2 = "#FF0000";
					}else if(resp.data[i].mensaje.indexOf("CHANUNAVAIL") !== -1){
						callStatusIcon="fa-server";
						color = "#FF9292";
						color2 = "#FF0000";
					}else{
						color = "#FF9292";
						color2 = "#FF0000";
					}

					var idCallS = "#icon"+resp.data[i].uniqueid;
					
					var doc = document.getElementById("registro"+resp.data[i].uniqueid);

					$(doc).append("<span style=\"color:"+color2+"\"> <i class='fa fa-angle-right'></i><i class='fa fa-angle-right'></i>&nbsp;"+resp.data[i].mensaje+' - '+resp.data[i].proveedor+' - '+'</span><br>');
					$(idCallS).removeClass();
					$(idCallS).addClass("fa "+callStatusIcon);
					$(idCallS).css("color",color2);

				}else{}
			}

			clearTimeout(theTimer);
			theTimer = setTimeout(loadLog,750);

		}, "json" );
			
		clearTimeout(theTimer);
		theTimer = setTimeout(loadLog,750*4);
	}

	theTimer = setTimeout(loadLog,750);

}	


</script>