<?php


# Productos de ClickStore

if( $this->sessionGet("clickstore") == "1" ) {

	$sqlClickProductos = "SELECT * FROM click_store_producto";
	$productosClick = $this->getData($sqlClickProductos, true);

}

 
if($this->sessionGet("SUPERUSER") == "1") $this->sessionSet("MEGAUSER","1");

# Suma de los saldos de los clientes
$credito = $this->getData("SELECT 'credito',FORMAT(sum(credito),2) as datos FROM asterisk.usuarios WHERE usuario!='admin' AND superior = 1;");
$balance = $this->getData("SELECT 'balance',FORMAT(SUM(balance),2) as datos FROM asterisk.usuarios WHERE usuario!='admin'  AND superior = 1;");

$b_elec = $this->getData("SELECT 'balance_electronica',FORMAT(SUM(balance_electronica),2) as datos FROM asterisk.usuarios WHERE usuario!='admin'  AND superior = 1;");

$c_elec = $this->getData("SELECT 'credito_electronica',FORMAT(SUM(credito_electronica),2) as datos FROM asterisk.usuarios WHERE usuario!='admin'  AND superior = 1;");

$b_giros = $this->getData("SELECT 'deuda_giros',FORMAT(SUM(deuda_giros),2) as datos FROM asterisk.usuarios WHERE usuario!='admin'  AND superior = 1;");


$showNotif = false;
if($this->sessionGet("id_grupo") == 1){
    $showNotif = true;
    $this->ggID = "all";

}elseif($this->sessionGet("id_grupo") == 9){
    $showNotif = true;
    $gws = $this->getData("SELECT id, proveedor FROM `user_prov` WHERE usuario='".$this->sessionGet("id")."'");
    $this->ggID = "";
    if(is_array($gws)){
        foreach ($gws as $key => $value) {
            $this->ggID .= ($this->ggID =="" ? '': ',').$value;
        }    
    }
    
}

$bloqueo_giros = $this->getData("SELECT * FROM `bloqueo_giros` where id_cliente = '". $this->sessionGet("id") ."'", true);

?><!DOCTYPE html>
<html>
<head lang="es-CO">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-123738943-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-123738943-1');
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name='author' content='SomosClick S.A.S - NIT 900.813.348-1 - Cúcuta - Colombia'>
    <meta name='owner' content='SomosClick S.A.S - NIT 900.813.348-1 - Cúcuta - Colombia'>
    <meta name='robots' content='index, follow'>
    <meta name='description' content='Somos proveedores de servicios para venta de minutos nacionales e internacionales. Tenemos la mejor calidad para llamadas a Venezuela, Colombia y otros destinos internacionales.'>
    <meta name='keywords' content='llamadas nacionales, llamadas internacionales, venta de minutos internacionales, minutos por internet, Voz ip, Voip, vozip, llamadas por internet, voz sobre ip, telefonia ip'>

    <title><?=(isset($this->nombreModulo)?$this->nombreModulo:ucfirst(MODULO)).' - '.$this->titulo;?></title>

    <link rel="icon" type="image/png" href="images/favicon_click.png" />

<link rel="stylesheet" href="css/lib/summernote/summernote.css">
<link rel="stylesheet" href="css/separate/pages/editor.min.css">
<link rel="stylesheet" href="css/separate/pages/mail.min.css">
    <link rel="stylesheet" href="css/lib/font-awesome/font-awesome.min.css">
    <link rel="stylesheet" href="css/lib/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">
<link rel="stylesheet" type="text/css" href="css/custom.css">
<link rel="stylesheet" href="css/lib/datatables-net/datatables.min.css">
<link rel="stylesheet" href="css/separate/vendor/datatables-net.min.css">

<link href="css/lib/charts-c3js/c3.min.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" href="css/lib/lobipanel/lobipanel.min.css">
<link rel="stylesheet" href="css/separate/vendor/lobipanel.min.css">
<link rel="stylesheet" href="css/lib/jqueryui/jquery-ui.min.css">
<link rel="stylesheet" href="css/separate/pages/widgets.min.css">
<link rel="stylesheet" href="css/separate/vendor/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="css/separate/vendor/bootstrap-daterangepicker.min.css">

<link rel="stylesheet" href="css/separate/vendor/select2.min.css">
<link rel="stylesheet" href="css/lib/font-awesome/font-awesome.min.css">
<link rel="stylesheet" href="css/separate/vendor/bootstrap-touchspin.min.css">
    <link rel="stylesheet" href="css/lib/font-awesome/font-awesome.min.css">
    <link rel="stylesheet" href="css/lib/bootstrap/bootstrap.min.css">
<?=MODULO=="ruta" ? '<link rel="stylesheet" href="css/separate/vendor/select2.min.css">
<link rel="stylesheet" href="css/separate/vendor/tags_editor.min.css">':'';?>
<link rel="stylesheet" href="css/separate/pages/profile.min.css">

    <link rel="stylesheet" href="css/main.css">

    <style>
        .pie_progress__number {display:none;}
    </style>

</head>

<body class="with-side-menu-compact">

    <header class="site-header">
        <div class="container-fluid">    
            <span id="show-hide-sidebar" class="checkbox-toggle">
                <input type="checkbox" id="show-hide-sidebar-toggle" checked>
                <label for="show-hide-sidebar-toggle" style="margin-left: 15px"></label>
            </span>

            <button class="hamburger hamburger--htla">
                <span>toggle menu</span>
            </button>
            <div class="site-header-content">
                <div class="site-header-content-in">
                    <div class="site-header-shown">
                        <div class="dropdown dropdown-notification notif">

                        <?php

                            if($this->isUser(1)) {

                                    echo '<a href="#"
                                           class="header-alarm"
                                           id="dd-notification"
                                           data-toggle="dropdown"
                                           aria-haspopup="true"
                                           aria-expanded="false">
                                            <i class="font-icon-alarm"></i>
                                        </a>';

                            }

                        ?>

                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-notif" aria-labelledby="dd-notification">
                                <div class="dropdown-menu-notif-header">
                                   <center>Notificaciones</center>
                                
                                </div>

                                 <?php
                                if($this->sessionGet("MEGAUSER") == "1"){
                                    echo '<div class="dropdown-menu-notif-list"><div id="xMonitor"></div></div>';
                                }

                                ?>   

                            </div>
                        </div>

                        <div class="dropdown dropdown-notification messages">
                                
                                <?php
                                    if($this->isUser(1,2)) echo '<a href="?pagos_admin&pendientes"
                               class="header-alarm"
                               id="dd-pagos"
                               data-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <i class="fa fa-usd"></i>
                            </a>'; 
                                ?>      
                            
                        </div>


                         <div class="dropdown dropdown-notification messages">
                            <div class="dropdown dropdown-lang">
                                <?php
                                if($this->sessionGet("MEGAUSER") == "1") {

                                    echo "<a href=\"?inout&id=1\" class=\"dropdown-toggle no-arr\"><span class=\"fa fa-exchange\"></span></a>";
                                }

                                ?>      
                            </div>
                        </div>

                        <?php
                            $dirlogo=$this->sessionGet("imagen");
                        ?>
    
                        <div class="dropdown user-menu">
                            <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="<?=$dirlogo?>" alt="">
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dd-user-menu">
                                
                                <a class="dropdown-item" href="?<?=($this->isUser(1)?'configuracion':'pass')?>"><span class="font-icon glyphicon glyphicon-cog"></span>Configuraciones</a>

                                <a class="dropdown-item" href="?perfil"><span class="font-icon glyphicon glyphicon-user"></span>Mi perfil</a>

                                <a class="dropdown-item" href="#"><span class="font-icon glyphicon glyphicon-question-sign"></span>Ayuda</a>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="?logout"><span class="font-icon glyphicon glyphicon-log-out"></span>Salir</a>
                            </div>
                        </div>

    
                        <button type="button" class="burger-right">
                            <i class="font-icon-menu-addl"></i>
                        </button>
                    </div><!--.site-header-shown-->
    
                    <div class="mobile-menu-right-overlay"></div>
                    <div class="site-header-collapsed">
                        <div class="site-header-collapsed-in">

                    
