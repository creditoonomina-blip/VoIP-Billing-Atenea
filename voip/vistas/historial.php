 <section class="tabs-section">
	<div class="tabs-section-nav tabs-section-nav-icons">
		<div class="tbl">
			<ul class="nav" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" href="#tabs-1-tab-1" role="tab" data-toggle="tab" aria-expanded="true">
						<span class="nav-link-in">
							<i class="fa fa-history"></i>
							Historial de Pagos y Recargas
						</span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-2" role="tab" data-toggle="tab" aria-expanded="false">
						<span class="nav-link-in">
							<span class="fa fa-battery-three-quarters"></span>
							Solicitud de Recargas
						</span>
					</a>
				</li>
			</ul>
		</div>
	</div><!--.tabs-section-nav-->

	<div class="tab-content">
		<div role="tabpanel" class="tab-pane fade active in" id="tabs-1-tab-1" aria-expanded="true"><!-- Inicio Tab1 -->
			<div clas="container-fluid">
				<form action="?historial" method="post">
					<div class="row">
						<div class="col-md-5">
							<div class="form-group">
								<small class="text-center">Desde</small>
								<div class="input-group date">
									<input id="dateDesde" value="<?= $this->desde ?>" class="form-control" type="text" name="desde">
									<!--<span class="input-group-addon">
										<i class="font-icon font-icon-calend"></i>
									</span>-->
								</div>
							</div>
						</div>
						<div class="col-md-5">
							<div class="form-group">
								<small class="text-center">Hasta</small>
								<div class="input-group date">
									<input id="dateHasta" value="<?= $this->hasta ?>" class="form-control" type="text" name="hasta">
									<!--<span class="input-group-addon">
										<i class="font-icon font-icon-calend"></i>
									</span>-->
								</div>
							</div>
						</div>
						<div class="col-md-2 text-center" style="padding-top: 25px">
							<button class="btn btn-success" type="submit"> Aplicar </button>
						</div>
					</div>
				</form><br>

				<?php if( !$this->sessionGet('id_grupo') == 4 ): ?>

					<form id="servicios">
						<div class="col-md-2">
							<div class="checkbox-bird green">
								<input class="check-service" name="voip" id="check-voip" checked="" type="checkbox">
								<label for="check-voip">VoIP</label>
							</div>
						</div>
						<div class="col-md-2">
							<div class="checkbox-bird orange">
								<input class="check-service" name="relectronicas" id="check-elect" checked="" type="checkbox">
								<label for="check-elect">Giros</label>
							</div>
						</div>
						<div class="col-md-2">
							<div class="checkbox-bird red">
								<input class="check-service" name="giros" id="check-giros" checked="" type="checkbox">
								<label for="check-giros">Rec. Electronicas</label>
							</div>
						</div>
					</form>

				<?php endif ?>


					<br><br>


					<table class="table table-striped" cellspacing="0" width="100%" id="datatable-historial" data-url="?ajax_historial&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&userpre=<?php echo $this->sessionGet("id"); ?>">
						<thead>
							<tr>
								<th>Monto Recarga</th>
								<th>Credito</th>
								<th>Pagos Realizados</th>
								<th>Tipo de Servicio</th>
								<th>Fecha</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>	


			</div>
		</div><!-- Fin Tab1 -->
		<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-2" aria-expanded="false"><!-- Inicio Solicitud de Recargas -->


			<div class="row"><br>
			<form action="?historial" id="formCredito" method="post">

				<div class="col-md-12">
					<div class="col-md-12 text-center">
									
										<div class="checkbox-detailed">
											<input value="voip" name="tipo_pago" id="check-det-1" checked="" type="radio">
											<label for="check-det-1">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">VoIP</span>
													Comprar saldo
												</span>
											</span>
											</label>
										</div>
										<div class="checkbox-detailed">
											<input value="recargas" name="tipo_pago" id="check-det-2" type="radio">
											<label for="check-det-2">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Recargas</span>
													Comprar saldo
												</span>
											</span>
											</label>
										</div>

										<div class="checkbox-detailed">
											<input value="giros" name="tipo_pago" id="check-det-3" type="radio">
											<label for="check-det-3">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Giros</span>
													Pagar <b>Giros</b>
												</span>
											</span>
											</label>
										</div>

								</div>
				</div>
				
				<div class="col-lg-1"></div>
					<div class="col-lg-4">
						<fieldset id="error-group" class="form-group">
							<label class="form-label semibold" for="exampleInput">Monto de la Recarga</label>
							<div class="form-control-wrapper">
								<input class="form-control" name="solRec" id="montoRec" placeholder="50.000" type="text" required>
							</div>
							<small class="text-muted">Escriba el monto de la recarga que desea solicitar</small>
						</fieldset>

					</div>
					<div class="col-lg-3">

					<label class="form-label semibold" for="exampleInput">Tipo de Recarga</label>
						<div class="radio">
							<input name="optionsRadios" id="radio-1" onclick="changeBtn(1);" value="contado" type="radio">
							<label for="radio-1"><img width="90%" src="img/epay.png" /></label>
						</div>
						<div class="radio">
							<input name="optionsRadios" id="radio-2" onclick="changeBtn(2);" value="credito" type="radio">
							<label for="radio-2">Credito</label>
						</div>
					</div>
				</form>
				<div class="col-lg-4 text-left"> <br><br> <button onClick="pagar()" disabled="disabled" class="btn btn-primary" id="botonPagar" value="Solicitar Saldo">Seleccione forma de pago</button> </div>
			</div>
		

		</div><!-- Fin Solicitud de recargas -->
	</div><!--.tab-content-->
