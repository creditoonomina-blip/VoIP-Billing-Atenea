<?php if( $this->isUser(1) ): ?>

<div class="row">
	<div class="col-md-6">


		<div class="row">
			

			<div class="col-md-12">


				<section class="widget top-tabs widget-tabs-compact">
					<div class="tab-content widget-tabs-content">
						<div class="tab-pane active" id="wt-4-tab-1" role="tabpanel" aria-expanded="true">
							<div class="user-card-row">
								<div class="tbl-row">
									<div class="tbl-cell">

										<div class="row text-center">
											<div class="col-md-1"><b><span style="color: black">CPU:</span></b></div>

											<div class="col-md-2"><progress id="cpuPercent" class="progress progress-striped" value="1" max="100">10%</progress></div>
											<div class="col-md-1"> <b><span style="color: blue"> <div id="cpu_prct">-</div> </span></b> </div>

											<div class="col-md-1"><b><span style="color: black">RAM:</span></b></div>

											<div class="col-md-2"><progress id="ramPercent" class="progress progress-striped" value="1" max="100">25%</progress></div>
											<div class="col-md-1"><b><span style="color: blue"><div id="ram_prct">-</div></span></b></div>

											<div class="col-md-1"><b><span style="color: black">DISCO:</span></b></div>

											<div class="col-md-2"><progress id="discoPercent" class="progress progress-striped" value="1" max="100">50%</progress></div>
											<div class="col-md-1"><b><span style="color: blue"><div id="disk_prct">-</div></span></b></div>
										</div>
										<br>
										<div class="row">

											<div class="col-md-6">
												
												<div class="col-md-4"><b><span style="color: black">LOAD AVG:</span></b></div>
												<div class="col-md-8">
													<div class="col-md-1"><b><span style="color: blue"><div id="load_avg0">-</div></span></b></div>
													<div class="col-md-1"><b><span style="color: blue"><div id="load_avg1">-</div></span></b></div>
													<div class="col-md-1"><b><span style="color: blue"><div id="load_avg2">-</div></span></b></div>
												</div>

											</div>
											
											<div class="col-md-6">
												
												<div class="col-md-4">
													<div id="voipStatus"><span style="color:grey;font-weight:bold;"> <span class="fa fa-check"></span> <i class="fa fa-asterisk"></i> VoIP</span></div>
												</div>
												<div class="col-md-4">
													<div id="apacheStatus"><span style="color:grey;font-weight:bold;"> <span class="fa fa-check"></span> <i class="fa fa-globe"></i> Web</span></div>
												</div>
												<div class="col-md-4">
													<div id="mysqlStatus"><span style="color:grey;font-weight:bold;"> <span class="fa fa-check"></span> <i class="fa fa-database"></i> MySql</span></div>
												</div>
												
											</div>

										</div>

									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="widget-tabs-nav colored">
						<ul class="tbl-row" role="tablist">
							<li class="nav-item">
								<a class="nav-link orange active" data-toggle="tab" href="#wt-4-tab-1" role="tab" aria-expanded="true">
									<i class="font-icon font-icon-alarm"></i>
									<div id="timbrando">0</div>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link green active" data-toggle="tab" href="#wt-4-tab-2" role="tab" aria-expanded="true">
									<i class="font-icon font-icon-phone"></i>
									<div id="conectadas">0</div>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link blue active" data-toggle="tab" href="#wt-4-tab-3" role="tab" aria-expanded="true">
									<i class="font-icon font-icon-revers"></i>
									<div id="totales">0</div>
								</a>
							</li>
						</ul>
					</div>
				</section>
				

			</div>


		</div>

		<div class="row">

			<div class="col-md-6">
					
				<section class="card">
 					<header class="card-header">
                        % Capacidad Instalada
                    </header>
	                <div class="card-block">
	                    <div id="gauge-chart"></div>
	                </div>
	            </section>

			</div>

			<div class="col-md-6">
					
				<section class="card">
 					<header class="card-header">
                        % Llamadas Conectadas
                    </header>
	                <div class="card-block">
	                    <div id="gauge-chart-lineas"></div>
	                </div>
	            </section>

			</div>

		</div>

		<div class="row">

			<div class="col-md-12">
			
				<div class="row">	
					<div class="col-md-4">
						<section class="widget top-tabs">
							<header class="widget-header-dark">

							<?php echo ( ($this->cyberConex1['lastms'] > 0) ? '<span style="color: #78F600" title="'. $this->cyberConex1['lastms'] . 'ms"> <i class="fa fa-rss"></i> </span>' : '<span style="color: red" title="'. $this->cyberConex1['lastms'] . 'ms"> <i class="fa fa-rss"></i> </span>' ) ?> CyberClick 1 <a href="?inout&id=228" ><i class="fa fa-sign-out"></i></a>

							</header>
							<div class="widget-tabs-nav colored">
								<ul class="tbl-row" role="tablist">
									<li class="nav-item">
										<a title="VoIP" class="nav-link blue active" data-toggle="tab" href="#wt-4-tab-2" role="tab">
											<i class="font-icon font-icon-phone"></i>
										<?php echo ( is_array($this->cyberClick) ? $this->cyberClick[0]['cyber1'] : '0$' ) ?>
										</a>
									</li>
									<li class="nav-item">
										<a title="Recargas Electronicas" class="nav-link green active" data-toggle="tab" href="#wt-4-tab-3" role="tab">
											<i class="font-icon font-icon-refresh"></i>
										<?php echo (is_array($this->electroClick) ? $this->electroClick[0]['elect1'] : '0$') ?>
										</a>
									</li>
								</ul>
							</div>
						</section>

					</div>

					<div class="col-md-4">
						
						<section class="widget top-tabs">
							<header class="widget-header-dark">

							<?php echo ( ($this->cyberConex2['lastms'] > 0) ? '<span style="color: #78F600" title="'. $this->cyberConex2['lastms'] . 'ms"> <i class="fa fa-rss"></i> </span>' : '<span style="color: red" title="'. $this->cyberConex2['lastms'] . 'ms"> <i class="fa fa-rss"></i> </span>' ) ?>

								CyberClick 2 <a href="?inout&id=254" ><i class="fa fa-sign-out"></i> </a> 

							</header>
							<div class="widget-tabs-nav colored">
								<ul class="tbl-row" role="tablist">
									<li class="nav-item">
										<a title="VoIP" class="nav-link blue active" data-toggle="tab" href="#wt-4-tab-2" role="tab">
											<i class="font-icon font-icon-phone"></i>
										<?php echo ( is_array($this->cyberClick2) ? $this->cyberClick2[0]['cyber2'] : '0$' ) ?>
										</a>
									</li>
									<li class="nav-item">
										<a title="Recargas Electronicas" class="nav-link green active" data-toggle="tab" href="#wt-4-tab-3" role="tab">
											<i class="font-icon font-icon-refresh"></i>
										<?php echo (is_array($this->electroClick2) ? $this->electroClick2[0]['elect2'] : '0$') ?>
										</a>
									</li>
								</ul>
							</div>
						</section>

					</div>

					<div class="col-md-4">
						
						<section class="widget top-tabs">
							<header class="widget-header-dark">

							<?php echo ( ($this->cyberConex3['lastms'] > 0) ? '<span style="color: #78F600" title="'. $this->cyberConex3['lastms'] . 'ms"> <i class="fa fa-rss"></i> </span>' : '<span style="color: red" title="'. $this->cyberConex3['lastms'] . 'ms"> <i class="fa fa-rss"></i> </span>' ) ?>

								CyberClick 3 <a href="?inout&id=254" ><i class="fa fa-sign-out"></i> </a> 

							</header>
							<div class="widget-tabs-nav colored">
								<ul class="tbl-row" role="tablist">
									<li class="nav-item">
										<a title="VoIP" class="nav-link blue active" data-toggle="tab" href="#wt-4-tab-2" role="tab">
											<i class="font-icon font-icon-phone"></i>
										<?php echo ( is_array($this->cyberClick3) ? $this->cyberClick3[0]['cyber2'] : '0$' ) ?>
										</a>
									</li>
									<li class="nav-item">
										<a title="Recargas Electronicas" class="nav-link green active" data-toggle="tab" href="#wt-4-tab-3" role="tab">
											<i class="font-icon font-icon-refresh"></i>
										<?php echo (is_array($this->electroClick3) ? $this->electroClick3[0]['elect2'] : '0$') ?>
										</a>
									</li>
								</ul>
							</div>
						</section>

					</div>

				</div>

			</div>

		</div>

	</div>
	<div class="col-md-6">

		<div class="row">
			
			<div class="col-md-12">
				
				
				<section class="card">
		            <header class="card-header">
		                Ventas
		            </header>
		            <div class="card-block">
		                <div id="bar-chart-ventas"></div>
		            </div>
		        </section>


			</div>

		</div>

		<div class="row">
			
			<div class="col-md-7">

				<header class="widget-header-dark with-btn">

					<div class="row">
						<div class="col-md-6">
							GirosClick
						</div>
						<div class="col-md-6 text-right">
							bc.com: <?= $this->bsftv ?>
						</div>
					</div>



				</header>
				
				<div class="box-typical box-typical-padding">



					<div class="row">

						<div class="col-md-6">
							<div class="form-group">
								<div class="input-group">
									<div class="input-group-addon">Compra: </div>
									<b><input id="tasa_compra" readonly="" class="form-control text-right" type="text"></b>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<div class="input-group">
									<div class="input-group-addon">Venta: </div>
									<b><input id="tasa_venta" readonly="" class="form-control text-right" type="text"></b>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<div class="input-group">
									<div class="input-group-addon">Cliente: </div>
									<b><input id="tasa_venta_cliente" readonly="" class="form-control text-right" type="text"></b>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<b><input id="act_fecha" readonly="" class="form-control text-right" type="text" value=""></b>
							</div>
						</div>
						
					</div>

				</div>

			</div>
			<div class="col-md-5">
				
				<header class="widget-header-dark with-btn">Indice de Cobro</header>
				<div class="box-typical box-typical-padding">

					<div class="row">
						
						<div class="col-md-12">
						
							<div class="form-group">
								<div class="input-group">
									<div class="input-group-addon">Ventas: </div>
									<b><input readonly="" class="form-control text-right" type="text" value="<?php echo $this->cobro['venta'] ?>"></b>
								</div>
							</div>

						</div>

					</div>
	
					<div class="row">
		
						<div class="col-md-12">
						
							<div class="form-group">
								<div class="input-group">
									<div class="input-group-addon">Cobro: </div>
									<b><input readonly="" class="form-control text-right" type="text" value="<?php echo $this->cobro['pagos'] ?>"></b>
								</div>
							</div>

						</div>

					</div>

					<div class="row">
						
						<div class="col-md-12">
						
							<div class="form-group">
								<div class="input-group">
									<div class="input-group-addon">IVC: </div>
									<b><input readonly="" class="form-control text-right" type="text" value="<?php echo $this->cobro['indice'] ?>"></b>
								</div>
							</div>

						</div>

					</div>

				</div>

			</div>

		</div>
		
	</div>
