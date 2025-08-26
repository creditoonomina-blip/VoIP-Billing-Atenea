<?php

//ini_set("display_errors", 1);
$this->Vista("firewall");
$this->logeado(true);


#=================================================================
#            Borro los ip del ipTable y base de datos
#=================================================================

if( isset($_GET['ip']) ) {

    $ip = $_GET['ip'];
    $listaIp = $this->getData("SELECT id as 'fireid', id_jail,ip,jail FROM `firewall` WHERE ip='". $ip ."'", true);

    for ($i=0; $i < count($listaIp); $i++) {

      $this->execMysql("DELETE FROM firewall WHERE id='". $listaIp[$i]['fireid'] ."'");
      shell_exec("sudo iptables -D  {$listaIp[$i]['jail']} {$listaIp[$i]['id_jail']}").'<hr>';
      $this->sessionSet("mensaje","Desbloqueando IP: <b>{$listaIp[$i]['ip']}</b>");

    }

}


#=================================================================
#     Leo las tablas de IP bloqueados y comparo con los SIP
#=================================================================

$this->execMysql("TRUNCATE TABLE firewall");

$chain = array();
$ipList = array();
$nombre="";
$actChain=0;

$text = shell_exec("sudo iptables -L -n --line-numbers");

if ( $textl = explode("\n", $text) ) {


    foreach ($textl as $textLine) {

      while (strstr($textLine, '  ')) {
          $textLine = str_replace ( '  ' , ' ' ,$textLine);
      }
      $aLine = explode(" ", $textLine);

      if($aLine[0] == "Chain"){

        $actChain = $aLine[1];

      }elseif(@$aLine[1] == "REJECT"){

        $chain[$actChain][] = $aLine[4]."|".$aLine[0];
      }
    }

    foreach ($chain as $jail => $ipList) {

      foreach ($ipList as $ip) {

          $ip=explode("|",$ip);

          $firewall = $this->getData("SELECT * FROM firewall WHERE ip='{$ip[0]}' AND jail='{$jail}'", true);
          if( !is_array($firewall) ) {

            $sql = "SELECT usuarios.nombre as nombre FROM pkg_sip, usuarios WHERE usuarios.id = pkg_sip.id_user AND ipaddr = '". $ip[0] ."' LIMIT 1 ";
            $nombre = $this->getData($sql, true)[0];
            if( !is_array( $nombre ) ) { $nombre['nombre'] = "IP no identificado"; }

            $this->execMysql("INSERT INTO `asterisk`.`firewall` (`id`, `id_jail`, `ip`, `jail`, `descripcion`) VALUES (NULL, '{$ip[1]}', '{$ip[0]}', '{$jail}', '{$nombre['nombre']}');");

          }
      }

    }

  }

#=================================================================
#       creo la tabla de los ip bloqueados para la vista
#=================================================================

  function descrip($element, $row){

    if($element == 'IP no identificado'){

      return "<label class=\"label label-danger\">".$element."</label>";

    } else {

      return "<label class=\"label label-success\">".$element."</label>";

    }
  }

  $formato = '<a href="?firewall&ip={field}" title="Desbloquear ip" class="btn btn-danger btn-sm"><i class="fa fa-times" aria-hidden="true"></i></a>';

    $rep = array(

      'Desbloquear' => array('formato' => $formato ),
      'Descripción' => array('_callback'=>'descrip')

      );

  $Qdata = $this->getData("SELECT DISTINCT ip as 'IP', descripcion as 'Descripción',ip as 'Desbloquear' FROM firewall", true);


    if( is_array($Qdata) ) {

      $this->listFirewall = '<br>'.$this->arrayTable( $Qdata, true, $rep, "table-striped table-hover", "ipfirewall" );

    } else {

      $this->listFirewall = '<label class="label label-success">No hay IP\'s bloqueados</label>'; 

    }



?>