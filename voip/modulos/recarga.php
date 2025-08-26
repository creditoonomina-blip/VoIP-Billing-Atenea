<?php

if ($this->logeado(true)) {

$this->Vista("pagos");

$u = $this->getData("SELECT * FROM usuarios where id='".$this->sessionGet("id")."'",true);

foreach($u as $r) {
$email=$r['correo'];
$ide=$r['id'];
$name=$r['nombre'];
} 


$this->contenido = " <center><h3> Recargar saldo </h3></center> ";
$this->contenido .= " <hr> ";
//$this->contenido .= " <br><br> ";
$this->contenido .= " ";

$userForm = array(
				// tabla a manejar (SQL)
				'tabla' => 'reporte_pagos',
				// Atributos del formulario. <form>
				'form' => array('action'=>(isset($_GET['u']) ? "?".MODULO."&u=".$_GET['u'] : "?".MODULO)),
				// campos del formulario
				'Tipo de Pago' => array('name'=>'tipo', 'class'=>'form-control',   'type'=>'select', 'onchange'=>'credito(this.value);' , 'style'=>'width:100%;margin-right:10px', 'required'=>'required' ,'data'=>$this->getData("SELECT id,descripcion FROM tipo_pago WHERE 1;")),
				'Banco' => array('name'=>'banco', 'type'=>'text','id'=>'banco', 'class'=>'form-control',  'style'=>'width:100%;margin-right:10px', 'placeholder'=>'Entidad Bancaria',  'required'=>'required', 'value'=>'',),
				'Monto' => array('name'=>'monto', 'type'=>'text', 'class'=>'form-control',   'style'=>'width:100%;margin-right:10px', 'placeholder'=>'Ingrese Monto',  'required'=>'required', 'value'=>'',),
				'Fecha' => array('name'=>'fecha', 'type'=>'hidden', 'id'=>'fecha', 'class'=>'form-control',  'style'=>'width:100%;margin-right:10px', 'required'=>'required', 'value'=>''.$this->hora("mysql").'',),
				'# de Transacción' => array('name'=>'transaccion', 'id'=>'transaccion', 'class'=>'form-control',  'style'=>'width:100%;margin-right:10px', 'placeholder'=>'Numero de Transferencia', 'type'=>'text', 'required'=>'required', 'value'=>'',),
				'estado' => array('name'=>'estado', 'type'=>'hidden', 'id'=>'estado', 'class'=>'form-control',  'required'=>'required', 'value'=>'0'),
				
			);

$de = $this->makeAlienForm($userForm);
$this->contenido .= "<center> <h3 style='color:red;'> Reporte de Pagos Manual</H3> </center> ";
$this->contenido .= " <br><div style='text-align:left'> ".$de."</div><br> ";
$this->contenido .= " ";

}


?>

