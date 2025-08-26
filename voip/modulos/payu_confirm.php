<?php

//var_dump($_GET);

//die();

$response_code_pol=$_REQUEST['response_code_pol'];
$phone=$_REQUEST['phone'];
$additional_value=$_REQUEST['additional_value'];
$test=$_REQUEST['test'];
$transaction_date=$_REQUEST['transaction_date'];
$cc_number=$_REQUEST['cc_number'];
$cc_holder=$_REQUEST['cc_holder'];
$error_code_bank=$_REQUEST['error_code_bank'];
$billing_country=$_REQUEST['billing_country'];
$bank_referenced_name=$_REQUEST['bank_referenced_name'];
$description=$_REQUEST['description'];
$administrative_fee_tax=$_REQUEST['administrative_fee_tax'];
$value=$_REQUEST['value'];
$administrative_fee=$_REQUEST['administrative_fee'];
$payment_method_type=$_REQUEST['payment_method_type'];
$office_phone=$_REQUEST['office_phone'];
$email_buyer=$_REQUEST['email_buyer'];
$response_message_pol=$_REQUEST['response_message_pol'];
$error_message_bank=$_REQUEST['error_message_bank'];
$shipping_city=$_REQUEST['shipping_city'];
$transaction_id=$_REQUEST['transaction_id'];
$sign=$_REQUEST['sign'];
$tax=$_REQUEST['tax'];
$payment_method=$_REQUEST['payment_method'];
$billing_address=$_REQUEST['billing_address'];
$payment_method_name=$_REQUEST['payment_method_name'];
$pse_bank=$_REQUEST['pse_bank'];
$state_pol=$_REQUEST['state_pol'];
$date=$_REQUEST['date'];
$nickname_buyer=$_REQUEST['nickname_buyer'];
$reference_pol=$_REQUEST['reference_pol'];
$currency=$_REQUEST['currency'];
$risk=$_REQUEST['risk'];
$shipping_address=$_REQUEST['shipping_address'];
$bank_id=$_REQUEST['bank_id'];
$payment_request_state=$_REQUEST['payment_request_state'];
$customer_number=$_REQUEST['customer_number'];
$administrative_fee_base=$_REQUEST['administrative_fee_base'];
$attempts=$_REQUEST['attempts'];
$merchant_id=$_REQUEST['merchant_id'];
$exchange_rate=$_REQUEST['exchange_rate'];
$shipping_country=$_REQUEST['shipping_country'];
$installments_number=$_REQUEST['installments_number'];
$franchise=$_REQUEST['franchise'];
$payment_method_id=$_REQUEST['payment_method_id'];
$extra1=$_REQUEST['extra1'];
$extra2=$_REQUEST['extra2'];
$antifraudMerchantId=$_REQUEST['antifraudMerchantId'];
$extra3=$_REQUEST['extra3'];
$nickname_seller=$_REQUEST['nickname_seller'];
$ip=$_REQUEST['ip'];
$airline_code=$_REQUEST['airline_code'];
$billing_city=$_REQUEST['billing_city'];
$pse_reference1=$_REQUEST['pse_reference1'];
$reference_sale=$_REQUEST['reference_sale'];
$pse_reference3=$_REQUEST['pse_reference3'];
$pse_reference2=$_REQUEST['pse_reference2'];




$ApiKey = PAYU_API_KEY;

$auxVal = $value - floor($value) * 100;
if($auxVal % 10 == 0){
    $new_value = number_format($value, 1, '.', '');
}else{
    $new_value = number_format($value,2,'.','');
}

$firma_cadena = "$ApiKey~$merchant_id~$reference_sale~$new_value~$currency~$state_pol";

$firmacreada = md5($firma_cadena);

