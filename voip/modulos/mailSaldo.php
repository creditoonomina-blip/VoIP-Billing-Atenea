<?php

$idUser = $_GET['idUser'];

$d = $this->getData("SELECT 0 as id,correo,nombre,balance,credito,tlf FROM usuarios WHERE id = $idUser;",true)[0];
$nombre = $d['nombre'];

$headMsj = "Estimado, <b>$nombre</b>";

$mensaje = "De acuerdo con la información que nos ha dado nuestra plataforma, su saldo se culminara en los próximos días. <br>
No dejes de disfrutar los beneficios que te damos y recarga tu cuenta haciendo <a href=\"".RUTA_BASE."?historial\">click aquí</a>.<br>

<br>
";

$saldo = number_format($d['balance'],2);
$credito = number_format($d['credito'],2);
$mensaje = "SomosClick le informa que su cuenta tiene bajo saldo:$saldo\$ con un credito de: $credito\$";
$numero = $d['tlf'];

$this->sendSMS($numero,$mensaje);

$this->execMysql("UPDATE usuarios SET saldo_notificado = 1 WHERE id = $idUser;");
$this->email_simple($d['correo'],$mensaje,$headMsj,"Tu saldo","info@somosclick.com");

die("ok");

//$this->email_simple("jhoubert.r@gmail.com","Pruebas de correo de atenea somosclick","Probando","Notificacion","");
