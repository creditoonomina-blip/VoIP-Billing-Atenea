<?php
$this->Vista('null');
class jami
{
	private $sk;
	public $registros;
	public $callInfo;
	private $mode = 1;


	function conectar(){
		$this->sk = fsockopen("127.0.0.1","5038", $errno, $errstr, 10);
		fputs($this->sk, "Action: Login\r\n");
		fputs($this->sk, "UserName: atenea\r\n");
		fputs($this->sk, "Secret: aTEneas0luti.n\r\n\r\n");
	}

	function comando($cmd){
		if($cmd != "CoreShowChannels"){
			$this->mode=2;
		}
		$this->conectar(); 
		fputs($this->sk, "Action: $cmd\r\n\r\n");
		fputs($this->sk, "Action: Logoff\r\n\r\n");
		
		$data = $this->resultado();
		fclose($this->sk);
		return $data;
	}

	function resultado(){

		$line = 0;
		$data[$line] = "";
		$dataReturn = array();
		$indx = 0;

		if($this->mode == 1){
				$indxItem = array(
					'Channel',
					'ChannelStateDesc',
					'ApplicationData',
					'ConnectedLineNum',
					'ConnectedLineName',
					'Duration',
					'AccountCode',
				);	
		}else{
			$indxItem = array('Value',);
		}
			
		while (!feof($this->sk)) {
			$x = fread($this->sk, 1);
			
			if(ord($x) == 13){	
				if(trim($data[$line]) =="" ){
					//$line--;
				}else{
					//echo $data[$line];
					$aux = explode(":", $data[$line]);
					if(count($aux)>1){
						if(trim($aux[0]) == "ListItems"){
							$this->registros=$aux[1];
						}
						elseif(trim($data[$line]) == "Event: CoreShowChannel"){
							$indx++;
						}elseif(in_array(trim($aux[0]), $indxItem)){
							$field = trim($aux[0]);
							unset($aux[0]);
							if($this->mode == 1){
								$this->callInfo[$indx][$field] = implode(":",$aux);
								$dataReturn[$indx][$field] = implode(":",$aux);	
							}else{
								return $aux[1];
							}
						}
					}
					$line++;
					$data[$line] = "";
				}
			}else{
				$data[$line] .= $x;
			}			
		}
		return $dataReturn;
	}
}


	if(isset($_GET['provs'])){
		$provs = $_GET['provs'];
		if($provs=="all"){
			$proveedores = $provs;
		}elseif($provs!=""){
			$proveedores = explode(',',$provs);
		}else{
			$proveedores = "";
		}
	}else{
		$proveedores="all";
	}


		$uid = $this->sessionGet("id");
		$user = $this->getData("SELECT 'a', group_concat(pkg_sip.name,',') FROM pkg_sip WHERE pkg_sip.id_user = '$uid'")['a'];

		if($user=="all") {

			$usuarios = $user;

		}elseif($user != "" ) {

			$usuarios = explode(',',$user);

		}else{

			$usuarios = "";
		}


	$j = new jami();
	$callInfoData = $j->comando("CoreShowChannels");

