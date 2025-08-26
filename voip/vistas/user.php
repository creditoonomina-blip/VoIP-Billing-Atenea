
<div class="box-typical box-typical-padding">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<table class="table table-striped" cellspacing="0" width="100%" id="datatable-user" data-url="?ajax_user&tabla=true&grupo_usuario=<?php echo $this->sessionGet("id"); ?>">
					
					<thead>
						<tr>
							<th> </th>
							<th>Nombre</th>
							<th> </th>
							<th>Bal. <i class="font-icon font-icon-phone"></i></th>
							<th>Cre. <i class="font-icon font-icon-phone"></i></th>
							<th>Bal. <i class="font-icon font-icon-tablet"></i><i class="font-icon font-icon-refresh-2"></i></th>
							<th>Cre. <i class="font-icon font-icon-tablet"></i><i class="font-icon font-icon-refresh-2"></i></th>
							<th>Giros <i class="font-icon font-icon-refresh"></i></th>
							<th>Ruta <i class="fa fa-road"></i></th>
							<th>Tipo</th>
							<th>Dep. </th>
							<th>-</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>	
			</div>
		</div>
	</div>
</div>


<!-- Modal nuevo usuario -->
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-info" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-content">
      	<div class="modal-header">
      		<div class="modal-title">Información de Usuarios</div>
      	</div>
        <div class="modal-body">
		
		<div class="row">

			<div class="col-md-3 text-left">
				<div class="profile-card">
					<div class="profile-card-photo">
						<img id="info-img" src="" alt="">
					</div>
				</div>
			</div>
			<div class="col-md-9">
				
				<div class="row">

					<div class="col-md-6"><div id="info-name"></div></div>
					<div class="col-md-6"><div id="info-user"></div></div>
					
				</div>
				<div class="row"><br>
					
					<div class="col-md-6"><div id="info-mail"></div></div>
					<div class="col-md-6"><div id="info-tlf"></div></div>
					
				</div>
				<div class="row"><br>
					
					<div class="col-md-6"><div id="info-direccion"></div></div>
					<div class="col-md-3"><div id="info-departamento"></div></div>
					<div class="col-md-3"><div id="info-municipio"></div></div>
				
				</div>
				
			</div>

		</div>

		</div>
        </div>
		<div class="modal-footer">
			<div class="col-md-12 text-right">
		        <button id="close-info" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
			</div>
		</div>
      </div>
    </div>
  </div>
</div>
</div>