</section>



<?php
	
	$merchantId = PAYU_MERCHANT_ID;
	$accountId = PAYU_ACCOUNT_ID;

	$referenceCode = time();
	$description = "Compra de saldo SomosClick";
	$tax = "0";
	$taxReturnBase = "0";
	$currency = "COP";
	$buyerEmail = $this->sessionGet('correo');
	$payerFullName = $this->sessionGet('nombre');


//<form method="post" id="formPayu"  action="https://checkout.payulatam.com/ppp-web-gateway-payu/">
?>
  
<form method="post" id="formPayu"  action="https://checkout.payulatam.com/ppp-web-gateway-payu">
	<input name="merchantId"    type="hidden"  value="<?=$merchantId;?>"   >
	<input name="accountId"     type="hidden"  value="<?=$accountId;?>" >
	<input name="description"   type="hidden"  value="<?=$description;?>"  >
	<input name="tax"           type="hidden"  value="<?=$tax;?>"  >
	<input name="taxReturnBase" type="hidden"  value="<?=$taxReturnBase;?>" >
	<input name="currency"      type="hidden"  value="<?=$currency;?>" >
	<input name="buyerEmail"    type="hidden"  value="<?=$buyerEmail;?>" >
	<input name="payerFullName"    type="hidden"  value="<?=$payerFullName;?>" >
	<input name="responseUrl"   type="hidden"  value="https://atenea.somosclick.com.co/voip/?payu_res" >
	<input name="confirmationUrl" type="hidden"  value="https://atenea.somosclick.com.co/voip/?payu_confirm" >
	
	<input name="referenceCode" type="hidden"  value="<?=$referenceCode;?>" >
	<input name="amount"        type="hidden"  value="" id="payu_ammount"   >
	<input name="signature"     type="hidden"  value="" id="payu_signature">
</form>


<script type="text/javascript">
	var modoPago=0;

	function loadSign(monto){
 
		$("#payu_ammount").val(monto);
		var tipoP = $('input[name=tipo_pago]:checked').val();

		$.get("?generateSignature&tipo_pago="+tipoP+"&monto="+monto+"&ref=<?=$referenceCode;?>",function(data){
			$("#payu_signature").val(data);
			if(data != "" && data != undefined && data != 'null'){
				$("#formPayu").submit();
			}else{
				alert("error.0");
			}
		});
	}

	function changeBtn(mPago){
		modoPago = mPago;
		$("#botonPagar").removeAttr('disabled');
		if(mPago == 1){
			$("#botonPagar").text('Realizar Pago');
		}else if(mPago==2){
			$("#botonPagar").text('Solicitar Credito');
		}
	}

	function pagar(){
		var monto = $("#montoRec").val();
		if(monto<30000){
			$('#error-group').addClass('form-group-error');
			$('.form-control-wrapper').append("<div class=\"form-tooltip-error sm\">La recarga min es de 30.000$</div>");
			$("#montoRec").focus();
			return false;
		}
		if(monto==0 || monto ==""){
			$('#error-group').addClass('form-group-error');
			$("#montoRec").focus();
			return false;
		}
		if(modoPago == 1){
			loadSign(monto);
		}else if(modoPago==2){
			$("#formCredito").submit();
		}else{
			alert("Seleccione un metodo de pago");
		}
	}

</script>
