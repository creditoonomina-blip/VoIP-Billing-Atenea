<?php if( $this->isUser(1,5) ): // VISTA DEL ADMIN ?>

    <section class="tabs-section">
        <div class="tabs-section-nav tabs-section-nav-inline">
            <ul class="nav" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#tabs-4-tab-1" role="tab" data-toggle="tab">
                        Giros Pendientes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tabs-4-tab-2" role="tab" data-toggle="tab">
                        Historial
                    </a>
                </li>
            </ul>
        </div><!--.tabs-section-nav-->

        <div class="tab-content">
            <div role="tabpanel" class="tab-pane fade in active" id="tabs-4-tab-1">
                

                <input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
                    <form action="?giros" method="post">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <small class="text-center">Desde</small>
                                    <div class="input-group date">
                                        <input id="dateDesde" value="<?= $this->desde ?>" class="form-control" type="text" name="desde">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <small class="text-center">Hasta</small>
                                    <div class="input-group date">
                                        <input id="dateHasta" value="<?= $this->hasta ?>" class="form-control" type="text" name="hasta">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-center" style="padding-top: 25px">
                                <button title="Aplicar" class="btn btn-success" type="submit"> <i class="fa fa-check" aria-hidden="true"></i> </button>
                            </div>
                        </div>
                    </form><br>

                    <table class="table table-striped" cellspacing="0" width="100%" id="datatable-girosAdmin" data-url="?ajax_giros&tablaAdmin=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Nombre Cliente</th>
                                <th>CI</th>
                                <th>Nombre Banco</th>
                                <th>T. Cuenta</th>
                                <th># Cuenta</th>
                                <th>Bs.</th>
                                <th>-</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>


            </div><!--.tab-pane-->
            <div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-2">
                

                <input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
                <form action="?giros" method="post">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <small class="text-center">Desde</small>
                                <div class="input-group date">
                                    <input id="dateDesde_2" value="<?= $this->desde ?>" class="form-control" type="text" name="desde">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <small class="text-center">Hasta</small>
                                <div class="input-group date">
                                    <input id="dateHasta_2" value="<?= $this->hasta ?>" class="form-control" type="text" name="hasta">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-center" style="padding-top: 25px">
                            <button title="Aplicar" class="btn btn-success" type="submit"> <i class="fa fa-check" aria-hidden="true"></i> </button>
                        </div>
                    </div>
                </form><br>

                <table class="table table-striped" cellspacing="0" width="100%" id="datatable-giros-histo" data-url="?ajax_giros&tablaHistoAdmin=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Cliente Click</th>
                            <th>Nombre</th>
                            <th>Monto Bs.</th>
                            <th>Venta $</th>
                            <th>Costo $</th>
                            <th>Utilidad</th>
                            <th>-</th>
                        </tr>
                    </thead>
                    <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th style="text-align:center"> Totales: </th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                    </tfoot>
                    <tbody>
                    </tbody>
                </table>
            
            </div><!--.tab-pane-->
        </div><!--.tab-content-->
    </section>


	<!-- MODAL GESTIONAR GIRO -->

        <div class="modal fade" id="modalGiroAdmin" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">

                    <div class="row">
                        <div class="col-md-9">
                            <div class="modal-title">Giro pendiente de: <div id="nombre_sc"></div></div>
                        </div>
                        <div class="col-md-3 text-right">
                            <button title="Cerrar" id="close-giro-admin" type="button" class="btn btn-sm btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
                        </div>
                    </div>

                </div>
                <div class="container-fluid">
                    
                    <form id="formNewGiroAdmin" action="?ajax_giros&newGiroAdmin=1" enctype="multipart/form-data">
                        <input type="hidden" id="userGiro" name="userGiro">
                        <div class="row">
                            <div class="col-md-5"> Cedula </div>
                            <div class="col-md-7"> Nombre </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">

                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <span class="fa fa-user"></span>
                                    </div>
                                    <input id="ci-giro-admin" name="ci-giro-admin" class="form-control" required="" readonly="" type="text">
                                </div>
                                
                            </div>
                            <div class="col-md-7">

                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <span class="fa fa-pencil-square-o"></span>
                                    </div>
                                    <input id="name-giro-admin" name="name-giro-admin" class="form-control" required="" readonly="" type="text">
                                </div>
                                
                            </div>
                            <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-4"> Número de Cuenta </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-12">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-hashtag"></span>
                                        </div>
                                        <input id="n-cuenta-admin" name="n-cuenta-admin" class="form-control" required="" readonly="" type="text">
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-md-4"> Banco </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-12">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-bank"></span>
                                        </div>
                                        <input id="banco-giro-admin" name="banco-giro-admin" class="form-control" required="" type="text" readonly="">
                                    </div>
                                    
                                </div>
                                
                            </div>
                            
                            <div class="row">
                                <div class="col-md-5">Telefono</div>
                                <div class="col-md-7">Correo</div>
                            </div>
                            <div class="row">
                                <div class="col-md-5">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-mobile"></span>
                                        </div>
                                        <input id="telf-giro-admin" name="telf-giro-admin" class="form-control" required="" readonly="" type="text">
                                    </div>
                                    
                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-paper-plane-o"></span>
                                        </div>
                                        <input id="correo-giro-admin" name="correo-giro-admin" class="form-control" required="" readonly="" type="text">
                                    </div>
                                    
                                </div>
                            </div><br>


                            <div class="row">
                                <div class="col-md-5"> Tipo de Cuenta </div>
                                <div class="col-md-7"> Monto (Pesos) </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-5">

    								<div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-paper-plane-o"></span>
                                        </div>
                                        <input id="t-cuenta-admin" name="t-cuenta-admin" class="form-control" required="" readonly="" type="text">
                                    </div>

                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">$</div>
                                        <input id="monto-pesos-admin" name="monto-pesos-admin" class="form-control" readonly="" type="text">
                                        <div class="input-group-addon">.00</div>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <div class="row"><br>
                                <div class="col-md-5">Tasa de Cambio</div>
                                <div class="col-md-7">Cambio en BsF.</div>
                                
                            </div>
                            <div class="row">
                                
                                <div class="col-md-5">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-random"></span>
                                        </div>
                                        <input id="t-cambio-admin" name="t-cambio-admin" class="form-control" required="" type="text" readonly="">
                                    </div>
                                    
                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">BsF.</div>
                                        <input id="cambio-bs-admin" name="cambio-bs-admin" class="form-control" readonly="" type="text">
                                        <div class="input-group-addon">--</div>
                                    </div>
                                    
                                </div>
                                
                            </div><br>
                            <div class="row">
                            	
								<div class="col-md-12">

									<div class="input-group">
                                        <div class="input-group-addon">REF.</div>
                                        <input id="referencia-admin" name="referencia-admin" class="form-control" type="text" value="0">
                                        <div class="input-group-addon">--</div>
                                    </div>
									
								</div>

                            </div>
                            <div class="row"><br>
                                <div class="col-md-12">Comprobante del banco</div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-file-image-o"></span>
                                        </div>
                                        <input id="imagen_file" name="imagen_file" class="form-control" type="file">
                                    </div>
                                </div>

                            </div>
                            <div class="row"><br>
                                
                                <div class="col-md-12">

                                    <textarea name="coment_giros" rows="4" class="form-control" placeholder="Comentarios"></textarea>
                                    
                                </div>

                            </div>

                        </div><br>
                        </div>

                        <div class="modal-footer">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <button id="cancel-giro-admin" title="Rechazar Giro" class="btn btn-danger"> Rechazar Giro <i class="fa fa-times" aria-hidden="true"></i></button>
                                    <button id="save-giro-admin" title="Gestionar Giro" class="btn btn-primary"> Gestionar Giro <i class="fa fa-save" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>

                    </form>

                </div>

            </div>
          </div>
        </div>

        <!-- FIN MODAL GESTIONAR GIRO -->