<?php 
if( !$this->isUser(3,1) ) {
    echo "<b>" . $this->sessionGet("nombre") . "</b>" . '&nbsp;&nbsp;' ;
}

if($this->isUser(1)) {

?>


&nbsp;&nbsp;
<b>
&nbsp;

<span class="label label-success"> <i class="fa fa-phone"></i> <?php echo $balance['balance']."$";?> </span>
&nbsp;
<span class="label label-danger"> <i class="fa fa-phone"></i> <?php echo $credito['credito']."$";?> </span>
&nbsp;&nbsp;&nbsp;
<span class="label label-success"> <i class="fa fa-mobile"></i> <i class="fa fa-refresh"></i> <?php echo $b_elec['balance_electronica']."$";?> </span>
&nbsp;
<span class="label label-danger"> <i class="fa fa-mobile"></i> <i class="fa fa-refresh"></i> <?php echo $c_elec['credito_electronica']."$";?> </span>
&nbsp;&nbsp;&nbsp;
<span class="label label-warning"> <i class="fa fa-refresh"></i> <?php echo $b_giros['deuda_giros']."$";?> </span>

&nbsp;&nbsp;&nbsp;
<span class="label label-primary"> <i class="fa fa-money"></i> <?php echo number_format($this->config['bolsa_bemovil'],2)."$";?> </span>


   </b>    


<?php

} else {

    if( $this->sessionGet("id_grupo") == 5 ) { ?>

        &nbsp;&nbsp;&nbsp;
        <span class="label label-warning"> <i class="fa fa-refresh"></i> <?php echo $b_giros['deuda_giros']."$";?> </span>

  <?php  } else {

?>
<b>
<span title="Balance VoIP" class="label label-sm label-<?=($this->sessionGet('balance')<5000?'danger':'success');?>" id="ggSaldo"> <span class="font-icon font-icon-phone"></span> <?php echo number_format( (double)$this->sessionGet("balance"),2,".",",");?>$ </span>
&nbsp;&nbsp;
<span title="Credito VoIP" id="ggCredit" class="label label-sm label-danger"><span class="font-icon font-icon-phone"></span> <?php echo number_format((double)$this->sessionGet("credito"),2,".",",");?>$ </span>
&nbsp;
<?php if( MODULO == 'cabinas' ): ?>
<span title="Minutos Libres" id="ggMinFree" class="label label-sm label-primary"><i class="fa fa-life-ring"></i> 0 Min </span>
<?php endif ?>

<?php if($this->isUser(3)): ?>

    <div class="dropdown">
        <button class="btn dropdown-toggle" id="dd-header-add" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
           <i class="fa fa-refresh"></i> <i class="fa fa-mobile"></i> <b>&nbsp;|&nbsp;</b> <i class="fa fa-exchange"></i>
        </button>
        <div class="dropdown-menu" aria-labelledby="dd-header-add">
            <button class="dropdown-item recargaNew"><i class="fa fa-refresh"></i> <i class="fa fa-mobile"></i> Recarga Electronica</button>
            
            <?php if(!is_array($bloqueo_giros)): ?>

            <button class="dropdown-item giroNew"> <i class="fa fa-exchange"></i> GiroClick <i style="color:green;" class="fa fa-check-circle"></i> </button>

            <?php endif ?>


            <?php if( $this->sessionGet("clickstore") == "1" ): ?>

            <div class="dropdown-divider"></div>

			<button id="venta-clickstore" class="dropdown-item"> <i class="glyphicon glyphicon-shopping-cart"></i> Venta ClickStore </button>

            <?php endif ?>

        </div>
    </div>
    &nbsp;
    <span class="glyphicon glyphicon-option-vertical" aria-hidden="true"></span>
    &nbsp;

    <span id="ggBalRecElec" title="Balance Recargas Electronicas" class="label label-sm label-<?=($this->sessionGet('balance')<5000?'danger':'success');?>"> <i class="fa fa-refresh"></i> <i class="fa fa-mobile"></i> <?php echo number_format((double)$this->sessionGet("balance_electronica"), 2, ".", ",")?>$ </span>
    &nbsp;
    <span id="ggCreRecElec" title="Credito Recargas Electronicas" class="label label-sm label-danger"> <i class="fa fa-refresh"></i> <i class="fa fa-mobile"></i> <?php echo number_format((double)$this->sessionGet("credito_electronica")+1, 2, ".", ",")?>$ </span>

    &nbsp;
    <span class="glyphicon glyphicon-option-vertical" aria-hidden="true"></span>
    &nbsp;
    <span title="Deuda GirosClick" id="ggGirosD" class="label label-sm label-warning"><span class="font-icon font-icon-revers"></span> <?php echo number_format(  (double)$this->sessionGet("deuda_giros"), 2, ".", ",")?>$ </span>
    &nbsp;






<?php endif ?>



   </b>    

<?php 

        }
    } 