<!-- Modal nuevo usuario -->
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-usuarios" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-content">
      	<div class="modal-header">
      		<div class="modal-title">Nuevo Usuario</div>
      	</div>
        <div class="modal-body">

			<form id="nuevoUsuario">
				<input type="hidden" id="id_user_edit">
				<div class="row">
					<div class="col-md-4">
					<label class="form-label semibold" for="exampleInput">Nombre y Apellido</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-male"></span>
							</div>
							<input name="nombre" class="form-control" type="text" required="">
						</div>
					</div>
					<div class="col-md-4">
					<label class="form-label semibold" for="exampleInput">Usuario</label>
						<div class="input-group">
							<div id="usuario_repetido">
								<!-- usuario repetido AJAX -->
							</div>
							<div class="input-group-addon">
								<span class="fa fa-user"></span>
							</div>
							<input name="usuario" class="form-control" id="usuario" type="text" required="">
						</div>
					</div>
					<div class="col-md-4">
					<label class="form-label semibold" for="exampleInput">Clave</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-user-secret"></span>
							</div>
							<input name="pass" class="form-control" type="password" required="">
						</div>
					</div>
				</div>
				<div class="row"><br>
					<div class="col-md-4">
					<label class="form-label semibold" for="exampleInput">Correo</label>
						<div class="input-group">
						<div id="mail_repetido">
							<!-- mail repetido AJAX -->
						</div>
							<div class="input-group-addon">
								<span class="fa fa-envelope"></span>
							</div>
							<input id="mail" name="mail" class="form-control" type="email" required="">
						</div>
					</div>
					<div class="col-md-4">
					<label class="form-label semibold" for="exampleInput">Telefono</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-phone"></span>
							</div>
							<input name="phone" class="form-control" type="text" required="">
						</div>
					</div>
					<div class="col-md-4">
					<label class="form-label semibold" for="exampleInput">Dirección</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-map-marker"></span>
							</div>
							<input name="direccion" class="form-control" type="text" required="">
						</div>
					</div>
				</div>
				<div class="row"><br>
					<div class="col-md-4">
						<label class="form-label semibold" for="exampleInput">Departamento</label>
						<select name="departamento_user" class="form-control">

							<option value="Amazonas">Amazonas</option>
							<option value="Antioquia">Antioquia</option>
							<option value="Arauca">Arauca</option>
							<option value="Atlántico">Atlántico</option>
							<option value="Bolívar">Bolívar</option>
							<option value="Boyacá">Boyacá</option>
							<option value="Caldas">Caldas</option>
							<option value="Caquetá">Caquetá</option>
							<option value="Casanare">Casanare</option>
							<option value="Cauca">Cauca</option>
							<option value="Cesar">Cesar</option>
							<option value="Chocó">Chocó</option>
							<option value="Córdoba">Córdoba</option>
							<option value="Cundinamarca">Cundinamarca</option>
							<option value="Guainía">Guainía</option>
							<option value="Guaviare">Guaviare</option>
							<option value="Huila">Huila</option>
							<option value="La Guajira">La Guajira</option>
							<option value="Magdalena">Magdalena</option>
							<option value="Meta">Meta</option>
							<option value="Nariño">Nariño</option>
							<option value="Norte de S" selected="">Norte de Santander</option>
							<option value="Putumayo">Putumayo</option>
							<option value="Quindío">Quindío</option>
							<option value="Risaralda">Risaralda</option>
							<option value="San Andrés y Providencia">San Andrés y Providencia</option>
							<option value="Santander">Santander</option>
							<option value="Sucre">Sucre</option>
							<option value="Tolima">Tolima</option>
							<option value="Valle del Cauca">Valle del Cauca</option>
							<option value="Vaupés">Vaupés</option>
							<option value="Vichada">Vichada</option>
							<option value="Otro">Otro</option>

						</select>
					</div>
					<div class="col-md-4">
						
					<label class="form-label semibold" for="exampleInput">Municipio o Ciudad</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-map-marker"></span>
							</div>
							<input name="municipio_user" class="form-control" type="text" required="">
						</div>

					</div>
					<div class="col-md-4">
						
						<label class="form-label semibold" for="exampleInput">Plan Electronicas</label>
						<select name="plan_electronicas" id="plan_electronicas" class="form-control">
							<?php echo $this->electronicas; ?>
						</select>

					</div>
				</div>
				<div class="row"><br>
					<div class= <?php echo ( $this->isUser(1) ? '"col-md-6"' : '"col-md-12"' ) ?> >
						<div class="form-group row">
							<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Tarifa</label>
							<div class="col-sm-10">
								<select name="tarifa" id="exampleSelect" class="form-control">
									<?php echo $this->tarifas; ?>
								</select>
							</div>
						</div>
					</div>
					<?php if( $this->isUser(1) ) { ?>
					<div class="col-md-6">
						<div class="form-group row">
							<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Ruta</label>
							<div class="col-sm-10">
								<select name="ruta" id="exampleSelect" class="form-control">
									<?php echo $this->ruta; ?>
								</select>
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
				<div class="row"><br>
					<div class="col-md-6">
						<div class="form-group row">
							<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Estado</label>
							<div class="col-sm-10">
								<select name="estado" id="exampleSelect" class="form-control">
									<option value="1">Activo</option>
									<option value="0">Inactivo</option>
								</select>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group row">
							<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Tipo</label>
							<div class="col-sm-10">
								<select name="tipo" id="tipocliente" class="form-control">
									<?php echo $this->tipo; ?>
								</select>
							</div>
						</div>
					</div>
					<br><br><div class="container-fluid">
						<div class="row">
							<div class="col-md-7">
							<label class="form-label semibold" for="exampleInput">Avatar</label>
								<div class="input-group">
									<div class="input-group-addon">
										<span class="fa fa-user"></span>
									</div>
									<input name="avatar" class="form-control" type="file">
								</div>
							</div>
							<div class="col-md-5">
								<div id="dominio_reseller">
									<!-- dominio reseller AJAX -->
								</div>
							</div>
						</div>
					</div>
				<br>

        </div>
		<div class="row">
			<div class="col-md-12 text-right">
				<button id="save-usuario" type="button" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
		        <button id="close-usuario" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
			</div>
		</div>
		</form>
      </div>
    </div>
  </div>
</div>
</div>


<!-- Modal Cuentas SIP -->
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-cuentas" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">

		<section class="tabs-section">
			<div class="tabs-section-nav tabs-section-nav-inline">
				<ul class="nav" role="tablist">
					<li class="nav-item">
						<a id="cuentas_sip" class="nav-link active" href="#tabs-4-tab-1" role="tab" data-toggle="tab">
							Cuentas Existentes
						</a>
					</li>
					<li class="nav-item">
						<a id="nSip" class="nav-link" href="#tabs-4-tab-2" role="tab" data-toggle="tab">
							Nuevo SIP
						</a>
					</li>
					<li class="nav-item">
						<a id="nIp" class="nav-link" href="#tabs-4-tab-3" role="tab" data-toggle="tab">
							Nuevo IP
						</a>
					</li>
					<li class="nav-item">
						<a id="nAta" class="nav-link" href="#tabs-4-tab-4" role="tab" data-toggle="tab">
							ATA Cfg
						</a>
					</li>
				</ul>
			</div><!--.tabs-section-nav-->

			<div class="tab-content">
				
				<div role="tabpanel" class="tab-pane fade in active" id="tabs-4-tab-1">

					<div class="row">
						<div class="col-md-12">
							<input type="hidden" id="id_user">
							<h4 id="nombre"></h4>
							<div id="tCuentas"></div>
						</div>
					</div>
					<br><br>
					<div class="row">
						<div class="col-md-12 text-right">
							<button title="Cerrar" type="button" class="btn btn-danger close-cuentas"><i class="fa fa-times" aria-hidden="true"></i></button>
						</div>
					</div>

				</div><!--.tab-pane-->
				<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-2">
							
					<form id="new_sip">

				        <div class="row">
				        	<div class="container-fluid">

				            <div class="row">
				              <div class="col-md-6">SIP</div>
				              <div class="col-md-6">Clave</div>
				            </div>
				            <div class="row">

				              <input id="id_proveedor" type="hidden">
				              <div class="col-md-6">
				                <div class="input-group mb-md">
				                  <span class="input-group-addon btn-primary"><i class="fa fa-globe" aria-hidden="true"></i></span>
				                  <input readonly="readonly" name="name_sip" required="" class="form-control sipnew" type="text">
				                </div>
				              </div>
				              <div class="col-md-6">

								<div class="input-group">
									<div class="input-group-addon">
										<span class="fa fa-key"></span>
									</div>
									<input name="secret_sip" class="form-control SIP SIPsecret" readonly="readonly" required="" type="text">
										<a class="input-group-addon newPw" title="Generar nueva clave"><span class="fa fa-refresh"></span></a>
								</div>

				              </div>

				            </div>
				  
				            <div class="row"><br>

				              <div class="col-md-6">NAT</div>
				              <div class="col-md-4">Limite de llamadas</div>

				            </div>
				            <div class="row">

				              <div class="col-md-6">

				                  <select name="nat_sip" class="form-control" id="">
				                    <option value="force_rport,comedia">force_rport,comedia</option>
				                    <option value="force_rport">force_rport</option>
				                    <option value="comedia">comedia</option>
				                    <option value="no">no</option>
				                  </select>

				              </div>
				              <div class="col-md-3">
				                  
								<div class="form-group">
									<input id="demo3" type="text" value="1" readonly="readonly" name="demo3">
								</div>

				              </div>

				            </div><br>
				            <div class="row">
				              <div class="col-md-12">Codecs:</div>
				            </div>
				            <div class="row text-center"><br>
				          
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="g729" value="g729_sip" checked="" id="id_g729_sip" type="checkbox">
				                  <label for="id_g729_sip">g729</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="g723" value="g723_sip" checked="" id="id_g723_sip" type="checkbox">
				                  <label for="id_g723_sip">g723</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="g726" value="g726_sip" checked="" id="id_g726_sip" type="checkbox">
				                  <label for="id_g726_sip">g726</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="gsm" value="gsm_sip" checked="" id="id_gsm_sip" type="checkbox">
				                  <label for="id_gsm_sip">gsm</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="ulaw" value="ulaw_sip" checked="" id="id_ulaw_sip" type="checkbox">
				                  <label for="id_ulaw_sip">ulaw</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="alaw" value="alaw_sip" checked="" id="id_alaw_sip" type="checkbox">
				                  <label for="id_alaw_sip">alaw</label>
				                </div>
				              </div>

				            </div>

				          </div>
				         </div>

							<hr>
						<div class="row">

							<div class="col-md-12 text-right">
								<button title="Guardar" type="button" class="btn btn-primary save-cuentas-sip"><i class="fa fa-save" aria-hidden="true"></i></button>
					</form>
								<button title="Cerrar" type="button" class="btn btn-danger close-cuentas"><i class="fa fa-times" aria-hidden="true"></i></button>
							</div>

						</div>

				</div><!--.tab-pane-->

				<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-3">

					<form id="new_ip">

				        <div class="row">

				        	<div class="container-fluid">

				            <div class="row">

				              <div class="col-md-6">SIP</div>
				              <div class="col-md-6">HOST</div>

				            </div>
				            <div class="row">

				              <input id="id_proveedor" type="hidden">
				              <div class="col-md-6">
				                <div class="input-group mb-md">
				                  <span class="input-group-addon btn-primary"><i class="fa fa-globe" aria-hidden="true"></i></span>
				                  <input readonly="readonly" name="name_sip" required="" class="form-control sipnew" type="text">
				                </div>
				              </div>
				              <div class="col-md-6">

								<div class="input-group">
									<div class="input-group-addon">
										<span class="fa fa-link"></span>
									</div>
									<input name="iphost" id="ip" class="form-control IP" required="" type="text">
								</div>

				              </div>

				            </div>
				  
				            <div class="row"><br>

				              <div class="col-md-6">NAT</div>
				              <div class="col-md-4">Limite de llamadas</div>

				            </div>
				            <div class="row">

				              <input id="id_proveedor" type="hidden">
				              <div class="col-md-6">

				                  <select name="nat_sip" class="form-control">
				                    <option value="force_rport,comedia">force_rport,comedia</option>
				                    <option value="force_rport">force_rport</option>
				                    <option value="comedia">comedia</option>
				                    <option value="no">no</option>
				                  </select>

				              </div>
				              <div class="col-md-3">
				                  
								<div class="form-group">
									<input id="demo3" type="text" value="1" readonly="readonly" name="demo3">
								</div>

				              </div>

				            </div><br>
				            <div class="row">
				              <div class="col-md-12">Codecs:</div>
				            </div>
				            <div class="row text-center"><br>
				          
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="g729" value="g729_ip" checked="" id="id_g729_ip" type="checkbox">
				                  <label for="id_g729_ip">g729</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="g723" value="g723_ip" checked="" id="id_g723_ip" type="checkbox">
				                  <label for="id_g723_ip">g723</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="g726" value="g726_ip" checked="" id="id_g726_ip" type="checkbox">
				                  <label for="id_g726_ip">g726</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="gsm" value="gsm_ip" checked="" id="id_gsm_ip" type="checkbox">
				                  <label for="id_gsm_ip">gsm</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="ulaw" value="ulaw_ip" checked="" id="id_ulaw_ip" type="checkbox">
				                  <label for="id_ulaw_ip">ulaw</label>
				                </div>
				              </div>
				              <div class="col-md-2">
				                <div class="checkbox">
				                  <input name="alaw" value="alaw_ip" checked="" id="id_alaw_ip" type="checkbox">
				                  <label for="id_alaw_ip">alaw</label>
				                </div>
				              </div>

				            </div>

				          </div>
				          </div>

							
						<hr>
						<div class="row">
							<div class="col-md-12 text-right">
								<button title="Guardar" type="button" class="btn btn-primary save-cuentas-ip"><i class="fa fa-save" aria-hidden="true"></i></button></form>
								<button title="Cerrar" type="button" class="btn btn-danger close-cuentas"><i class="fa fa-times" aria-hidden="true"></i></button>
							</div>
						</div>

				</div><!--.tab-pane-->

				<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-4"> 

					<div class="row">
						<div class="col-md-12">
							
							<div class="input-group">
								<div class="input-group-addon">
									<span class="fa fa-link"></span>
								</div>
								<div id="links"></div>
							</div>
						</div><br><br>
					</div>

					<hr>
					<div class="row">
						<div class="col-md-12 text-right">
							<button title="Cerrar" type="button" class="btn btn-danger close-cuentas"><i class="fa fa-times" aria-hidden="true"></i></button>
						</div>
					</div>

				</div><!--.tab-pane-->

			</div><!--.tab-content-->
		</section><!--.tabs-section-->

    </div>
</div>

<!-- Modal Recarga de usuarios -->

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-recargas" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">


      		<section class="tabs-section">
				<div class="tabs-section-nav tabs-section-nav-inline">
					<ul class="nav" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" href="#tabs-rec" role="tab" data-toggle="tab">
								Recarga VoIP
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-promo" role="tab" data-toggle="tab">
								Planes y Promociones VoIP
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-elect" role="tab" data-toggle="tab">
								Recargas Electronicas
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-giros" role="tab" data-toggle="tab">
								Pago de Giros
							</a>
						</li>
					</ul>
				</div><!--.tabs-section-nav-->

				<div class="tab-content">
					
					<div role="tabpanel" class="tab-pane fade in active" id="tabs-rec">

				        <div class="modal-body">

				    		<form id="recarga_voip">
				         
							<input type="hidden" id="id_user_rec" name="idrecarga">
							<input type="hidden" id="id_contable" name="id_contable" value="<?php echo $this->sessionGet("id") ?>">
							<div class="row">
								
								<div class="col-md-6">
									<h4 id="name_rec"></h4>
									<label id="balance_rec" class="label label-success">  </label>
									<label id="credito_rec" class="label label-danger">  </label>
								</div>
								<div class="col-md-2"></div>
								<div class="col-md-4">
									<b>Última recarga VoIP hace:</b> <label id="rec_dias" class="label label-primary"></label><br>
									<div id="fecha_rec"></div>
								</div>

							</div><br><br>
							<div class="row">
								<div class="col-md-12 text-center">
									
										<div class="checkbox-detailed">
											<input value="1" name="detailed" id="check-det-1" type="radio">
											<label for="check-det-1">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Contado</span>
													Aplicar recarga de contado
												</span>
											</span>
											</label>
										</div>
										<div class="checkbox-detailed">
											<input value="2" name="detailed" id="check-det-2" checked="" type="radio">
											<label for="check-det-2">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Crédito</span>
													Aplicar recarga a crédito
												</span>
											</span>
											</label>
										</div>

										<div class="checkbox-detailed">
											<input value="3" name="detailed" id="check-det-3" type="radio">
											<label for="check-det-3">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Pagos</span>
													Aplicar un pago de crédito
												</span>
											</span>
											</label>
										</div>

								</div>
							</div>
							<div class="row"><br><br>
								<div class="col-md-5">
									
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon">$</div>
											<input type="text" class="form-control" id="carga_f" name="recarga">
											<div class="input-group-addon">.00</div>
										</div>
									</div>

								</div>
								<div class="col-md-1"></div>
								<div class="col-md-6">
									
									<div class="form-group row">
										<div class="col-sm-10">
											<textarea name="notarecarga" rows="3" class="form-control" placeholder="Nota:"></textarea>
										</div>
									</div>

								</div>
							</div>

				        </div>
				        <div class="modal-footer">
				          <button title="Guardar" id="save-recarga" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button></form>
				          <button title="Cerrar" type="button" class="btn btn-danger close-recarga"><i class="fa fa-times" aria-hidden="true"></i></button>
				        </div>
						

					</div><!--.tab-pane-->

					<div role="tabpanel" class="tab-pane fade" id="tabs-promo">

				        <div class="modal-body">

							<div class="row">

								<form action="?user" method="POST">
									<input type="hidden" id="id_user_free" name="id_user_free">
									<div class="col-md-6">

		 								<select name="free_plan" class="form-control">
						                    <option value="1">Plan GRATIS: COL</option>
						                </select>
										
									</div>
									<div class="col-md-6">

										<div class="form-group">
											<div class="input-group">
												<div class="input-group-addon">GRATIS</div>
												<input type="text" class="form-control" id="min_free" name="min_free">
												<div class="input-group-addon">Min</div>
											</div>
										</div>
									
									</div>

							</div>

				        </div>
				        <div class="modal-footer">
				          <button title="Guardar" type="submit" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button></form>
				          <button title="Cerrar" type="button" class="btn btn-danger close-recarga"><i class="fa fa-times" aria-hidden="true"></i></button>
				        </div>


					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-elect"> 

						
				        <div class="modal-body">

				    		<form id="recarga_electronica">

				    		<input type="hidden" id="id_user_elect" name="idrecarga">
							<input type="hidden" id="id_contable_elect" name="id_contable" value="<?php echo $this->sessionGet("id") ?>">
				         
							<div class="row">
								
								<div class="col-md-6">
									<h4 id="name_elect"></h4>
									<label id="balance_elec" class="label label-success">  </label>
									<label id="credito_elec" class="label label-danger">  </label>
								</div>

							</div><br><br>
							<div class="row">
								<div class="col-md-12 text-center">
									
										<div class="checkbox-detailed">
											<input value="1" name="detailed" id="check-det-1-elec" type="radio">
											<label for="check-det-1-elec">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Contado</span>
													Aplicar Rec. Elec.
												</span>
											</span>
											</label>
										</div>
										<div class="checkbox-detailed">
											<input value="2" name="detailed" id="check-det-2-elec" checked="" type="radio">
											<label for="check-det-2-elec">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Crédito</span>
													Aplicar Rec. Elec.
												</span>
											</span>
											</label>
										</div>

										<div class="checkbox-detailed">
											<input value="3" name="detailed" id="check-det-3-elec" type="radio">
											<label for="check-det-3-elec">
											<span class="checkbox-detailed-tbl">
												<span class="checkbox-detailed-cell">
													<span class="checkbox-detailed-title">Pago de Crédito</span>
													Aplicar Rec. Elec.
												</span>
											</span>
											</label>
										</div>

								</div>
							</div>
							<div class="row"><br><br>
								<div class="col-md-5">
									
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon">$</div>
											<input type="text" class="form-control" id="carga_electronica" name="recarga_elec">
											<div class="input-group-addon">.00</div>
										</div>
									</div>

								</div>
								<div class="col-md-1"></div>
								<div class="col-md-6">
									
									<div class="form-group row">
										<div class="col-sm-10">
											<textarea name="notarecargaelect" rows="3" class="form-control" placeholder="Nota:"></textarea>
										</div>
									</div>

								</div>
							</div>

				        </div>
				        <div class="modal-footer">
				          <button title="Guardar" id="save-recarga-elect" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button></form>
				          <button title="Cerrar" type="button" class="btn btn-danger close-recarga"><i class="fa fa-times" aria-hidden="true"></i></button>
				        </div>
						

					</div><!--.tab-pane-->

					<div role="tabpanel" class="tab-pane fade" id="tabs-promo">

				        <div class="modal-body">

							<div class="row">

								<form action="?user" method="POST">
									<input type="hidden" id="id_user_free" name="id_user_free">
									<div class="col-md-6">

		 								<select name="free_plan" class="form-control">
						                    <option value="1">Plan GRATIS: COL</option>
						                </select>
										
									</div>
									<div class="col-md-6">

										<div class="form-group">
											<div class="input-group">
												<div class="input-group-addon">GRATIS</div>
												<input type="text" class="form-control" id="min_free" name="min_free">
												<div class="input-group-addon">Min</div>
											</div>
										</div>
									
									</div>

							</div>

				        </div>
				        <div class="modal-footer">
				          <button title="Guardar" type="submit" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button></form>
				          <button title="Cerrar" type="button" class="btn btn-danger close-recarga"><i class="fa fa-times" aria-hidden="true"></i></button>
				        </div>





					</div>
					<div role="tabpanel" class="tab-pane fade" id="tabs-giros"> 

						<div class="modal-body">

							<div class="row">
								<div class="col-md-6"><h4 id="name_giros"></h4></div>
							</div><br>

							<div class="row">

								<form id="reporte_giros">
									<input type="hidden" id="id_user_giro" name="id_user_giro">

									<div class="col-md-6">

										<div class="form-group">
											<div class="input-group">
												<div class="input-group-addon">Pago $</div>
												<input type="text" class="form-control" id="pago_giro" name="pago_giro">
												<div class="input-group-addon">00</div>
											</div>
										</div>
									
									</div>
									

							</div>

				        </div>
				        <div class="modal-footer">
				          <button title="Guardar" id="save-giros" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button></form>
				          <button title="Cerrar" type="button" class="btn btn-danger close-recarga"><i class="fa fa-times" aria-hidden="true"></i></button>
				        </div>



					</div>


				</div><!--.tab-content-->
			</section><!--.tabs-section-->

  </div>
</div>



<!-- Editar Usuario -->
<div class="modal fade bs-example-modal-lg" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
    	<div class="modal-header">
      		<div class="modal-title">Editando usuario</div>
      	</div>

	    <div class="container-fluid">
	        <div id="userEdit">
	        	<div class="text-center">
	        		<br><br><br>
	        		<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
	        		<br><br><br>
	        	</div>
	      	</div>
	    </div>

    </div>
  </div>
</div>

<!-- Magic Plan -->
<div class="modal fade" id="modalMagic" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<div class="modal-header">
      		<div class="modal-title">Magic Plan</div>
      	</div>
	    <div class="container-fluid">
			
			<form id="formMagic">
	    	<input type="hidden" id="id_magic_user">
			<div class="row"><br><br>
				<div class="col-md-1"></div>
				<div class="col-md-4">

					<div class="input-group mb-md">
	                	<span title="Regla" class="input-group-addon btn-primary"><i class="fa fa-magic" aria-hidden="true"></i></span>
	                	<input id="magicRegla" name="magic_regla" required="" class="form-control" type="text" maxlength="10">
	                </div>

				</div>
				<div class="col-md-4">
					
					<div class="input-group mb-md">
	                	<span title="Reemplazo" class="input-group-addon btn-primary"><i class="fa fa-refresh" aria-hidden="true"></i></span>
	                	<input id="magicRem" name="magic_rem" required="" class="form-control" type="text" maxlength="10">
	                </div>

				</div>
				<div class="col-md-2">
					<button title="Guardar" id="saveMagic" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
				</div>
			</div></form><br><br>
			<div class="row">
				
				<div class="col-md-2"></div>
				<div class="col-md-8">

					<table class="table" id="magicPlan"> 
					 	<thead> <tr>
					 		<th>Regla</th>
					 		<th></th> 
					 		<th>Reemplazo</th> 
					 		<th>-</th>
					 	</tr> 
						</thead> 
						<tbody> 

						</tbody> 
					</table>

				</div>
				
			</div><br><br>

	    </div>
	    <div class="modal-footer">
			<button title="Cerrar" id="close-magic" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
		</div>
    </div>
  </div>
</div>

<!-- Edit SIP -->
<div class="modal fade" id="ModalEditSip" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
  	<form id="form_edit_sip">
    <div class="modal-content">
    	<div class="modal-header">
      		<div class="modal-title">Editar SIP</div>
      	</div>
	    <div class="container-fluid">
	    	<input type="hidden" id="id_sip_edit" name="id_sip_edit">
			<br>
			<div class="row">

             	<div class="col-md-6">SIP</div>

            </div>
			<div class="row">

				<div class="col-md-6">

	                <div class="input-group mb-md">
	                  <span class="input-group-addon btn-primary"><i class="fa fa-globe" aria-hidden="true"></i></span>
	                  <input id="edit_name_sip" readonly="readonly" name="name_sip" required="" class="form-control editSip" type="text">
	                </div>

	            </div>

	            <div id="edit_sip" class="col-md-6" style="display: none">

					<div class="input-group">
						<div class="input-group-addon">
							<span class="fa fa-key"></span>
						</div>
						<input id="edit_secret_sip" name="secret_sip" class="form-control SIP SIPsecretEdit" readonly="readonly" required="" type="text">
						<a class="input-group-addon newPw" title="Generar nueva clave"><span class="fa fa-refresh"></span></a>
					</div>

	            </div>

	            <div id="edit_ip" class="col-md-6" style="display: none">

	                <div class="input-group mb-md">
	                  <span class="input-group-addon btn-primary"><i class="fa fa-link" aria-hidden="true"></i></span>
	                  <input id="edit_name_ip" name="iphost" required="" class="form-control editSip" type="text">
	                </div>

	            </div>

			</div>
			<div class="row"><br>

             	<div class="col-md-6">NAT</div>
            	<div class="col-md-6">Limite de llamadas</div>

            </div>
			<div class="row">
				
				<div class="col-md-6">
					<select id="edit_nat_sip" name="edit_nat_sip" class="form-control" id="">
	                    <option value="force_rport,comedia">force_rport,comedia</option>
	                    <option value="force_rport">force_rport</option>
	                    <option value="comedia">comedia</option>
	                    <option value="no">no</option>
	                  </select>
				</div>
				<div class="col-md-4">               
					<input type="number" class="form-control" name="edit_call_limit" id="edit_call_limit" min="0">
				</div>

			</div><br>
			<div class="row">
				<div class="col-md-6">CODECS:</div>
			</div>
            <div class="row text-center"><br>
          
	          <div class="col-md-2">
	            <div class="checkbox">
	              <input name="g729" value="g729_ip" checked="" id="edit_g729_ip" type="checkbox">
	              <label for="edit_g729_ip">g729</label>
	            </div>
	          </div>
	          <div class="col-md-2">
	            <div class="checkbox">
	              <input name="g723" value="g723_ip" checked="" id="edit_g723_ip" type="checkbox">
	              <label for="edit_g723_ip">g723</label>
	            </div>
	          </div>
	          <div class="col-md-2">
	            <div class="checkbox">
	              <input name="g726" value="g726_ip" checked="" id="edit_g726_ip" type="checkbox">
	              <label for="edit_g726_ip">g726</label>
	            </div>
	          </div>
	          <div class="col-md-2">
	            <div class="checkbox">
	              <input name="gsm" value="gsm_ip" checked="" id="edit_gsm_ip" type="checkbox">
	              <label for="edit_gsm_ip">gsm</label>
	            </div>
	          </div>
			  <div class="col-md-2">
	            <div class="checkbox">
	              <input name="ulaw" value="ulaw_ip" checked="" id="edit_ulaw_ip" type="checkbox">
	              <label for="edit_ulaw_ip">ulaw</label>
	            </div>
	          </div>
	          <div class="col-md-2">
	            <div class="checkbox">
	              <input name="alaw" value="alaw_ip" checked="" id="edit_alaw_ip" type="checkbox">
	              <label for="edit_alaw_ip">alaw</label>
	            </div>
	          </div>

            </div>
			<br>
	    </div>
	    <div class="modal-footer">
			<button title="Aceptar" id="save-edit-sip" type="button" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
			<button title="Cerrar" id="close-edit-sip" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
		</div>
    </div>
	</form>
  </div>
</div>