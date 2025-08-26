<?php

$merchantId = PAYU_MERCHANT_ID;
$ApiKey = PAYU_API_KEY;
$currency = "COP";

$referenceCode = $_REQUEST['ref'];
$amount = $_REQUEST['monto'];
$signature = md5($ApiKey."~".$merchantId."~".$referenceCode."~".$amount."~".$currency);

$idUsr = $this->sessionGet("id");

$tipo_pago = $_REQUEST['tipo_pago'];

$campos = "(NULL, '$amount', '0', '$amount', 'Pago Payu [$referenceCode]', 0,'$tipo_pago', CURRENT_TIMESTAMP, '$idUsr')";

$this->execMysql("INSERT INTO `asterisk`.`balance_pago` (`id`, `saldo`, `credito`, `pagos`, `nota`, `estado`, `tipo_pago`, `fecha`, `iduser`) VALUES $campos");


die($signature);
?>