</div>



<?php endif ?>
<?php if( $this->isUser(2) ): //Reseller ?>


<div class="row">

	<div class="col-md-6">

		<div class="box-typical box-typical-padding timebar">
		    <div class="row">
		        <div class="col-lg-6 text-left digital"><?php echo $this->sessionGet("nombre"); ?></div>
		        <div class="col-lg-6 text-right">
		            <div class="row"><div class="col-lg-12 digitalbig"><?php echo $this->getIp();?></div></div>
		        </div>
		    </div>
		</div>
	
	</div>
	<div class="col-md-6">
		
	
		<section class="widget widget-time">
			<header class="widget-header-dark with-btn">
				Tiempo es dinero!
			</header>
			<div class="widget-time-content">
				<div class="count-item">
					<div class="count-item-number hour">0</div>
					<div class="count-item-caption">horas</div>
				</div>
				<div class="count-item divider">:</div>
				<div class="count-item">
					<div class="count-item-number min">0</div>
					<div class="count-item-caption">min</div>
				</div>
				<div class="count-item divider">:</div>
				<div class="count-item">
					<div class="count-item-number sec">0</div>
					<div class="count-item-caption">sec</div>
				</div>
			</div>
		</section>


	</div>
	
				
</div>

<?php endif ?>
<?php if( $this->isUser(3) ): //Cabinas ?>

	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				
				<div class="box-typical box-typical-padding timebar">
				    <div class="row">
				        <div class="col-lg-6 text-left digital"><?php echo $this->sessionGet("nombre"); ?></div>
				        <div class="col-lg-6 text-right">
				            <div class="row"><div class="col-lg-12 digitalbig"><?php echo $this->getIp();?></div></div>
				        </div>
				    </div>
				</div>

			</div>
		</div>
		<div class="row">

			<div class="col-md-6">
	
				<section class="widget widget-time">
					<header class="widget-header-dark with-btn">
						El tiempo es dinero!
					</header>
					<div class="widget-time-content">
						<div class="count-item">
							<div class="count-item-number hour">0</div>
							<div class="count-item-caption">horas</div>
						</div>
						<div class="count-item divider">:</div>
						<div class="count-item">
							<div class="count-item-number min">0</div>
							<div class="count-item-caption">min</div>
						</div>
						<div class="count-item divider">:</div>
						<div class="count-item">
							<div class="count-item-number sec">0</div>
							<div class="count-item-caption">sec</div>
						</div>
					</div>
				</section>

				<div class="row">
					<div class="col-md-12">

						<section class="card card-blue">
							<header class="card-header">
								Pagos Baloto
							</header>
							<div class="card-block text-center">
								<p class="card-text">

									<img width="75%" src="img/baloto.png" alt="">

								</p>
							</div>
						</section>
						
					</div>
				</div>

			</div>
			<div class="col-md-6">
				

				<section class="tabs-section">
					<div class="tabs-section-nav tabs-section-nav-inline">
						<ul class="nav" role="tablist">
							<?php if($this->isUser(3)): ?>
							<li class="nav-item">
								<a class="nav-link active" href="#tabs-4-tab-1" role="tab" data-toggle="tab">
									Estado de Giros
								</a>
							</li>
							<?php endif ?>
							<li class="nav-item">
								<a class="nav-link" href="#tabs-4-tab-2" role="tab" data-toggle="tab">
									Resumen de ventas
								</a>
							</li>
						</ul>
					</div><!--.tabs-section-nav-->



					<div class="tab-content">

						<?php if($this->isUser(3)): ?>
						<div role="tabpanel" class="tab-pane fade in active" id="tabs-4-tab-1">


							<table class="table table-responsive"> 
							 <caption>Resumen de GIROS: <?php echo date("d/m/Y"); ?></caption> 
							 	<thead> <tr>
							 		<th>Fecha</th>  
							 		<th>Estado</th>
							 		<th>Nombre</th>
							 		<th>Monto Bs.</th>
							 		<th># Ref. Banco</th>
							 		<th>-</th>
							 	</tr> 
								</thead> 
								<tbody>

									<?php if( is_array($this->dataClientGiros) ): ?>

									<?php for ($i=0; $i < count($this->dataClientGiros); $i++) { ?>

								 	<tr> 
								 		<td><?php echo $this->dataClientGiros[$i]['fecha'] ?></td> 
								 		<td>
								 			<?php if($this->dataClientGiros[$i]['estado'] == 0) { ?>

								 			<label class="label label-warning"> En Proceso </label>

										<?php } else if( $this->dataClientGiros[$i]['estado'] == 1 ){ ?>

											<label class="label label-success"> Aprobada </label>

										<?php } else if( $this->dataClientGiros[$i]['estado'] == 2 ){ ?> 

											<label class="label label-danger"> Rechazada </label>

										<?php } ?>

								 		</td> 
								 		<td><?php echo $this->dataClientGiros[$i]['nombre_cliente'] ?></td>
								 		<td><?php echo $this->dataClientGiros[$i]['monto_bs'] ?></td>
								 		<td><?php echo $this->dataClientGiros[$i]['n_comprobante'] ?></td>
								 		<td><?php if(!empty($this->dataClientGiros[$i]['img']) && $this->dataClientGiros[$i]['img'] != NULL && $this->dataClientGiros[$i]['img'] != 'NULL'){ ?>
								 			<a title="Ver imagen comprobante" class="btn btn-success btn-sm" target="_blank" href="<?=$this->dataClientGiros[$i]['img']?>"><i class="font-icon font-icon-picture"></i></a>
								 			<?php }else{echo ' - ';} ?>
								 		</td>
								 	</tr> 

									<?php } ?>
									<?php endif ?>

								</tbody> 
							</table>


						</div><!--.tab-pane-->
						<?php endif ?>
						<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-2">
						<table class="table"> 
						 <caption>Resumen de ventas (Hoy): <?php echo date("d/m/Y"); ?></caption> 
						 	<thead> <tr>
						 		<th>Destino</th>  
						 		<th>Minutos</th>
						 		<th>Venta</th>
						 		<th>Util.</th>
						 	</tr> 
							</thead> 
							<tfoot>
					            <tr>
									<th></th>
									<th style="text-align:center"> Totales: </th>
									<th><label class="label label-primary"><?php echo $this->resumen['precio'] ?>$</label></th>
									<th><label class="label label-success"><?php echo $this->resumen['utilidad'] ?>$</label></th>
					            </tr>
					        </tfoot>
							<tbody> 

								<?php for ($i=0; $i < count($this->dataClient); $i++) { ?>

							 	<tr> 
							 		<td><?php echo $this->dataClient[$i]['destino'] ?></td> 
							 		<td><?php echo $this->dataClient[$i]['min'] ?></td> 
							 		<td><?php echo $this->dataClient[$i]['precio']. '$'?></td>
							 		<td><?php echo $this->dataClient[$i]['utilidad']. '$'?></td>
							 	</tr> 

								<?php } ?>

							</tbody> 
						</table>


						</div><!--.tab-pane-->
					</div><!--.tab-content-->
				</section><!--.tabs-section-->


			</div>
		</div>

	</div>