?>

                        </div><!--.site-header-collapsed-in-->
                    </div><!--.site-header-collapsed-->
                </div><!--site-header-content-in-->
            </div><!--.site-header-content-->
        </div><!--.container-fluid-->
    </header><!--.site-header-->

    <div class="mobile-menu-left-overlay"></div>
    <nav class="side-menu side-menu-compact">


        <ul class="side-menu-list">

            <?php if( $this->sessionGet("clickstore") == "1" ): ?>
            
            <li class="gold active">
                <a href="?clickstore">
                    <i class="fa fa-globe"></i>
                    <span class="lbl">ClickStore</span>
                </a>
            </li>

            <?php endif ?>

            <?php
                $this->makeMenu('<li class="{color} {active}">
                    <a href="{link}">
                        <i class="fa {icon}"></i>
                        <span class="lbl">{nombre}</span>
                    </a>
                </li>');
            ?>
        </ul>
    </nav><!--.side-menu-->
    <div class="page-content">
        <div class="container-fluid">
        <?php
        
        if(MODULO == 'cabinas' && $this->config['Noticias cabinas'] != '') : ?>

    <section class="card card-orange">
            <header class="card-header">
                Noticias
                    <button type="button" class="modal-close modalCloseAction">
                        <i class="font-icon-close-2"></i>
                    </button>
            </header>
            <div class="card-block">
                <p class="card-text">
                    <?=$this->config['Noticias cabinas'];?>
                </p>
            </div>
    </section>

<?php endif ?>


<!-- Barra titulo con boton atras -->

<?php if(MODULO != 'clickstore' && MODULO != 'livecalls' && MODULO != 'inicio' && MODULO != 'verTarifas' && MODULO != 'proveedores' && MODULO != 'index' && MODULO != 'cabinas') : ?>

<div id="barra">
    <div class="box-typical box-typical-padding">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-2">
                    <a title="Ir atrás" href="javascript:window.history.back();" class="btn btn-primary-outline"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                </div>

                <div class="col-md-8 text-center"><h4><?php 

                switch (MODULO) {

                    case 'livecalls':
                        echo 'Llamadas Activas';
                        break;

                    case 'log':
                        echo 'Monitor de Llamadas';
                        break;

                    case 'user':
                        echo 'Clientes';
                        break;

                    case 'pagos_admin':
                        echo 'Reporte de Pagos';
                        break;

                    case 'grupos':
                        echo 'Enrutamientos';
                        break;

                    case 'tarifaAdmin':
                        echo 'Tarifas';
                        break;

                    case 'extra':
                        echo 'Lista Negra';
                        break;

                    case 'system':
                        echo 'Sistemas';
                        break;

                    case 'ruta':
                        echo 'Ruta - ' . $this->ruta;
                        break;

                    case 'CS_config':
                        echo 'Configuración de Usuario';
                        break;

                    case 'CS_reportes':
                        echo 'Reporte de Ventas';
                        break;

                    case 'reporte_voip':
                        echo 'Reporte';
                        break;

                    case 'payu_res':
                        echo 'Resultado de la compra';
                        break;

                    default:
                        echo ucfirst(MODULO);
                        break;
                }

                ?></h4></div>
                
                <div class="col-md-2">
                <div align="right">
                <div class="row">


                   <?php if(MODULO == 'ruta') {

                        echo $this->botonesBarra;

                    } ?>

                    <?php if(MODULO == 'user') {

                        echo $this->botonesBarra;

                    } ?>

                    <?php if(MODULO == 'giros') {

                        echo $this->botonesBarra;

                    } ?>

                </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php endif ?>


<!-- FIN Barra titulo con boton atras -->


     <?=$this->Vista();?>
	
			
		<?php if( $this->sessionGet("clickstore") == "1" ): ?>

        <!-- MODAL VENTA CLICKSTORE -->

        <div class="modal fade bs-example-modal-lg" id="modalVentaClickStore" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            	<div class="modal-header"><div class="modal-title">Venta CyberClick</div></div>
                <div class="container-fluid">		
					<div class="row">
						<div class="col-md-6">

							<div class="row">

								<div style="overflow-y: auto; height:360px; ">

									<?php for ($i=1; $i < count($productosClick)+1; $i++) { ?>
										
									<div class="col-xs-4 text-center">
										
										<div style="padding-top:20px">
										<a class="producto_click_store" title="<?php echo $productosClick[$i]['nombre'] ?>" data-id="<?php echo $productosClick[$i]['id']?>" data-nombre="<?php echo $productosClick[$i]['nombre'] ?>" data-price="<?php echo $productosClick[$i]['precio_venta'] ?>"><img src="<?php echo $productosClick[$i]['img'] ?>" width="100%" alt=""></a>
										<b><?php echo $productosClick[$i]['nombre'] ?></b>
										</div>

									</div>
										
									<?php } ?>

								</div>

							</div>

						</div>
						<div class="col-md-6"><br>
							
							
							<div class="row">

								<div style="height: 250px; overflow-y: auto; overflow-x: hidden;" class="col-md-12">
									
									<table id="tabla_productos_click" class="table table-condensed table-bordered">
										<thead> 
											<tr> <th>Codigo</th> <th>Nombre</th> <th>Cantidad</th> <th>Precio</th> <th>-</th> </tr> 
										</thead>
										<tbody>
										</tbody>
									</table>

								</div>

							</div>
							<div class="row"><br>
								<div class="col-md-6 text-right"><span style="font-weight: bold; font-size: 20px; color: blue;" >Total a cobrar:</span></div>
								<div class="col-md-6 text-center">

								<form id="send_json">
									
                					<input name="click_id" type="hidden" value="<?php echo $this->sessionGet("id") ?>">
			                		<input id="venta_cs" type="hidden" name="json">
									<input style="font-weight: bold; font-size: 30px;" name="total_venta" value="0" id="monto_venta_cs" class="text-right form-control" type="text" readonly="">

								</form>
								</div>
							</div>
							
						</div>
					</div>
				
				</div>
				<div class="modal-footer">
					<button title="Procesar Venta" class="btn btn-primary" id="save-venta-clickstore" disabled="disabled"> <i class="fa fa-shopping-cart"></i></button>
                	<button title="Cancelar" class="btn btn-danger" id="close-venta-clickstore"> <i class="fa fa-times"></i></button>
				</div>

                </div>
            </div>
          </div>
        </div>

        <!-- FIN MODAL VENTA CLICKSTORE -->

    	<?php endif ?>


        <!-- MODAL AGREGAR NUEVO GIRO -->

        <div class="modal fade" id="modalGiro" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="modal-title">Nuevo Giro</div>
                        </div>
                        <div class="col-md-6 text-right">
                            <button title="Cerrar" id="close-giro" type="button" class="btn btn-sm btn-danger"><i class="fa fa-times" aria-hidden="true"></i> Cerrar</button>
                        </div> 
                    </div>


                </div>
                <div class="container-fluid">


                    <form id="formNewGiro">
                
                        <input type="hidden" name="userData" value="<?php echo $this->sessionGet('id'); ?>">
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
                                    <input id="ci_giro" name="ci_giro" class="form-control" required="" type="text">
                                </div>
                                
                            </div>
                            <div class="col-md-7">

                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <span class="fa fa-pencil-square-o"></span>
                                    </div>
                                    <input id="name_giro" name="name_giro" class="form-control" required="" type="text">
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
                                        <input id="n_cuenta" name="n_cuenta" class="form-control" required="" type="text">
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
                                        <input id="banco_giro" name="banco_giro" class="form-control" required="" type="text" readonly="">
                                    </div>
                                    
                                </div>
                                
                            </div>
                            
                            <div class="row">
                                <div class="col-md-5"> Tipo de Cuenta </div>
                                <div class="col-md-7">Correo</div>
                            </div>
                            <div class="row">
                                <div class="col-md-5">
                                    <select class="form-control" id="t_cuenta" name="t_cuenta">
                                        <option value="ahorros">Ahorros</option>
                                        <option value="corriente">Corriente</option>
                                        <option value="mancomunada">Mancomunada</option>
                                    </select>
                                    
                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-paper-plane-o"></span>
                                        </div>
                                        <input id="correo_giro" name="correo_giro" class="form-control" required="" type="text">
                                    </div>
                                    
                                </div>
                            </div><br>


                            <div class="row">
                                <div class="col-md-5">WhatsApp</div>
                                <div class="col-md-7"> Monto (Pesos) </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-5">


                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span class="fa fa-whatsapp"></span>
                                        </div>
                                        <input id="telf_giro" name="telf_giro" class="form-control" required="" type="text">
                                    </div>

                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">$</div>
                                        <input id="monto_pesos" name="monto_pesos" class="form-control" placeholder="Monto en Pesos" type="text">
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
                                        <input id="t_cambio" name="t_cambio" class="form-control" required="" type="text" readonly="">
                                    </div>
                                    
                                </div>
                                <div class="col-md-7">

                                    <div class="input-group">
                                        <div class="input-group-addon">BsF.</div>
                                        <input id="cambio_bs" name="cambio_bs" class="form-control" type="text" readonly="">
                                        <div class="input-group-addon">--</div>
                                    </div>
                                    
                                </div>
                                
                            </div>

                        </div><br>
                        </div>

                        <div class="modal-footer">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <button id="save-giro" title="Enviar Giro" class="btn btn-primary"> Enviar nuevo giro <i class="fa fa-save" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>

                    </form>

                </div>

            </div>
          </div>
        </div>

        <!-- FIN MODAL AGREGAR NUEVO GIRO -->


        <!-- MODAL RECARGA ELECTRONICA -->

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalRecarga" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">


            <section class="tabs-section">
                <div class="tabs-section-nav tabs-section-nav-inline">
                    <ul class="nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" href="#tabs-rec" onClick="clearRadios();" role="tab" data-toggle="tab">
                                Recarga Electronica
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tabs-promo" onClick="clearRadios();" role="tab" data-toggle="tab">
                                Paqueticos CLARO
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tabs-elect" onClick="clearRadios();" role="tab" data-toggle="tab">
                                Paqueticos TIGO
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tabs-movis" onClick="clearRadios();" role="tab" data-toggle="tab">
                                Paqueticos MOVISTAR
                            </a>
                        </li>

                    </ul>
                </div><!--.tabs-section-nav-->

                <div class="tab-content">
                    


<!--
    #####################################################################################    #####################################################################################
                                    TAB RECARGA DE SALDO
    #####################################################################################    #####################################################################################
-->
                    <div role="tabpanel" class="tab-pane fade in active" id="tabs-rec">

                        <div class="modal-body"> 
                            <form id="formNewRecarga" method="POST">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="btn-group btn-group-sm btn-group-justified" role="group">
                                          <button onclick="setAmmount(1000);" type="button" class="btn btn-default">$1.000</button>
                                          <button onclick="setAmmount(2000);" type="button" class="btn btn-default">$2.000</button>
                                          <button onclick="setAmmount(5000);" type="button" class="btn btn-default">$5.000</button>
                                          <button onclick="setAmmount(10000);" type="button" class="btn btn-default">$10.000</button>
                                          <button onclick="setAmmount(20000);" type="button" class="btn btn-default">$20.000</button>
                                          <button onclick="setAmmount(50000);" type="button" class="btn btn-default">$50.000</button>
                                        </div>
<br>
                                    </div>
                                </div>

                                    <div class="row">
                                        <div class="col-md-6">

                                            <div class="input-group">
                                              <span class="input-group-addon">&nbsp;Monto <i class="fa fa-dollar"></i>&nbsp;</span>
                                                 <input type="text" id="monto_recarga" name="monto_recarga" class="form-control text-center electronica">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            
                                            <div class="input-group">
                                              <span class="input-group-addon">Número <i class="fa fa-mobile"></i></span>
                                              <input type="text" id="n_recarga" name="n_recarga" class="form-control text-center electronica" onkeyup="changeNumber(this.value);">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        
                                        &nbsp;

                                    </div>


                                </div>
                                <div class="col-md-12">
                                    

                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="2" id="check-det-claro"/>
                                            <label for="check-det-claro">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_claro.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="6" id="check-det-movistar"/>
                                            <label for="check-det-movistar">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_movistar.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="1" id="check-det-tigo"/>
                                            <label for="check-det-tigo">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_tigo.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        
                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="9" id="check-det-virgin"/>
                                            <label for="check-det-virgin">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_virgin.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="3" id="check-det-avantel"/>
                                            <label for="check-det-avantel">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_avantel.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="7" id="check-det-uff"/>
                                            <label for="check-det-uff">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_uff.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        
                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="10" id="check-det-etb"/>
                                            <label for="check-det-etb">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_etb.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>

                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="5" id="check-det-exito"/>
                                            <label for="check-det-exito">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_exito.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="4" id="check-det-directv"/>
                                            <label for="check-det-directv">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_directv.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="11" id="check-det-une4g"/>
                                            <label for="check-det-une4g">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_une4g.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="12" id="check-det-une"/>
                                            <label for="check-det-une">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_une.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6">

                                        <div class="checkbox-detailed">
                                            <input type="radio" name="operador" value="16" id="check-det-flash"/>
                                            <label for="check-det-flash">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    <img src="images/electronicas/logos/active_flash.png" width="50%">
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-6" align="center">
                                        <a class="btn btn-danger close-recarga-electronica" ><i class="fa fa-times"></i> Cancelar</a></div>
                                        
                                    <div class="col-md-6" align="center">
                                        <a class="btn btn-success" id="save-recarga-electronica"><i class="fa fa-check"></i> Recargar</a></div>
                                </div>
                            </div>
                            </form>
                        </div>

                        </div>

<!--
    #####################################################################################    #####################################################################################
                                    TAB PAQUETICOS CLARO
    #####################################################################################    #####################################################################################
-->

                    <div role="tabpanel" class="tab-pane fade" id="tabs-promo">

                        <div class="modal-body"> 

                            <div class="row">
                                <div class="col-md-2 text-center">
                                    <img src="images/electronicas/logos/active_claro.png" width="50%">
                                </div>
                                <div class="col-md-10">
                                    
                                    <div class="input-group">
                                      <span class="input-group-addon">Número <i class="fa fa-mobile"></i></span>
                                      <input type="text" id="n_claro" name="n_claro" class="form-control text-center electronica" onkeyup="changeNumber(this.value);">
                                    </div>

                                </div>
                            </div><br>

                            <div class="row">
                                
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="19" id="checkP0"/>
                                        <label for="checkP0">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    2 Días - <b>$3,000</b><br>
                                                  <small>  50MB + 200Min + 500sms + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div> 
                               <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="15" id="checkP1"/>
                                        <label for="checkP1">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    6 Días - <b>$6,000</b><br>
                                                  <small>  120MB + 30Min + 1000sms + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>                                 
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="16" id="checkP2"/>
                                        <label for="checkP2">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    10 Días - <b>$10,000</b><br>
                                                  <small>  200MB + 70Min + 1000sms + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>                                 
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="17" id="checkP3"/>
                                        <label for="checkP3">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    20 Días - <b>$20,000</b><br>
                                                  <small>  500MB + 150Min + 1000sms + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>                                 
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="18" id="checkP4"/>
                                        <label for="checkP4">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    30 Días - <b>$40,000</b><br>
                                                  <small>  1000MB + 200Min + 1000sms + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>            

                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="20" id="checkP5"/>
                                        <label for="checkP5">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    24 Hrs - <b>$2,000</b><br>
                                                  <small>  50MB + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div> 

                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="21" id="checkP6"/>
                                        <label for="checkP6">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    3 Días - <b>$4,000</b><br>
                                                  <small>  120MB + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div> 

                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="22" id="checkP7"/>
                                        <label for="checkP7">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    7 Días - <b>$15,000</b><br>
                                                  <small>  500MB + <i class="fa fa-whatsapp fa" style="color:#00e676"></i> +
                                    <i class="fa fa-facebook fa" style="color:#3b5998"></i> +
                                    <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div> 

                            </div>
                            <div class="row">

                                <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                                    <h4 align="center">  Paquetes de minutos  <i class="fa fa-mobile" style="color:#fc0107"></i></h4>
                                </div> 
                                
                            </div>
                            <div class="row">

                                <div class="col-lg-6 col-md-6 col-sm-12 text-right">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="24" id="checkP0TD"/>
                                        <label for="checkP0TD">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    20Min - <b>$1,000</b><br>
                                                  <small> 20min T/Destino</small> <i class="fa fa-mobile" style="color:#fc0107"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div> 
                                <div class="col-lg-6 col-md-6 col-sm-12 text-left">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="23" id="checkP1TD"/>
                                        <label for="checkP1TD">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    60Min - <b>$3,000</b><br>
                                                  <small> 60min T/Destino</small> <i class="fa fa-mobile" style="color:#fc0107"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <h4 align="center">  Paquetes de Whatsapp <i class="fa fa-whatsapp" style="color:#00e676"></i></h4>
                                </div>  
                                
                            </div>
                            <div class="row">

                                <div class="col-lg-6 col-md-6 col-sm-12 text-right">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="25" id="checkP0W"/>
                                        <label for="checkP0W">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    15 Días - <b>$9,000</b><br>
                                                  <small> Chat WhatsApp por 15 días </small><i class="fa fa-whatsapp" style="color:#00e676"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div> 
                                <div class="col-lg-6 col-md-6 col-sm-12 text-left">
                                    <div class="checkbox-detailed">
                                        <input type="radio" name="paquete" value="26" id="checkP1W"/>
                                        <label for="checkP1W">
                                            <span class="checkbox-detailed-tbl text-center">
                                                <span class="checkbox-detailed-cell">
                                                    30 Días - <b>$18,000</b><br>
                                                  <small> Chat WhatsApp por 30 días </small><i class="fa fa-whatsapp" style="color:#00e676"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="row">
                                <div class="col-md-6" align="center">
                                    <a class="btn btn-danger close-recarga-electronica" ><i class="fa fa-times"></i> Cancelar</a>
                                </div>
                                <div class="col-md-6" align="center">
                                    <button class="btn btn-success" onClick="paqueclaro();"><i class="fa fa-check"></i> Comprar</button>
                                </div>
                            </div>

                        </div><!--.modal-body-->

                    </div><!--.tab-pane-->

                    <!--
    #####################################################################################    #####################################################################################
                                    TAB PAQUETICOS TIGO
    #####################################################################################    #####################################################################################
-->


                    <div role="tabpanel" class="tab-pane fade" id="tabs-elect"> 

                        <div class="modal-body"> 
                            <div class="col-md-12">

                                <div class="row">
                                    
                                    <div class="col-md-2 text-center">
                                        <img src="images/electronicas/logos/active_tigo.png" width="50%">
                                    </div>
                                    <div class="col-md-10">
                                        
                                        <div class="input-group">
                                          <span class="input-group-addon">Número <i class="fa fa-mobile"></i></span>
                                          <input type="text" id="n_tigo" name="n_tigo" class="form-control text-center electronica" onkeyup="changeNumber(this.value);">
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    &nbsp;
                                </div>

                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="1" id="tigo0"/>
                                    <label for="tigo0">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                2 Días - <b>$3,000</b><br>
                                              <small>  150MB </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div> 

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="2" id="tigo1"/>
                                    <label for="tigo1">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                7 Días - <b>$14,900</b><br>
                                              <small>  600MB </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div> 

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="4" id="tigo3"/>
                                    <label for="tigo3">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                3 Días - <b>$4,000</b><br>
                                              <small> 100MB + <i class="fa fa-whatsapp" style="color:#00e676"></i> + <i class="fa fa-facebook" style="color:#3b5998"></i> + Line + TigoSports </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="5" id="tigo4"/>
                                    <label for="tigo4">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                7 Días - <b>$14,900</b><br>
                                                <small> 350MB + <i class="fa fa-whatsapp" style="color:#00e676"></i> + <i class="fa fa-facebook" style="color:#3b5998"></i> + Line + TigoSports </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="3" id="tigo2"/>
                                    <label for="tigo2">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                30 Días - <b>$39,000</b><br>
                                              <small> 2GB + <i class="fa fa-whatsapp" style="color:#00e676"></i> + <i class="fa fa-facebook" style="color:#3b5998"></i> + Line </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="6" id="tigo5"/>
                                    <label for="tigo5">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                1 Día - <b>$4,900</b><br>
                                              <small> <i class="fa fa-mobile" style="color:#000000"></i>Ilimitado todo operador</small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="7" id="tigo6"/>
                                    <label for="tigo6">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                7 Días - <b>$29,900</b><br>
                                              <small> <i class="fa fa-mobile" style="color:#000000"></i>Ilimitado todo operador</small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="9" id="tigo03"/>
                                    <label for="tigo03">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                2 Días - <b>$3,500</b><br>
                                              <small> 20Min + 10 sms + 50MB </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="8" id="tigo10"/>
                                    <label for="tigo10">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                2 Días - <b>$4,000</b><br>
                                              <small> 65Min + 10 sms Todo destino </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="10" id="tigo04"/>
                                    <label for="tigo04">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                7 Días - <b>$18,900</b><br>
                                              <small> 50Min + 50 sms + 500MB </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="11" id="tigo05"/>
                                    <label for="tigo05">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                <b>$6,000</b><br>
                                              <small> 30Min + 10sms + 120MB</small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>


                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <h4 align="center"> Bolsas.  <i class="fa fa-mobile" style="color:#000000"></i>
                                    </h4>

                                </div> 


                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="12" id="tigo06"/>
                                    <label for="tigo06">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                Bolsa 3 <b>$30,000</b><br>
                                              <small>  Min-Seg: $60/$1<br> <b>MB: $55</b> </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="13" id="tigo07"/>
                                    <label for="tigo07">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                Bolsa 2 <b>$20,000</b><br>
                                              <small>  Min-Seg: $60/$1<br> <b>MB: $70</b> </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6"> 
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="14" id="tigo08"/>
                                    <label for="tigo08">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                Bolsa 1 <b>$15,000</b><br>
                                              <small>  Min-Seg: $60/$1<br> <b>MB: $100</b> </small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                         <div class="row">
                                <div class="col-md-6" align="center">
                                    <a class="btn btn-danger close-recarga-electronica"><i class="fa fa-times"></i> Cancelar</a></div>
                                    
                                <div class="col-md-6" align="center">
                                    <button class="btn btn-success" onClick="paquetigo();"><i class="fa fa-check"></i> Comprar</button></div>
                        </div>

                         </div>

                    </div><!--.tab-pane-->

            <div role="tabpanel" class="tab-pane fade" id="tabs-movis"> 
                
                <div class="modal-body"> 
                    <div class="col-md-12">

                        <div class="row">
                            
                            <div class="col-md-2 text-center">
                                <img src="images/electronicas/logos/active_movistar.png" width="50%">
                            </div>
                            <div class="col-md-10">
                                
                                <div class="input-group">
                                  <span class="input-group-addon">Número <i class="fa fa-mobile"></i></span>
                                  <input type="text" id="n_movistar" name="n_movistar" class="form-control text-center electronica" onkeyup="changeNumber(this.value);">
                                </div>

                            </div>

                        </div>
                        <div class="row">
                            &nbsp;
                        </div>

                    </div>

                    <div class="row">
                        
                            <div class="col-lg-3 cl-md-6 col-sm-6">
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="27" id="movistar01"/>
                                    <label for="movistar01">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                1Día - <b>$1,000</b><br>
                                              <small>10MinTD+3SMS+10MB 15MB <i class="fa fa-whatsapp fa" style="color:#00e676"></i> + 15MB <i class="fa fa-facebook fa" style="color:#3b5998"></i> / <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div> 

                            <div class="col-lg-3 cl-md-6 col-sm-6">
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="28" id="movistar02"/>
                                    <label for="movistar02">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                3Días - <b>$3,000</b><br>
                                              <small>20MinTD+5SMS+50MB 50MB <i class="fa fa-whatsapp fa" style="color:#00e676"></i> + 50MB <i class="fa fa-facebook fa" style="color:#3b5998"></i> / <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div> 

                            <div class="col-lg-3 cl-md-6 col-sm-6">
                                <div class="checkbox-detailed">
                                    <input type="radio" name="paquete" value="29" id="movistar03"/>
                                    <label for="movistar03">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                 7Días - <b>$6,000</b><br>
                                              <small>40minTD+10SMS+120MB 100MB <i class="fa fa-whatsapp fa" style="color:#00e676"></i> + 125MB <i class="fa fa-facebook fa" style="color:#3b5998"></i> / <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div> 

                            <div class="col-lg-3 cl-md-6 col-sm-6">
                                <div class="checkbox-detailed" title="15 Días x Ilimitado TD + 1000SM + 500MB + 320WS + 320MB Face/Twi">
                                    <input type="radio" name="paquete" value="30" id="movistar04"/>
                                    <label for="movistar04">
                                        <span class="checkbox-detailed-tbl text-center">
                                            <span class="checkbox-detailed-cell">
                                                Ilim.15Días - <b>$20Mil</b><br>
                                              <small>Ilim.TD+500MB 320MB <i class="fa fa-whatsapp fa" style="color:#00e676"></i> + 320MB <i class="fa fa-facebook fa" style="color:#3b5998"></i> / <i class="fa fa-twitter fa" style="color:#1da1f2"></i></small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div> 
                        
                    </div>
                    <div class="row">
                        
                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed">
                                <input type="radio" name="paquete" value="31" id="movistar05"/>
                                <label for="movistar05">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                            FULL Día - <b>$1,700</b><br>
                                          <small>100MB</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed">
                                <input type="radio" name="paquete" value="32" id="movistar06"/>
                                <label for="movistar06">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                            FULL 2 Días - <b>$3,200</b><br>
                                          <small>210MB</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed">
                                <input type="radio" name="paquete" value="33" id="movistar07"/>
                                <label for="movistar07">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                             FULL 3 Días - <b>$4,900</b><br>
                                          <small>500MB</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                        <div class="col-lg-3 cl-md-6 col-sm-34">
                            <div class="checkbox-detailed" title="15 Días x Ilimitado TD + 1000SM + 500MB + 320WS + 320MB Face/Twi">
                                <input type="radio" name="paquete" value="34" id="movistar08"/>
                                <label for="movistar08">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                            FULL SEMANA - <b>$13,900</b><br>
                                          <small>1434MB</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                    </div>
                    <div class="row">
                        
                        
                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed">
                                <input type="radio" name="paquete" value="35" id="movistar09"/>
                                <label for="movistar09">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                            24hs - <b>$1,000</b><br>
                                          <small>20Min TD</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed">
                                <input type="radio" name="paquete" value="36" id="movistar10"/>
                                <label for="movistar11">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                            50Min 3 Días - <b>$2,900</b><br>
                                          <small>50Min TD</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed">
                                <input type="radio" name="paquete" value="37" id="movistar11"/>
                                <label for="movistar11">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                           85Min 7Días - <b>$4,900</b><br>
                                          <small>85Min TD</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> 

                        <div class="col-lg-3 cl-md-6 col-sm-6">
                            <div class="checkbox-detailed" title="15 Días x Ilimitado TD + 1000SM + 500MB + 320WS + 320MB Face/Twi">
                                <input type="radio" name="paquete" value="38" id="movistar12"/>
                                <label for="movistar12">
                                    <span class="checkbox-detailed-tbl text-center">
                                        <span class="checkbox-detailed-cell">
                                            550Min 30Días - <b>$22,900</b><br>
                                          <small>550Min TD</small>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div>


                    </div>

                    <div class="row">
                        <div class="col-md-6" align="center">
                            <a class="btn btn-danger close-recarga-electronica"><i class="fa fa-times"></i> Cancelar</a>
                        </div>
                        <div class="col-md-6" align="center">
                            <button class="btn btn-success" onClick="paqueMovis();"><i class="fa fa-check"></i> Comprar</button>
                        </div>
                    </div>

                </div>

            </div><!--.tab-pane-->

                </div><!--.tab-content-->
            </section><!--.tabs-section-->

  </div>
</div>

        <!-- FIN MODAL RECARGA ELECTRONICA -->


        
        <div <?=(DEBUG? '' : 'style="display:none"' );?>  >
            <?=$this->output;?>    
        </div>
        
         </div><!--.container-fluid-->
    </div><!--.page-content-->

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/tether/tether.min.js"></script>
    <script src="js/lib/bootstrap/bootstrap.min.js"></script>
    <script src="js/plugins.js"></script>
    <?=MODULO=="ruta" ? '<script src="js/lib/select2/select2.full.min.js"></script>
    <script src="js/lib/jquery-tag-editor/jquery.caret.min.js"></script>
    <script src="js/lib/jquery-tag-editor/jquery.tag-editor.min.js"></script>':'';?>


    <script src="js/lib/bootstrap-maxlength/bootstrap-maxlength.js"></script>
    <script src="js/lib/bootstrap-maxlength/bootstrap-maxlength-init.js"></script>


    <script src="js/lib/bootstrap-notify/bootstrap-notify.min.js"></script>
    <script src="js/lib/bootstrap-notify/bootstrap-notify-init.js"></script>

    <script type="text/javascript" src="js/lib/moment/moment-with-locales.min.js"></script>
    <script type="text/javascript" src="js/lib/moment/moment-with-locales.min.js"></script>
    <script src="js/lib/daterangepicker/daterangepicker.js"></script>
    <script type="text/javascript" src="js/lib/jqueryui/jquery-ui.min.js"></script>
    <script src="js/lib/input-mask/jquery.mask.min.js"></script>
    <script src="js/lib/datatables-net/datatables.min.js"></script>
    <script src="js/girosAdmin.js?<?=time();?>"></script>

    <?php
if(MODULO == 'electronicas') {
?>
    <script src="js/electronicas.js?<?=time();?>"></script>
<?php
}
if(MODULO == 'electadmin') {
?>
    <script src="js/electadmin.js?<?=time();?>"></script>
<?php
}
if(MODULO != 'ruta') {
?>    
    <script src="js/lib/summernote/summernote.min.js"></script>
    <script type="text/javascript" src="js/lib/lobipanel/lobipanel.min.js"></script>
    <script type="text/javascript" src="js/lib/match-height/jquery.matchHeight.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="js/lib/d3/d3.min.js"></script>
    <script src="js/lib/charts-c3js/c3.min.js"></script>

    <script type="text/javascript" src="js/lib/eonasdan-bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>
<?php
}
?>

<?php if(MODULO == 'reportes'): ?>

    <script src="js/lib/d3/d3.min.js"></script>
    <script src="js/lib/charts-c3js/c3.min.js"></script>
    <script src="js/lib/charts-c3js/c3js-init.js"></script>
    <script src="js/reporte_voip.js"></script>

<?php endif ?>

<?php if(MODULO == 'inicio'): ?>

    <!--<script src="js/resumendash.js"></script>-->
    <script src="js/inicio.js?<?=time();?>"></script>
    <?php if($this->isUser(1,5)): ?>
    <script src="js/giros.js"></script>
    <?php endif ?>
    <script src="js/lib/d3/d3.min.js"></script>
    <script src="js/lib/charts-c3js/c3.min.js"></script>
    <!-- <script src="js/lib/charts-c3js/c3js-init.js"></script> -->


<?php endif ?>

<?php if(MODULO == 'giros'): ?>

    <script src="js/lib/input-mask/jquery.mask.min.js"></script>
    <script src="js/lib/input-mask/input-mask-init.js"></script>

<?php endif ?>

<?php if(MODULO != 'ruta'): ?>

    <script src="js/lib/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="js/tarifasBase.js"></script>
    <script src="js/editTarifas.js"></script>
<?php endif ?>

<?php if(MODULO == 'proveedores'): ?>

    <script src="js/proveedores.js"></script>

<?php endif ?>

<?php if(MODULO == 'blacklist'): ?>

    <script src="js/blacklist.js"></script>

<?php endif ?>


        <script src="js/lib/asPieProgress/jquery-asPieProgress.min.js"></script>

    <script>
        $(function() {
            $(".pie_progress__number").show();
            $(".circle-progress-bar").asPieProgress({
                namespace: 'asPieProgress',
                speed: 500
            });

            $(".circle-progress-bar").asPieProgress("start");


            $(".circle-progress-bar-typical").asPieProgress({
                namespace: 'asPieProgress',
                speed: 25
            });

            $(".circle-progress-bar-typical").asPieProgress("start");
        });
    </script>

    <?php if(MODULO == 'user') { ?>

        <script src="js/verificar_usuario.js"></script>

    <?php } ?>


<script>

var refresher;
var timeRefresh = 20;

        
        function reqListenerMonitor () {

            var d = this.responseText;
            $("#xMonitor").show("slow");
            ddn = document.getElementById("dd-notification");
            if(d == "Ok"){
             document.getElementById("xMonitor").innerHTML = '<div class="dropdown-menu-notif-item-J""> &nbsp; No hay notificaciones.</div> '; 
             ddn.className = "header-alarm"; 
            }else if(d == "Sesion Expirada"){
                window.location="index.php";
            }else{
                document.getElementById("xMonitor").innerHTML = d;
                ddn.className = "header-alarm active";
            }
               
        }

        function reqListenerPagos () {
            var d = this.responseText;
            if(d == 0){
                document.getElementById("dd-pagos").className = "header-alarm";
            }else{
                document.getElementById("dd-pagos").className = "header-alarm active";
            }
               
        }

        function callMonitor(){

                //document.getElementById("xMonitor").innerHTML ="cargando...";   

                $("#xMonitor").hide("");

                var oReq = new XMLHttpRequest();
                oReq.addEventListener("load", reqListenerMonitor);
                oReq.open("GET", "?monitor&provs=<?php echo (isset($this->ggID) ? $this->ggID  : '' );?>");
                oReq.send();

                var oReq2 = new XMLHttpRequest();
                oReq2.addEventListener("load", reqListenerPagos);
                oReq2.open("GET", "?ajax_pagos");
                oReq2.send();


        } 

        function changeRefresh(){
            clearInterval(refresher);
            var nwi = prompt("Ingrese valor en segundos. (0 para desactivar refrescamiento de alertas)",timeRefresh);
            var fin = (!isNaN(nwi) ? nwi : 0 );
            if(fin!=0){
                refresher = setInterval('callMonitor()',fin*1000);
            }else{
                alert("Refrescamiento de notificaciones desactivada.");
            }
            
            $("#refreshTime").html((fin)+" Segundos");

        }

        <?php
        if($this->sessionGet("id_grupo") == 1){
        ?>

            callMonitor();
            refresher = setInterval('callMonitor()',timeRefresh*1000);

        <?php } ?>


</script>


<script type="text/javascript" src="js/tablas.js"></script>

<?php if(MODULO == 'historial'): ?>
<script type="text/javascript" src="js/historial.js"></script>
<?php endif ?>

<script src="js/app.js"></script>


    <script>


<?php 

    if(isset($this->mensaje) && $this->mensaje != ""){
        $this->sessionSet("mensaje",$this->mensaje);
        unset($this->mensaje);
    }



    if(isset($this->mensaje) OR $this->sessionGet("mensaje") != ""){
        
        echo isset($this->mensaje) ? '$.notify({title: "<strong>Mensaje</strong> ",message: "'.$this->mensaje.'"});' : '';
    
        if($this->sessionGet("mensajeFLAG") < 1){
            $this->sessionSet("mensajeFLAG",1);
            
            echo '$.notify({
                title: "<strong>Mensaje</strong> ",
                message: "'.$this->sessionGet("mensaje").'"
            });';

            $this->sessionSet("mensajeFLAG","");
            $this->sessionSet("mensaje","");
        }
    }else{
        echo "console.log('Sin mensajes.')";
    }
