<?php

$this->Vista("null");

if(!$this->isUser(1,2)){die("No tiene permisos para acceder");}

$uData = $this->getData("SELECT 
	usr.id, usr.nombre,usr.usuario,usr.correo,usr.tlf,usr.direccion,usr.fecha_registro,FORMAT(usr.balance, 2) as 'balance',FORMAT(usr.credito,2) as 'credito',tar.nombre as tarifa, usr.enrutamiento, usr.imagen, usr.id_grupo FROM usuarios as usr, grupos_tarifa as tar where usr.id = '".$_GET['id']."' AND usr.tarifa = tar.id LIMIT 1",FULLROWS);

$enrutamiento="";
$grupo = "";

is_array($uData) && $enrutamiento = $this->getData("SELECT 0,nombre FROM grupos_enrutamiento WHERE id = '".$uData[$_GET['id']]['enrutamiento']."'")[0];


$grupo = $this->getData("SELECT nombre from `tipo_usuarios` WHERE id_grupo = '".$uData[$_GET['id']]['id_grupo']."'", true)[0];


$uData = $uData[$_GET['id']];
unset($uData['id']);

$cData = $this->getData("SELECT user as cuenta, secret as clave, concat('900',id) as 'Numero SIP',id as x FROM cuentas WHERE usuario='".$_GET['id']."';",FULLROWS);

$rep=array();

			include("getSIPS.php");
            if(is_array($proveedoresT4)){
                $rep['cuenta'] = $proveedoresT4;
            }

            $rep['x'] = array('formato'=>'<a class="btn btn-warning-outline btn-sm" href="javascript:verCuentas(\'{field}\',\''.$_GET['id'].'\');"><i class="fa fa-edit"></i></a> <a class="btn btn-danger-outline btn-sm" href="javascript:delCuenta(\'{field}\',\''.$_GET['id'].'\',this);" id="dei{field}"><i class="fa fa-times"></i></a>', 
            	'titulo'=>'-');



?>
<style>
	.bgmodal{

		background-color: grey;



	}
</style>

<div class="container-fluid"><br><br>
	<div class="row">
		<div class="col-md-4 text-center">
			<img src=" <?php echo $uData['imagen']; ?>" width="130px" height="130px" class="img-circle img-thumbnail"><br><br>
			<b><?php echo $uData['nombre']; ?></b><span class="pos-demo"></span>
		</div>
		<div class="col-md-8">
			<h2>Cuentas SIP <span class="resp" id="respI" style="display:none"></span></h2><span  class="resp" id="respT" style="display:none"></span>
			<?php echo $this->arrayTable($cData,1,$rep); ?>
			<br><a href="javascript:verCuentas('0','<?=$_GET['id'];?>');" title="Agregar cuenta SIP" class="btn btn-primary-outline btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Agregar cuenta SIP</a>
		</div>
	</div>
	<div class="row"><br><br>
		<div class="col-md-6" >
		<label class="label label-default">Usuario:</label> <b><?php echo $uData['usuario'];?></b><br><br>
			<label class="label label-default">Correo:</label> <b><?php echo $uData['correo'];?></b><br><br>
			<label class="label label-default">Telf.:</label> <b><?php echo $uData['tlf'];?></b><br><br>
			<label class="label label-default">Dirección:</label> <b><?php echo $uData['direccion'];?></b><br><br>
			<label class="label label-default">Fecha Creación:</label> <b><?php echo $uData['fecha_registro'];?></b><br><br>
		</div>
		<div class="col-md-6">
			<label class="label label-default">Balance:</label> <b><?php echo $uData['balance'];?>$</b><br><br>
			<label class="label label-default">Credito:</label> <b><?php echo $uData['credito'];?>$</b><br><br>
			<label class="label label-default">Ruta:</label> <b><?php echo $enrutamiento;?></b><br><br>
			<label class="label label-default">Tarifa:</label> <b><?php echo $uData['tarifa'];?></b><br><br>
			<label class="label label-default">Tipo Usuario:</label> <b><?php echo $grupo['nombre'];?></b><br><br>
		</div>
	</div>
</div>


