<!-- MODAL ACTUALIZACION DE DATOS DE CLIENTE -->

<div class="modal fade" id="modalAct" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<div class="modal-header">

    		<div class="row">
    			<div class="col-md-6">
      				<div class="modal-title">Actualización de datos requerida</div>
    			</div>
    			<div class="col-md-6 text-right">
      				<button title="Cerrar" id="close-act" type="button" class="btn btn-sm btn-danger">Cerrar, actualizar luego <i class="fa fa-times" aria-hidden="true"></i></button>
    			</div>
    		</div>


      	</div>
	    <div class="container-fluid">
			
	    	<br><p> Estimado <b><?php echo $this->sessionGet("nombre"); ?></b>, Ayudanos a actualizar tus datos! </p>
			
			<form id="formActUser">
		
				<input type="hidden" name="userData" value="<?php echo $this->sessionGet('id'); ?>">

				<div class="row">
					<div class="col-md-5"> Celular </div>
					<div class="col-md-7"> Email </div>
				</div>
				<div class="row">
					<div class="col-md-5">

						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-mobile"></span>
							</div>
							<input id="tlfAct" name="tlf" class="form-control IP" required="" type="text">
						</div>
						
					</div>
					<div class="col-md-7">

						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-envelope-o"></span>
							</div>
							<input id="mailAct" name="mail" class="form-control IP" required="" type="text" placeholder="ejemplo@somosclick.com">
						</div>
						
					</div><br><br>
					<div class="container-fluid">
					<div class="row">
						<div class="col-md-4"> Dirección </div>
					</div>
					<div class="row">
						
						<div class="col-md-12">

							<div class="input-group">
								<div class="input-group-addon">
									<span class="fa fa-location-arrow"></span>
								</div>
								<input id="dirAct" name="direccion" class="form-control IP" required="" type="text" placeholder="calle ej #100-85 Barrio. Ejemplo">
							</div>
							
						</div>
						
					</div></div><br>
				</div>

			    <div class="modal-footer">
			    	<div class="row">
			    		<div class="col-md-12 text-center">
			    			<button id="actUser" title="Guardar" class="btn btn-primary"> Guardar datos actualizados <i class="fa fa-save" aria-hidden="true"></i></button>
			    		</div>
			    	</div>
				</div>

			</form>

	    </div>

    </div>
  </div>