?>


if (typeof initCharts == 'function') { 
  initCharts(); 
}


$(".modalCloseAction").click(function(){
    console.log($(this));
    console.log("X");
    $(this).parent().parent().hide();   
});




        $(function() {


            if ($('#dateDesde_2').length > 0) $('#dateDesde_2').daterangepicker({

                    "locale": {
                    "format": "MM/DD/YYYY",
                    "separator": " / ",
                    "applyLabel": "Apply",
                    "cancelLabel": "Cancel",
                    "fromLabel": "From",
                    "toLabel": "To",
                    "customRangeLabel": "Custom",
                    "daysOfWeek": [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    "monthNames": [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ],
                    "firstDay": 1
                },

                singleDatePicker: true,
                showDropdowns: true

            });


            if ($('#dateHasta_2').length > 0)$('#dateHasta_2').daterangepicker({

                    "locale": {
                    "format": "MM/DD/YYYY",
                    "separator": " / ",
                    "applyLabel": "Apply",
                    "cancelLabel": "Cancel",
                    "fromLabel": "From",
                    "toLabel": "To",
                    "customRangeLabel": "Custom",
                    "daysOfWeek": [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    "monthNames": [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ],
                    "firstDay": 1
                },

                singleDatePicker: true,
                showDropdowns: true
            });


            if ($('#dateDesde').length > 0) $('#dateDesde').daterangepicker({

                    "locale": {
                    "format": "MM/DD/YYYY",
                    "separator": " / ",
                    "applyLabel": "Apply",
                    "cancelLabel": "Cancel",
                    "fromLabel": "From",
                    "toLabel": "To",
                    "customRangeLabel": "Custom",
                    "daysOfWeek": [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    "monthNames": [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ],
                    "firstDay": 1
                },

                singleDatePicker: true,
                showDropdowns: true

            });


            if ($('#dateHasta').length > 0)$('#dateHasta').daterangepicker({

                    "locale": {
                    "format": "MM/DD/YYYY",
                    "separator": " / ",
                    "applyLabel": "Apply",
                    "cancelLabel": "Cancel",
                    "fromLabel": "From",
                    "toLabel": "To",
                    "customRangeLabel": "Custom",
                    "daysOfWeek": [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    "monthNames": [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ],
                    "firstDay": 1
                },

                singleDatePicker: true,
                showDropdowns: true
            });

             if ($('#solicitarRecarga').length > 0)$('#solicitarRecarga').mask('000,000,000,000,000',{ reverse: true });

            <?php
            if(MODULO == 'inicio'){
            ?>

            // AQUI VA EL INICIO DEL DATATABLE!
                
            <?php
            }
            else{ ?>

             if ($('#example').length > 0) $('#example').DataTable({

                responsive: true,
                pageLength: 25,
                "order"   : [ 4, 'DESC' ],
                "language": {
                    "sProcessing":     "Procesando...",
                    "sLengthMenu":     "Mostrar _MENU_ registros",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "Ningún dato disponible en esta tabla",
                    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix":    "",
                    "sSearch":         "Buscar:",
                    "sUrl":            "",
                    "sInfoThousands":  ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst":    "Primero",
                        "sLast":     "Último",
                        "sNext":     "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    }
                }
            });


            <?php } ?>



        });

        $('[data-toggle="tooltip"]').tooltip();
    </script>
    <script src="js/lib/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>


    <!-- Atenea 1.5 -->

    <?php if(MODULO == 'user'): ?>
    <script type="text/javascript" src="js/tabla_user.js?<?=time();?>"></script>
    <script type="text/javascript" src="js/init_usuarios.js?<?=time();?>"></script>

    <?php endif ?>

    <?php if(MODULO == 'tablas'): ?>
    <script type="text/javascript" src="js/tabla_prefix.js"></script>
    <?php endif ?>

    <?php if(MODULO == 'CS_reportes'): ?>
    <script type="text/javascript" src="js/tabla_reporte_cs.js"></script>
    <?php endif ?>

    <?php if(MODULO == 'cabinas'): ?>
    <script type="text/javascript" src="js/cabinas.js?<?=time();?>"></script>
    <?php endif ?>

    <?php if(MODULO == 'clickstore'): ?>
    <script type="text/javascript" src="js/clickstore.js?<?=time();?>"></script>
    <?php endif ?>

    <?php if( $this->sessionGet("clickstore") == "1" ): ?>

    	<script type="text/javascript" src="js/ventas_clickstore.js?<?=time();?>"></script>

	<?php endif ?>


<script>

var operador = {};
operador['1']="Tigo";
operador['2']="Claro";
operador['3']="Avantel";
operador['4']="Directv";
operador['5']="Exito";
operador['6']="Movistar";
operador['7']="Uff";
operador['8']="Paquete TIGO";
operador['9']="Virgin";
operador['10']="Etb";
operador['11']="Une4g";
operador['12']="Une";
operador['13']="Axeso_cash";
operador['14']="Paquete Claro";
operador['15']="Paquete Virgin";
operador['16']="Flash Mobile";
operador['19']="Paquete Movistar";
operador['20']="Conectame";
operador['21']="SipMovil";
operador['22']="Comunicamos más";
operador['23']="PaqueConectame";
operador['24']="PaqueSipmovil";


        var servicios = {};
            //Claro
            servicios['310'] = 'claro';
            servicios['311'] = 'claro';
            servicios['312'] = 'claro';
            servicios['313'] = 'claro';
            servicios['314'] = 'claro';
            servicios['320'] = 'claro';
            servicios['321'] = 'claro';
            servicios['322'] = 'claro';
            servicios['323'] = 'claro';
            //Movistar
            servicios['315'] = 'movistar';
            servicios['316'] = 'movistar';
            servicios['317'] = 'movistar';
            servicios['318'] = 'movistar';
            //Tigo
            servicios['300'] = 'tigo';
            servicios['301'] = 'tigo';
            servicios['302'] = 'tigo';
            //Uff
            servicios['303'] = 'uff';
            servicios['304'] = 'uff';
            //Virgin
            servicios['319'] = 'virgin';
            //Directv
            servicios['00'] = 'directv';
            //Une
            servicios['3042'] = 'une';
            //Avantel
            servicios['350'] = 'avantel';




    function paquetigo(){
        comprarPaquete({operador:'tigo',n_tigo:$("#n_tigo").val()})
    }

    function paqueclaro(){
        comprarPaquete({operador:'claro',n_claro:$("#n_claro").val()});
    }

    function paqueMovis(){
        comprarPaquete({operador:'movistar',n_movistar:$("#n_movistar").val()});
    }

function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

    function comprarPaquete(datos){
        var idPaquete= $("input[name=\"paquete\"]:checked").val();

        if(idPaquete == undefined){
            alert("Seleccione un paquete");
        } else {

            var operador_confirm = '';
            if( datos.operador=='tigo' ){ operador_confirm = datos.n_tigo }
            if( datos.operador=='claro' ){ operador_confirm = datos.n_claro }
            if( datos.operador=='movistar' ){ operador_confirm = datos.n_movistar }

             var r = confirm("POR FAVOR, Antes de realizar la recarga confirmar:\n\n1. MONTO \n2. NÚMERO: "+ operador_confirm + "\n3. OPERADOR: "+capitalizeFirstLetter(datos.operador));

            datos.paquete = idPaquete;

             if( r == true ) {
                 $.post("?ajax_recarga",datos).done(function(data){
                        $('.close-recarga-electronica').click();

                        var data2 = JSON.parse(data);
                        $.notify({
                            title: "<strong>Mensaje PAQUETICO</strong>",
                            message: data2.mensaje
                        });

                 });
            }

            clearRadios();
            
        }
    }

    function clearRadios(){
        $("input[name=\"paquete\"]:checked").prop('checked', false);
    }

    function changeNumber(val) {
        if(val.length > 2){
             var prefix = "";
            if(val.length > 3 && val.substr(0,4) == "3042"){
                prefix = val.substr(0,4); 
            }else if(val.substr(0,2) == "00"){
                prefix = val.substr(0,2); 
            }else{
                prefix = val.substr(0,3); 
            }

            
            var mId = "#check-det-"+servicios[prefix];
            if($(mId).length > 0) {
                $(mId).click();
            }else{console.log(" SIN SERVICIO "+val);}
        }
    }


    function setAmmount(val){
        $("#monto_recarga").val(val);
    }

    $('.recargaNew').click( function() {

        $('#modalRecarga').modal();

    });

    $('.close-recarga-electronica').click(function() {
        $('#formNewRecarga')[0].reset();
        $('#modalRecarga').modal('hide');
    });



    $('#save-recarga-electronica').click( function() {

        if($('#n_recarga').val().length<6) return 0;

        var pesos = $('#monto_recarga').val();
        if( parseInt(pesos.replace(",", "")) < 1000 || parseInt(pesos.replace(",", "")) == "") {

            alert("El monto minimo para recargar es de 1.000$ .");

        }   else {

            var r = confirm("POR FAVOR, Antes de realizar la recarga confirmar:\n\n1. MONTO: "+ parseFloat(pesos).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') +"$\n2. NÚMERO: "+ $('#n_recarga').val() + "\n3. OPERADOR: "+operador[$('input[name=operador]:checked').val()]); 

            if( r == true ) {

                /*
                var datos = $('#formNewRecarga').serialize();
                var link = "?ajax_recarga";

                $.post(link,datos).done(function(data){
                    
                    $('.close-recarga-electronica').click();

                    var data2 = JSON.parse(data);
                    $.notify({
                        title: "<strong>Mensaje RECARGA</strong>",
                        message: data2.mensaje
                    });

                });
                */

                var datos = $('#formNewRecarga').serialize();
                var link = "?ajax_recarga";
                $.ajax({

                    type: "POST",
                    url: link,
                    data: datos,
                    dataType: "json"

                }).done(function( data ) {

                    $('.close-recarga-electronica').click();
                    $.notify({

                        title: "<strong>Mensaje RECARGA</strong>",
                        message: data.mensaje

                    });

                });


            } else { }

            
        }

    });

    
</script>
</body>
</html>