<?php endif ?>
<?php if( $this->isUser(3) ): // VISTA DEL CLIENTE ?>


	<div class="box-typical box-typical-padding">
		
		<input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
			<form action="?giros" method="post">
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
						<button title="Aplicar" class="btn btn-success" type="submit"> <i class="fa fa-check" aria-hidden="true"></i> </button>
					</div>
				</div>
			</form><br>

			<table class="table table-striped" cellspacing="0" id="datatable-giros" data-url="?ajax_giros&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
				<thead>
					<tr>
						<th>Fecha</th>
						<th>Estado</th>
						<th>Nombre</th>
						<th>Monto Bs.</th>
						<th>Venta $</th>
						<th>Costo $</th>
						<th>Utilidad</th>
						<th>-</th>
					</tr>
				</thead>
				<tfoot>
	            <tr>
	               	<th></th>
					<th></th>
					<th></th>
					<th style="text-align:center"> Totales: </th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
	            </tr>
	        	</tfoot>
				<tbody>
				</tbody>
			</table>

	</div>

<?php endif ?>

  <!-- MODAL INFO GIRO -->

        <div class="modal fade" id="modalInfoGiro" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="modal-title">Informacion del Giro</div>
                        </div>
                    </div>

                </div>
                <div class="container-fluid">
                    
                    <form id="formNewGiroinfo">
                        <input type="hidden" id="userGiro" name="userGiro">
                        <div class="row">
                            <div class="col-md-5"> Cedula </div>
                            <div class="col-md-7"> Nombre </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">

                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <span class="fa fa-user"></span>
                                    </div>
                                    <input id="ci-giro-info" name="ci-giro-info" class="form-control" required="" readonly="" type="text">
                                </div>
                                
                            </div>
                            <div class="col-md-7">

                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <span class="fa fa-pencil-square-o"></span>
                                    </div>
                                    <input id="name-giro-info" name="name-giro-info" class="form-control" required="" readonly="" type="text">
                                </div>
                                
                            </div>
                            <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-4"> Número de Cuenta </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-12">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-hashtag"></span>
                                        </div>
                                        <input id="n-cuenta-info" name="n-cuenta-info" class="form-control" required="" readonly="" type="text">
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-md-4"> Banco </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-12">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-bank"></span>
                                        </div>
                                        <input id="banco-giro-info" name="banco-giro-info" class="form-control" required="" type="text" readonly="">
                                    </div>
                                    
                                </div>
                                
                            </div>
                            
                            <div class="row">
                                <div class="col-md-5">Telefono</div>
                                <div class="col-md-7">Correo</div>
                            </div>
                            <div class="row">
                                <div class="col-md-5">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-mobile"></span>
                                        </div>
                                        <input id="telf-giro-info" name="telf-giro-info" class="form-control" required="" readonly="" type="text">
                                    </div>
                                    
                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-paper-plane-o"></span>
                                        </div>
                                        <input id="correo-giro-info" name="correo-giro-info" class="form-control" required="" readonly="" type="text">
                                    </div>
                                    
                                </div>
                            </div><br>


                            <div class="row">
                                <div class="col-md-5"> Tipo de Cuenta </div>
                                <div class="col-md-7"> Monto (Pesos) </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-5">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-paper-plane-o"></span>
                                        </div>
                                        <input id="t-cuenta-info" name="t-cuenta-info" class="form-control" required="" readonly="" type="text">
                                    </div>

                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">$</div>
                                        <input id="monto-pesos-info" name="monto-pesos-info" class="form-control" readonly="" type="text">
                                        <div class="input-group-addon">.00</div>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <div class="row"><br>
                                <div class="col-md-5">Tasa de Cambio</div>
                                <div class="col-md-7">Cambio en BsF.</div>
                                
                            </div>
                            <div class="row">
                                
                                <div class="col-md-5">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-random"></span>
                                        </div>
                                        <input id="t-cambio-info" name="t-cambio-info" class="form-control" required="" type="text" readonly="">
                                    </div>
                                    
                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">BsF.</div>
                                        <input id="cambio-bs-info" name="cambio-bs-info" class="form-control" readonly="" type="text">
                                        <div class="input-group-addon">--</div>
                                    </div>
                                    
                                </div>
                                
                            </div><br>
                            <div class="row">
                                
                                <div class="col-md-10">

                                    <div class="input-group">
                                        <div class="input-group-addon">REF.</div>
                                        <input id="referencia-info" name="referencia-info" class="form-control" type="text" readonly="">
                                        <div class="input-group-addon">--</div>
                                    </div>
                                    
                                </div>
                                <div class="col-md-2">
                                    
                                    <a id="ref_img" href="#" title="Ver imagen comprobante" target="_blank" class="btn btn-warning"><i class="fa fa-picture-o" aria-hidden="true"></i></a>

                                </div>

                            </div>
                            <div class="row"><br>
                                
                                <div class="col-md-12">

                                    <textarea name="coment_giros" id="coment-info" name="coment-info" rows="4" class="form-control" readonly=""></textarea>
                                    
                                </div>

                            </div>

                        </div><br>
                        </div>

                    </form>

                        <div class="modal-footer">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <button id="close-info-giros" title="Gestionar Giro" class="btn btn-danger"> Cerrar <i class="fa fa-times" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>


                </div>

            </div>
          </div>
        </div>

        <!-- FIN MODAL INFO GIRO -->