</div>

<!-- FIN MODAL ACTUALIZACION DE DATOS DE CLIENTE -->

<?php endif ?>
<?php if( $this->isUser(4) ): //Trunk ?>


<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				
				<div class="box-typical box-typical-padding timebar">
				    <div class="row">
				        <div class="col-lg-6 text-left digital"><?php echo $this->sessionGet("nombre"); ?></div>
				        <div class="col-lg-6 text-right">
				            <div class="row"><div class="col-lg-12 digitalbig"><?php echo $this->getIp();?></div></div>
				        </div>
				    </div>
				</div>

			</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				
				<section class="widget widget-time">
					<header class="widget-header-dark with-btn">
						El tiempo es dinero!
					</header>
					<div class="widget-time-content">
						<div class="count-item">
							<div class="count-item-number hour">0</div>
							<div class="count-item-caption">horas</div>
						</div>
						<div class="count-item divider">:</div>
						<div class="count-item">
							<div class="count-item-number min">0</div>
							<div class="count-item-caption">min</div>
						</div>
						<div class="count-item divider">:</div>
						<div class="count-item">
							<div class="count-item-number sec">0</div>
							<div class="count-item-caption">sec</div>
						</div>
					</div>
				</section>

				<div class="row">
					<div class="col-md-12">

						<section class="card card-green">
							<header class="card-header">
								Pagos en linea
							</header>
							<div class="card-block text-center">
								<p class="card-text">

									Pensando siempre en la satisfacción de nuestros clientes, hemos habilitado el modulo de <a href="?historial"><b>pagos en linea</b></a>. Ahora podra comprar saldo para sus cabinas a través de los siguientes medios: <br>

								<a href="?historial"><img src="img/epay.png"></a>

								</p>
							</div>
						</section>
						
					</div>
				</div>

			</div>
			<div class="col-md-6">
				

				<section class="tabs-section">
					<div class="tabs-section-nav tabs-section-nav-inline">
						<ul class="nav" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" href="#tabs-4-tab-1" role="tab" data-toggle="tab">
									Resumen de ventas
								</a>
							</li>
							<!-- <li class="nav-item">
								<a class="nav-link" href="#tabs-4-tab-2" role="tab" data-toggle="tab">
									ventas (Ayer)
								</a>
							</li> -->
						</ul>
					</div><!--.tabs-section-nav-->

					<div class="tab-content">
						<div role="tabpanel" class="tab-pane fade in active" id="tabs-4-tab-1">
						<table class="table"> 
						 <caption>Resumen de ventas (Hoy): <?php echo date("d/m/Y"); ?></caption> 
						 	<thead> <tr>
						 		<th>Destino</th>  
						 		<th>Minutos</th>
						 		<th>Costo</th>
						 	</tr> 
							</thead> 
							<tfoot>
					            <tr>
									<th></th>
									<th style="text-align:center"> Totales: </th>
									<th><label class="label label-success"><?php echo $this->resumen['costo'] ?>$</label></th>
					            </tr>
					        </tfoot>
							<tbody> 

								<?php for ($i=0; $i < count($this->dataClient); $i++) { ?>

							 	<tr> 
							 		<td><?php echo $this->dataClient[$i]['destino'] ?></td> 
							 		<td><?php echo $this->dataClient[$i]['min'] ?></td> 
							 		<td><?php echo $this->dataClient[$i]['costo']. '$'?></td>
							 	</tr> 

								<?php } ?>

							</tbody> 
						</table>


						</div><!--.tab-pane-->
						<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-2">Tab 2</div><!--.tab-pane-->
					</div><!--.tab-content-->
				</section><!--.tabs-section-->


			</div>
		</div>
	</div>


