<?php 
ini_set("display_errors",1);

if ($this->logeado(true)) {
 
$this->Vista("pagos"); 
$u = $this->getData("SELECT * FROM usuarios where id='".$this->sessionGet("id")."'",true);

foreach($u as $r) {
  $email=$r['correo'];
  $ide=$r['id'];
  $name=$r['nombre'];
}


$hcont = " <center><h3> Pagos </h3></center> ";
$hcont .= " <hr> ";
$hcont .= '<center> <ul id="sliderTab" class="nav nav-tabs ul-edit">
                            <li class="active"><a  onclick="ver_reporte();"  href="#alert-tab" data-toggle="tab">Reportar Pago</a></li>
                            <li class=""><a  onclick="ver_historial()" href="javascript:ver_historial();" data-toggle="tab">Historial de Pagos </a></li>
                           
                          
                        </ul>  </center> ';


$hcont .= " <hr> ";

//$hcont .= " <br><br> ";
$hcont .= " ";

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
      //  '' => array('name'=>'iduser', 'type'=>'hidden', 'class'=>'form-control',  'required'=>'required', 'value'=>$this->sessionGet("id")),
        'estado' => array('name'=>'estado', 'type'=>'hidden', 'id'=>'estado', 'class'=>'form-control',  'required'=>'required', 'value'=>'0'),
        
      );



///////////////////////////
///
///VALIDAR CREDITOS
///
//////////////////////////

if (isset($_POST['tipo'])) {

  $field = $_POST['tipo'];

  if ($field=='1') {


  $field_monto=$_POST['monto'];
  $info= $this->getData("SELECT credito,correo,credito_activo FROM usuarios where id='".$this->sessionGet("id")."'",true);

  foreach($info as $creditos) {
    $limite_credito=$creditos['credito'];
    $email_credito=$creditos['correo'];
    $credito_activo=$creditos['credito_activo'];
  }


  $field_monto_total=$field_monto+$credito_activo;




  if ($limite_credito==0) {
    $this->mensaje = "Estimado Cliente el monto de credito solicitado es de ".$field_monto."";
    $nada="";
    $titulo_o="Credito por Aprobar - Reporte de Pago";
    $asunto_o="Solicitud de Credito por parte de ".$name."";
    $mensaje_o="El usuario posee un credito de ".$limite_credito." y deseea agregar ".$field_monto.". <br><br>
          <b> Nombre:</b> ".$name." <br>     
          <b> Email:</b> ".$email_credito." <br>
          <b> Tipo de Pago:</b> Credito <br>    
          <b> Limite de Credito:</b> ".$limite_credito." <br>   
          <b> Monto:</b> ".$_POST['monto']." <br>
          <b> Fecha:</b> ".$_POST['fecha']." <br>
          <b> Estado:</b> En Espera de Aprobaci&#243;n. <br><br>";
    $p=$this->email_simple($email_credito,$mensaje_o,$titulo_o,$asunto_o,$nada);
  }


  }

}




$hcont .= '<div style="display:" id="ver_reporte" >';

$de = $this->makeAlienForm($userForm);
$hcont .= "<center> <h3 style='color:red;'> Reporte de Pagos Manual</H3> </center> ";
$hcont .= " <br><div style='text-align:left'> ".$de."</div><br> ";
$hcont .= " ";

$hcont .= "</div>";

//validacion post insert enviar correo.


if((isset($this->mensaje) AND $this->mensaje == INSERTADO_MSG) OR $this->sessionGet("mensaje") == INSERTADO_MSG){
$id_tipo=$_POST['tipo'];

$usuarios = $this->getData("SELECT * FROM usuarios where id='".$this->sessionGet("id")."'",true);
$tpago=$this->getData("SELECT * FROM tipo_pago WHERE id='".$id_tipo."'",true);

foreach($tpago as $rows) {
  $tipo_pago=$rows['descripcion'];
}

foreach($usuarios as $row) {
  $name=$row['nombre'];
  $tlf=$row['tlf'];
  $correo=$row['correo'];
  $credit=$row['credito'];
}


if ($tipo_pago=="Solicitud de creditos") {  
  $variable="";
}else{
  $variable="   
        <b> Banco:</b> ".$_POST['banco']." <br>
        <b> Transacci&#243;n:</b> ".$_POST['transaccion']." <br>";
}

  $nada="";
  $titulo_o="Resumen del Reporte de Pago";
  $asunto_o="Reporte de Pago por parte de ".$name."";
  $mensaje_o="A continuaci&#243;n se muestra el resumen del reporte de pago: <br><br>
        <b> Nombre:</b> ".$name." <br>
        <b> T&#233;lefono:</b> ".$tlf." <br>
        <b> Email:</b> ".$correo." <br>
        <b> Tipo de Pago:</b> ".$tipo_pago." <br> 
        ".$variable."     
        <b> Monto:</b> ".$_POST['monto']." <br>
        <b> Fecha:</b> ".$_POST['fecha']." <br>
        <b> Estado:</b> En Espera de Aprobaci&#243;n. <br><br>";


  if ($credit=='0' or $_POST['estado']=='1') {


  }else{
    $o=$this->email_simple($correo,$mensaje_o,$titulo_o,$asunto_o,$nada);
  }


}


$hcont .= '</div>';
$hcont .= " <hr> ";


$this->contenido = $hcont;



}





?>