if($firmacreada == $sign){
    if($state_pol == 4){

       
        $tipo_pago = $this->getData("SELECT 0,tipo_pago FROM balance_pago  WHERE nota = 'Pago Payu [$reference_sale]';",true)[0];

        $monto_pago = $value;

        

        if($tipo_pago == "voip"){

            $d = $this->getData("SELECT 0 as id,balance,credito,tlf FROM usuarios WHERE correo = '$email_buyer';",true)[0];

            $saldo = $d['balance'];
            $credito = $d['credito'];

            if($credito > 0){
                if($credito > $monto_pago){
                    $credito -= $monto_pago;
                    $balance = $saldo; 
                }elseif($credito < $monto_pago){
                    $credito = 0;
                    $balance = $saldo + ($monto_pago-$credito);
                }else{
                    $credito = 0;
                    $balance = $saldo;
                }
            }else{
                    $balance = $saldo;
                }

            $this->execMysql("UPDATE usuarios SET balance = balance+$value, ultimo_saldo = balance+$value, saldo_notificado=0  WHERE correo = '$email_buyer' LIMIT 1");


        }elseif($tipo_pago == "recargas"){

            $d = $this->getData("SELECT 0 as id,balance_electronica,credito_electronica,tlf FROM usuarios WHERE correo = '$email_buyer';",true)[0];
           
            $saldo = $d['balance_electronica'];
            $credito = $d['credito_electronica'];

            if($credito > 0){
                if($credito > $monto_pago){
                    $credito -= $monto_pago;
                    $balance = $saldo; 
                }elseif($credito < $monto_pago){
                    $credito = 0;
                    $balance = $saldo + ($monto_pago-$credito);
                }else{
                    $credito = 0;
                    $balance = $saldo;
                }
            }else{
                    $balance = $saldo;
                }

            $this->execMysql("UPDATE usuarios SET balance_electronica = $balance, credito_electronica = $credito, ultimo_saldo = balance+$value WHERE correo = '$email_buyer' LIMIT 1");



        }elseif($tipo_pago == "giros"){


            $d = $this->getData("SELECT 0 as id,deuda_giros,credito,tlf FROM usuarios WHERE correo = '$email_buyer';",true)[0];
            $saldo = number_format($d['balance'],2);
            $credito = number_format($d['credito'],2);

            if($credito > 0){
                if($credito > $monto_pago){
                    $credito -= $monto_pago;
                    $balance = $saldo; 
                }elseif($credito < $monto_pago){
                    $credito = 0;
                    $balance = $saldo + ($monto_pago-$credito);
                }else{
                    $credito = 0;
                    $balance = $saldo;
                }
            }else{
                    $balance = $saldo;
                }


            $this->execMysql("UPDATE usuarios SET balance = balance+$value, ultimo_saldo = balance+$value WHERE correo = '$email_buyer' LIMIT 1");

        }

        $this->execMysql("UPDATE balance_pago SET estado = 1 WHERE nota = 'Pago Payu [$reference_sale]'");

        $d = $this->getData("SELECT 0 as id,balance,credito,tlf FROM usuarios WHERE correo = '$email_buyer';",true)[0];

        $saldo = number_format($balance,2);
        $credito = number_format($credito,2);
        $value = number_format($value,2);

        $mensaje = "SomosClick le informa que se ha registrado un pago de $value\$, Su saldo:$saldo\$ con un credito de:$credito\$";
        $numero = $d['tlf'];

        $this->sendSMS($numero,$mensaje);

    }else{

        $this->execMysql("UPDATE balance_pago SET estado = -1 WHERE nota = 'Pago Payu [$reference_sale]'");
        $d = $this->getData("SELECT 0 as id,balance,credito,tlf FROM usuarios WHERE correo = '$email_buyer';",true)[0];

        $mensaje = "SomosClick le informa que su pago no pudo ser procesado";
        $numero = $d['tlf'];

        $this->sendSMS($numero,$mensaje);
    }
}

    $fichero = 'x.html';
    
    $actual = file_get_contents($fichero);
    $actual .= "<br><hr><br>";

    $actual .= $sign.'=='.$firmacreada.' : ';
    foreach ($_REQUEST as $key => $value) {
        $actual .= "$key=$value<br>";
    }
    $actual .= "

    ";
    
    file_put_contents($fichero, $actual);

echo $actual;

die();