<?php endif ?>
<?php if( $this->isUser(5) ): // ADMIN GIROS ?> 
	
	<div class="container-fluid">
		<div class="box-typical box-typical-padding">

			<div class="row">

				<div class="col-md-3">
					<div class="form-group">
						<div class="input-group">
							<div class="input-group-addon">Tasa Compra: </div>
							<b><input id="tasa_compra" readonly="" class="form-control text-right" type="text"></b>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<div class="input-group">
							<div class="input-group-addon">Tasa Venta: </div>
							<b><input id="tasa_venta" readonly="" class="form-control text-right" type="text"></b>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<div class="input-group">
							<div class="input-group-addon">Tasa Cliente: </div>
							<b><input id="tasa_venta_cliente" readonly="" class="form-control text-right" type="text"></b>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<b><input id="act_fecha" readonly="" class="form-control text-right" type="text" value=""></b>
					</div>
				</div>
				
			</div>

		</div>
	</div>

	<div class="container-fluid">
		<div class="box-typical box-typical-padding">

			<div class="row">
				<div class="col-md-3">Tasa de Compra</div>
				<div class="col-md-3">Tasa de Venta</div>
				<div class="col-md-3">Tasa de Venta Cliente</div>
			</div>
	
			<div class="row">
	
				<div class="col-md-3">

					<div class="form-group">
						<div class="input-group">
							<div class="input-group-addon">$</div>
							<b><input class="form-control form-control" id="tasaCompra" type="text" readonly=""></b>
							<div class="input-group-addon">$COP / Bs.</div>
						</div>
					</div>

				</div>

				<div class="col-md-3">

					<div class="form-group">
						<div class="input-group">
							<div class="input-group-addon">$</div>
							<b><input class="form-control form-control" id="tasaVenta" type="text" readonly=""></b>
							<div class="input-group-addon">$COP / Bs.</div>
						</div>
					</div>
					
				</div>
				<div class="col-md-3">

					<div class="form-group">
						<div class="input-group">
							<div class="input-group-addon">$</div>
							<b><input class="form-control form-control-green-fill" id="tasaVentaCliente" type="text"></b>
							<div class="input-group-addon">$COP / Bs.</div>
						</div>
					</div>
					
				</div>
				<div class="col-md-3 text-center">
					
					<button title="Guardar Tasas" id="save-tasas" disabled="" class="btn btn-primary"><i class="fa fa-save"></i></button>

				</div>

			</div>

		</div>
	</div>



<?php endif ?>

<script>
	function initCharts(){
<?php

	if($this->sessionGet("datos_actuales")==0){
		echo '$("#modalAct").modal({backdrop: \'static\', keyboard: false});';

	}
?>
	}
</script>
