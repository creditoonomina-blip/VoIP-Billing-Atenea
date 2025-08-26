<?php
die();
$merchantId = PAYU_MERCHANT_ID;
$ApiKey = PAYU_API_KEY;
$referenceCode = ;
$accountId = PAYU_ACCOUNT_ID;
$description = "Compra de saldo SomosClick";
$amount = "20000";
$tax = "0";
$taxReturnBase = "0";
$currency = "COP";
$signature = md5($ApiKey."~".$merchantId."~".$referenceCode."~".$amount."~".$currency);
$test = "0";
$buyerEmail = $this->sessionGet("id");

?>

<form method="post" action="https://checkout.payulatam.com/ppp-web-gateway-payu/">
	<input name="merchantId"    type="hidden"  value="<?=$merchantId;?>"   >
	<input name="accountId"     type="hidden"  value="<?=$accountId;?>" >
	<input name="description"   type="hidden"  value="<?=$description;?>"  >
	<input name="referenceCode" type="hidden"  value="<?=$referenceCode;?>" >
	<input name="amount"        type="hidden"  value="<?=$amount;?>"   >
	<input name="tax"           type="hidden"  value="<?=$tax;?>"  >
	<input name="taxReturnBase" type="hidden"  value="<?=$taxReturnBase;?>" >
	<input name="currency"      type="hidden"  value="<?=$currency;?>" >
	<input name="signature"     type="hidden"  value="<?=$signature;?>">
	<input name="test"          type="hidden"  value="<?=$test;?>" >
	<input name="buyerEmail"    type="hidden"  value="<?=$buyerEmail;?>" >
	<input name="responseUrl"    type="hidden"  value="https://atenea.somosclick.com.co/?getPayuResponse" >
	<input name="confirmationUrl"    type="hidden"  value="https://atenea.somosclick.com.co/?confirmPayU" >
	<input name="Submit"        type="submit"  value="Enviar" >
</form>


