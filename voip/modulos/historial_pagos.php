<?php

/************************MANUL DE JHOUBERT LOL


$this->Vista("null"); <--- no carga template para usar json, y cosas asi
$this->Vista("archivo"); <--- carga el contenido de "archivo.php" dentro de la carpeta vistas
$this->Vista("default"); <--- default.php  = echo $this->contenido;
$this->logeado() <-- devuelve true o false  si esta logeado o no
$this->isUser(1,2); <-- Devuelve TRUE si el usuario es tipo 1 o 2, si no devuelve false.


Si dentro de un modulo haces: echo "Hola"; saldra el hola al inicio de la pagina, antes del html...

loremp ipsums

*************************************************/


if ($this->logeado(true)) {


$this->Vista("default");

$u = $this->getData("SELECT * FROM usuarios where id='".$this->sessionGet("id")."'",true);

foreach($u as $r) {
$email=$r['correo'];
$ide=$r['id'];
$name=$r['nombre'];
}

$fechaXX = date('d-m-Y');
$hcont = " <center><h3> Historial de Pagos </h3></center> ";
$hcont .= " <hr> ";


$hcont .= '<center><form name="" method="POST" action=""> ';
$hcont .= ' Desde: &nbsp; &nbsp; &nbsp; <input type="date" name="ini" placeholder="dia-mes-año" value="'.$fechaXX.'" required>
					Hasta: &nbsp; &nbsp; &nbsp; <input type="date" name="fin" placeholder="año-mes-dia" value="'.$fechaXX.'" required>
					<input type="submit" class="btn btn-success" value="Consultar"> ';
$hcont .= '</form> </center> ';

$LOL = array(
    'user'=>array('titulo'=>'Usuario'),
    'tipo'=>array('titulo'=>'Tipo de Pago'),

    'banco'=>array(''=>'-'),

    'transaccion'=>array(''=>'-'),

    'tipo'=>array('0'=>'<b>PAGO MANUAL</b>','1'=>'<b>CREDITO</b>','2'=>'<b>AUTOMATICO</b>'),

    'estado'=>array('0'=>'<b><font color="blue">REPORTADO</font></b>','1'=>'<b><font color="green">APROBADO</font></b>','2'=>'<b><font color="red">RECHAZADO</font></b>'),


    );


$hcont .= " ";
$user=$this->sessionGet("id");




if (isset($_POST['ini'])) {


$ini=$_POST['ini'];
$fin=$_POST['fin'];

	if(strpos($_POST['ini'], "-") !== false) 
					$delimiter = "-";
				else
					$delimiter = "/";

				$fini = explode($delimiter,trim($_POST['ini']));
				$fend = explode($delimiter,trim($_POST['fin']));

				if(strlen($fini[0]) == 4){

					$fecha1 = $fini[0].'-'.$fini[1].'-'.$fini[2]." 00:00:00"; 
				}
				else{
					$fecha1 = $fini[2].'-'.$fini[1].'-'.$fini[0]." 00:00:00"; 
				}

				if(count($fend) == 3){
						if(strlen($fend[0]) == 4){
							$fecha2 = $fend[0].'-'.$fend[1].'-'.$fend[2]." 23:59:59"; 
						}
						else{
							$fecha2 = $fend[2].'-'.$fend[1].'-'.$fend[0]." 23:59:59"; 
						}
				}else{
					if(strlen($fini[0]) == 4){

					$fecha2 = $fini[0].'-'.$fini[1].'-'.$fini[2]." 23:59:59"; 
					}
					else{
						$fecha2 = $fini[2].'-'.$fini[1].'-'.$fini[0]." 23:59:59"; 
					}
				}


//$hcont .= " <br><br> ";

$uu = "";
if(!$this->isUser(1))
$uu = " and  iduser='$user'";

$query="SELECT `tipo`, `banco`, `monto`, `fecha`, `transaccion`, `estado`FROM `reporte_pagos` where fecha >= '$fecha1' and fecha <= '$fecha2' $uu  ORDER BY FECHA DESC  LIMIT ".$this->paginacion(10)."";
$Qdata = $this->getData($query,true);


$datos=$this->arrayTable($Qdata,1,$LOL,'table-hover table-striped');
$hcont .= " <br> ".$datos."<br> ";

	# code...
}else{
	$uu = "";
	if(!$this->isUser(1)) $uu = " and  iduser='$user'";

	$query="SELECT `tipo`, `banco`, `monto`, `fecha`, `transaccion`, `estado`FROM `reporte_pagos` where 1 $uu  ORDER BY FECHA DESC  LIMIT ".$this->paginacion(10)."";
	$Qdata = $this->getData($query,true);


	$datos=$this->arrayTable($Qdata,1,$LOL,'table-hover table-striped');
	$hcont .= " <br> ".$datos."<br> ";

}








$hcont .= " <hr> ";




$this->contenido = $hcont;



}





?>

