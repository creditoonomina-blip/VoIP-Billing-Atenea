<script> 
	var mTime;
	var filtro ="";
		function reqListener () {
		  	var d = this.responseText;
		  	if(d.trim() == "0"){
		  		d = "&nbsp; No hay llamadas activas";
		  	}
		    document.getElementById("x").innerHTML = d;	
		    clearTimeout(mTime);
		    mTime = setTimeout('call(2)',750);
		    console.log("setted:");
		}

		function call(id){
			
				var oReq = new XMLHttpRequest();
				oReq.addEventListener("load", reqListener);

				<?php if(!isset($this->params))$this->params="";?>

				oReq.open("GET", "liveCalls.php?"<?php echo '+"'.$this->params.'"'; ?>+"&filtro="+encodeURIComponent(filtro));
				oReq.send();
				clearTimeout(mTime);
			    mTime = setTimeout('call(1)',3000);

		}
		call(0);

		function hangup(v){
				var oReq = new XMLHttpRequest();
				oReq.open("GET", "hangup.php?colgar="+v);
				oReq.send();
		}

		
		function clearFilter(){
			console.log("A");

			document.getElementById("aplicado").innerHTML = "";
			filtro = "";
		}
		function aply(){
			 filtro = document.getElementById("filt").value;
			 document.getElementById("aplicado").innerHTML = '<span onclick="clearFilter();" class="label label-success"> <i class="fa fa-times"></i> '+$("#filt").val()+'</span>';
		}

		function aply2(param){
			 filtro = "#"+param;
			 document.getElementById("aplicado").innerHTML = '<span onclick="clearFilter();" class="label label-success"> <i class="fa fa-times"></i> '+$("#filt").val()+'</span>';
			 document.getElementById("filt").value="#"+param;
		}
	</script>


	<section class="box-typical">
				<br>
				<header class="box-typical-header">
				</header>
				<div class="box-typical-body">
					<div class="table-responsive">
						<div align="center">
							<div class="col-md-6 text-right" id="aplicado">
							</div>
							<div class="col-md-6 text-right">
								<div class="col-md-2"></div>
								<div class="col-md-7 text-right">
									<div class="input-group">
										<div class="input-group-addon">
											<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
										</div>
										<input class="form-control" placeholder="Filtro.." type="text" id="filt" onkeyup="if (event.keyCode == 13) aply();">
									</div>
								</div>
								<div class="col-md-3 text-left">
									<button class="btn btn-success-outline" onclick="aply()">Aplicar</button>
								</div>
							</div>
						</div>
					
					</div>

								<div id="x">
									<br><br><div class="center" align="center"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><br>Cargando..</div>
								</div>

					</div>
				</div>
			</section>


