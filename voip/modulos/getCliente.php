<?php


	if(file_exists("/etc/asterisk/sip.conf")){
		echo "";
	}else{
		die("Blank file<br>");
	} 

$fp = fopen("/etc/asterisk/sip.conf", "r");
$index = '';

while(!feof($fp)){
	$linea = fgets($fp);
	
	$linea = str_replace("\r", "", $linea);
	$linea = str_replace("\n", "", $linea);
	//echo $linea.'<br>';
	if(substr($linea,0,1) == '[' AND substr($linea, -1,1) == ']')
	{
		$index = substr($linea, 1,-1);
	}

	$item =  explode("=", $linea);



	$haystack=array('allow','disallow');


	if(is_array($item) AND count($item)>1) {
		if(in_array($item[0], $haystack)){
			$data[$index][$item[0]][] = $item[1];
			echo "arr";
		}else
		$data[$index][$item[0]] = $item[1];
	}

}

fclose($fp);



/***************************************************************************/
							#LIST USUARIOS


$user = $_REQUEST['u'];
$cont = "";

if(isset($data[$user])){
	$cont.= "<form name=\"user\" action=\"?clientes\" method=\"POST\">";
	$cont.= '<table>';
		foreach ($data[$user] as $key => $value) {
			$cont.= '<tr><td>'.trans($key).'</td><td><input name=\"key\" value="'.$value.'"></td></tr>';
		}
	$cont.= "<form>";
	die($cont);
}else
{
	die("User no encontrado");
}


function trans($q){
	
	$r = array(
		'type='=>'Tipo de usuario',
		'host'=>'Host',
		'context'=>'Context',
		'dtmfmode'=>'Modo Dtmf',
		'insecure'=>'Insecure',
		'canreinvite'=>'Reenvio de llamadas',
		'nat'=>'NAT',
		'disallow'=>'No permitido',
		'allow'=>'Permitido',
		'qualify'=>'Calidad'
		);

	return (isset($r[$q]) ? $r[$q] : '');
}

?>