$t=0;
$all = "";
$status = "";

	if($j->registros > 0) {

		$sortArray = array();
		foreach($callInfoData  as $call) {

		    foreach($call as $key=>$value) {

		        if(!isset($sortArray[$key])) {

		            $sortArray[$key] = array();
		        }
		        $sortArray[$key][] = $value;
		    }
		}
	}


	$orderby = "Duration"; //change this to whatever key you want from the array
	//array_multisort($sortArray[$orderby],SORT_DESC,$callInfoData);

	foreach ($callInfoData as $key => $d) {


				if(isset($_GET['filtro']) AND $_GET['filtro'] != "") {
			$okF = false;
			$filtro = $_GET['filtro'];
			
			
			foreach ($d as $dw => $vv) {

				if(substr($filtro, 0,1) == "#"){
					$filtro = substr($filtro, 1);
					
					
					$canal = explode('-', $vv);
					unset($canal[count($canal)-1]);
					$canal = trim(str_replace("SIP/","", implode('-', $canal)));
					
					if ($filtro == $canal) {
						$okF = true;
					}
				}
				else{
					$pos = strpos($vv, $filtro);
					if ($pos !== false) {
						$okF = true;
					}	
				}
			}

		}else{
			$okF = true;
		}


		$okP = false;
		$okU = false;
		$ok  = false;

		if($proveedores == "all" AND $usuarios == "all"){
			if(trim($d['ApplicationData']) == "(Outgoing Line)" AND $okF) {
				$ok =true;
			}
		}else{
			if(@trim($d['ApplicationData']) == "(Outgoing Line)") {
				
				if(is_array($proveedores)){
					foreach ($proveedores as $key => $value) {
						$pos = strpos($d['Channel'], $value);
						if($pos !== false) {
							$okU = true;
						}
					}
				}elseif($proveedores == "all"){
					$okU = true;
				}

				if(is_array($usuarios)){
					foreach ($usuarios as $key => $value) {
						$pos = @strpos($d['ConnectedLineNum'], $value);
						if($pos !== false) {
							$okP =true;
						}
					}
				}elseif($usuarios == "all"){
					$okP = true;
				}

				if($okP AND $okU AND $okF){
					$ok = true;
				}
			}
		}

		if( isset($d['ConnectedLineNum']) AND trim($d['ConnectedLineNum'])!= "" AND $ok ) {
			$t++;
			$canal = explode('-', $d['Channel']);
			unset($canal[count($canal)-1]);
			$canal = str_replace("SIP/","", implode('-', $canal));
			if(!isset($all[trim($d['ConnectedLineNum'])])){$all[trim($d['ConnectedLineNum'])] = "";}
			if(!isset($count[$canal])){$count[$canal] = 0;}


			$myBillsec = $j->comando("GetVar\nChannel:{$d['Channel']}\nVariable:CDR(billsec)");

			if(is_array($myBillsec)){

				error_log('[GMDATE myBillSec IS ARRAY]:'.implode(",",$myBillsec).implode(',',array_keys($myBillsec)).'
', 3, WARNING_LOG);
			}else{
				$myBillsec = gmdate("H : i : s", (int)trim($myBillsec));
			}

			$estado = (trim($d['ChannelStateDesc']) == "Up" ? 'Hablando' : (trim($d['ChannelStateDesc']) == 'Ring' ? 'Timbrando' : (trim($d['ChannelStateDesc']) == 'Down' ? 'Timbrando' : (trim($d['ChannelStateDesc']) == 'Ringing' ? 'Timbrando' : $d['ChannelStateDesc']))));
			
			if(isset($dd[$estado])){
				$dd[$estado]++;	
			}else{
				$dd[$estado] = 1;
			}

			if(is_array($proveedores) OR is_array($usuarios)) {

				$count[$canal]++;
				if(isset($clientes[$d['ConnectedLineNum']])){$clientes[$d['ConnectedLineNum']]++;}else{$clientes[$d['ConnectedLineNum']]=1;}

				$all[trim($d['ConnectedLineNum'])] .= '

					<div class="row text-center">

						<div class="col-md-4">
							
							<div class="digital"> <b>'. $myBillsec .'</b> </div>

						</div>
						<div class="col-md-6">

							<b>' . trim($d['ConnectedLineName']) . '</b>

						</div>
						<div class="col-md-2">

							<a href="javascript:hangup(\''.trim($d['Channel']).'\');" title="Trancar Llamada" class="btn btn-danger btn-sm"><i class="fa fa-phone"></i></a>

						</div>

					</div>';

				$status[trim($d['ConnectedLineNum'])] = $estado;
			    
			} else { die("Error."); }

		}
	}

#============================================================
# Buscamos las llamadas y creamos las tablas de los registros
#============================================================

function billsec( $time ) {

	$horas = floor($time / 3600);
	$minutos = floor(($time - ($horas * 3600)) / 60);
	$segundos = $time - ($horas * 3600) - ($minutos * 60);
	$time = (strlen($horas)==1?'0':'').$horas . ':' . (strlen($minutos)==1?'0':'').$minutos . ":" . (strlen($segundos)==1?'0':'').$segundos;

	return $time;
}

function format( $cost ) {

	$cost = number_format($cost) . "$";
	return $cost;
}


#Buscamos las cuentas del usuario
$sql = "SELECT name, lastms FROM `pkg_sip` where id_user =" . $uid;
$cuentas = $this->getData($sql, true);

for ($i=0; $i < count($cuentas); $i++) {

	//Buscamos el estado de las cabinas
	$cabms[ $cuentas[$i]['name'] ] = $cuentas[$i]['lastms'];

	$sql = "SELECT SUM(precio_cliente) as monto FROM cdr_cabina WHERE cuenta_sip = '". $cuentas[$i]['name'] ."' AND id_user = ". $uid ." AND estado = 0";


	$monto = $this->getData($sql, true)[0]['monto'];
	if( $monto == null ){
		$regMonto[ $cuentas[$i]['name'] ] = 0;
	} else $regMonto[ $cuentas[$i]['name'] ] = $monto;

	$regSip[ $cuentas[$i]['name'] ] = "<table class=\"table table-fixed table-striped\"><tbody>";

	$sql = "SELECT fecha, cuenta_sip, destino, prefix, billsec, pais, costo_cliente, precio_cliente FROM cdr_cabina WHERE id_user = ". $uid ." AND cuenta_sip = '". $cuentas[$i]['name'] ."' AND estado = 0 ORDER BY fecha DESC";

	$sipRegistros = $this->getData($sql, true);

	if( is_array($sipRegistros) ) {

		for ($j=0; $j < count($sipRegistros); $j++) { 

			$regSip[ $cuentas[$i]['name'] ] .= "<tr> <td scope=\"row\">". $sipRegistros[$j]['fecha'] ."</td> <td>". $sipRegistros[$j]['pais'] ."</td> <td>". $sipRegistros[$j]['destino'] ."</td> <td>". billsec($sipRegistros[$j]['billsec']) ."</td> <td>". format($sipRegistros[$j]['precio_cliente']) ."</td> </tr>";
			
		}
		$regSip[ $cuentas[$i]['name'] ] .= "</tbody></table>";

	} else {

		$regSip[ $cuentas[$i]['name'] ] .= "<tr> <td> Sin Registros </td> </tr></tbody></table>";

	}

}

$sql = "SELECT credito, balance, min_free as free, balance_electronica, credito_electronica FROM usuarios WHERE id=" . $uid;
$min_free = $this->getData($sql, true)[0];

$res = array(

	'lastms' => $cabms, 
	'reg' => $regSip, 
	'live' => $all, 
	'monto' => $regMonto, 
	'estado' => $status, 
	'min_free' => $min_free['free'], 
	'balance' => number_format($min_free['balance'],2), 
	'credit' => number_format($min_free['credito'],2),
	'balance_electronica' => number_format($min_free['balance_electronica'],2),
	'credito_electronica' => number_format($min_free['credito_electronica'],2)

);

echo json_encode($res);
?>