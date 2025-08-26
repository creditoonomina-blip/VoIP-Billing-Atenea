<?php
/*
*       Veflat, C.A
*
* Modulo: Usuarios
* Autor: Jhoubert Rincon
* Modificado: Gianfranco Giordano
* Framework v0.7
*
*
*/

$this->Vista("null");
$this->logeado(true);

require_once('/var/lib/asterisk/agi-bin/phpagi-2.20/phpagi-asmanager.php');

$reload = false;
$escribir = false;
if(isset($_GET['nuevo'])){
    unset($_POST['id']);
    if($_POST['modo']==1){ // MODO SIP
        $_POST['host']="dynamic";
        
    }elseif($_POST['modo']==2){ // MODO IP

    }else{
        die("m0 error");
    }

    if($this->insertData($_POST,"cuentas")){
        echo "Cuenta creada";
        $escribir = true;
    }else{
        echo "error";
    }


}elseif(isset($_GET['editar'])){

    if($_POST['modo']==1){ // MODO SIP
        $_POST['host']="dynamic";
    }elseif($_POST['modo']==2){ // MODO IP

    }else{
        die("m1 error");
    }

    $idEdit=$_POST['id'];
    unset($_POST['id']);
    $reload = $this->getData("SELECT 'user',user FROM cuentas WHERE id='".$id."' LIMIT 1;")['user'];
    if($this->updateData($_POST,"cuentas", $idEdit)){
        echo "Cuenta actualizada";
        $escribir = true;
    }else{
        $reload = false;
        echo "error";
    }


}elseif(isset($_GET['del'])){
    $ux0 = "";//"AND iduser = '".$this->sessionGet("id")."'";
    $idcuenta=$_POST['cuenta'];
    $iduser=$_POST['usuario'];
    $reload = $this->getData("SELECT 'user',user FROM cuentas WHERE id='".$idcuenta."' AND usuario='".$iduser."' LIMIT 1;")['user'];
    $delQry = "DELETE FROM cuentas WHERE id='".$idcuenta."' AND usuario='".$iduser."' $ux0 LIMIT 1";
    if($this->execMysql($delQry)){
        echo "Se ha eliminado la cuenta correctamente.";
        $escribir = true;
    }else{
        echo "Error.";
        $reload = false;
        $escribir = false;
    }

}else{
    die("Error.");
}



if($escribir OR $reload){
    $sipData = $this->getData("SELECT * FROM cuentas WHERE 1",true);
    $c = "";
    if(is_array($sipData)){
        foreach ($sipData as $row_n => $row_data) {
            $usuario = $row_data['user'];
            $modo = $row_data['modo'];
            $secret = $row_data['secret'];
            $nat  = $row_data['nat'];
            $host =  $row_data['host'];
            $codecs =  (empty($row_data['codecs']) ? 'all' : $row_data['codecs']);

            if($codecs != 'all'){
                $cod = explode(',', $codecs);
                $codecs = "disallow=all";
                foreach ($cod as $key => $value) {
                    $codecs .= "\r\nallow = $value";
                }
            }else{
                $codecs = "disallow=all\r\nallow=g729\r\nallow=g723\r\nallow=ulaw\r\nallow=alaw";
            }

            $calllimit = $row_data['calllimit'];

            if($modo == 1){
                $c.="\n\n[$usuario]\nhost=$host\nfromdomain=$host\naccountcode=$usuario\n$codecs\ndirectmedia=no\ncontext=redvoz\ndtmfmode=RFC2833\ninsecure=no\nnat=$nat\nqualify=yes\ntype=friend\nregexten=$usuario\ncid_number=$usuario\ndefaultuser=$usuario\nsecret=$secret\ncall-limit=$calllimit\n\n";
            }elseif($modo == 2){
                $c .= "\n\n[$usuario]\nhost=$host\nfromdomain=$host\naccountcode=$usuario\n$codecs\ndirectmedia=no\ncontext=redvoz\ndtmfmode=RFC2833\ninsecure=no\nnat=$nat\nqualify=yes\ntype=friend\nregexten=$usuario\ncid_number=$usuario\ndefaultuser=$usuario\n\n";
            }

        }//end foreach

    }//end if isarray($sipdata)

        $writter = fopen("/etc/asterisk/sip_redvoz_accounts.conf",'w');

        if(fputs($writter, ";Modificado por Jhoubert, desde la web. ".time()." \r\n;¡DONE! \r\n".$c)) {

                $server = '127.0.0.1';
                $user = 'jhou';
                $pass = '1q2w3e00';

                $asm = new AGI_AsteriskManager();
                if($asm->connect($server,$user,$pass))
                {
                    $cmd = $asm->command("core reload");
                    $asm->disconnect();
                }

            /*if(isset($reload) AND $reload != "") {

                shell_exec("sudo /usr/sbin/asterisk -rx \"sip unregister $reload}\"");
            }*/

            echo "<br>Se han almacenado los datos";

        }else{

            echo "<br>No se han almacenado los datos en el .conf , contacte al administrador.";

        }
        fclose($writter);

}

?>
