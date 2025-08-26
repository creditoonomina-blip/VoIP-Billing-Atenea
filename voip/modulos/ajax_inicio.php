<?php 
ini_set("log_errors", 0);
$this->vista("null");
if( $this->logeado(true) AND $this->sessionGet('SUPERUSER') == 1 ) {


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
			'UniqueID',
			'Context',
			'Extension',
			'Priority',
			'ChannelState',
			'ChannelStateDesc',
			'Application',
			'ApplicationData',
			'CallerIDnum',
			'CallerIDname',
			'ConnectedLineNum',
			'ConnectedLineName',
			'Duration',
			'AccountCode',
			'BridgedChannel',
			'BridgedUniqueID'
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
							//var_dump($data);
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

	if(isset($_GET['accs'])){
		$user = $_GET['accs'];
		if($user=="all"){
			$usuarios = $user;
		}elseif($user!=""){
			$usuarios = explode(',',$user);
		}else{
			$usuarios = "";
		}

	}else{
		$usuarios="all";
	}

	$j = new jami();
	$callData = $j->comando("CoreShowChannels");

$t=0;
$llamadasCount["Timbrando"] = 0;
$llamadasCount["Hablando"] = 0;

	if(count($callData)>0) {


		$sortArray = array();
		foreach($callData  as $person){
		    foreach($person as $key=>$value){
		        if(!isset($sortArray[$key])){
		            $sortArray[$key] = array();
		        }
		        $sortArray[$key][] = $value;
		    }
		}

		$orderby = "Duration"; //change this to whatever key you want from the array

		array_multisort($sortArray[$orderby],SORT_DESC,$callData);

		foreach ($callData as $key => $d) {

			if(trim($d['ApplicationData']) != "(Outgoing Line)") {
				$var = explode('SIP/', $d['Channel']);
				$sip = explode('-', $var[1]);
			}

			if( trim($d['Application']) == 'Dial' ) {

				$accountC = trim($d['CallerIDnum']);
				$d['AccountCode'] = trim($d['CallerIDnum']);
			}

			if( trim($d['Application']) == 'AppDial' ) {

				$d['AccountCode'] = $accountC;

			}

			$exten = $d['ConnectedLineName'];

			$okF = false;
			$okP = false;
			$okU = false;
			$ok  = false;

			$tiempo = $d['Duration'];

			
			if(isset($_GET['filtro']) AND $_GET['filtro'] != "") {


				$filtro = $_GET['filtro'];
				
				
				foreach ($d as $dw => $vv) {

					if($dw == 'AccountCode') {

						$vv = $cuentasUsuarios[trim($vv)];
					}

					if(substr($filtro, 0,1) == "#") {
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
			
			}else {

				$okF = true;
			}

			if($proveedores == "all" AND $usuarios == "all"){
				if(trim($d['ApplicationData']) == "(Outgoing Line)" AND $okF) {
					$ok =true;

				}
			}else{
				if(trim($d['ApplicationData']) == "(Outgoing Line)") {
					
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
							$pos = strpos($accountC, $value);
							//echo $accountC.' == '. $value.'<br>';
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

			if($ok AND !empty($exten)) {
				
				$okF = false;
				$okP = false;
				$okU = false;
				$ok  = false;

				$t++;
				$canal = explode('-', $d['Channel']);
				unset($canal[count($canal)-1]);
				$canal = str_replace("SIP/","", implode('-', $canal));
				if(!isset($all[$canal])){$all[$canal] = "";}
				if(!isset($count[$canal])){$count[$canal] = 0;}

				$estado = (trim($d['ChannelStateDesc']) == "Up" ? 'Hablando' : (trim($d['ChannelStateDesc']) == 'Ring' ? 'Timbrando' : (trim($d['ChannelStateDesc']) == 'Down' ? 'Timbrando' : (trim($d['ChannelStateDesc']) == 'Ringing' ? 'Timbrando' : $d['ChannelStateDesc']))));
				
				$myBillsec = $j->comando("GetVar\nChannel:{$d['Channel']}\nVariable:CDR(billsec)"); // the magic line :3 
				
				$myBillsec = gmdate("H:i:s", $myBillsec);

				if(isset($llamadasCount[$estado])){
					$llamadasCount[$estado]++;	
				}else{
					$llamadasCount[$estado] = 1;
				}
			}
		}
	}

	$hora = date("H");
	$min = date("i");
	$sec = date("s");

	$res = array('timbrando' => $llamadasCount["Timbrando"], 'conectadas' => $llamadasCount["Hablando"], 'total' => $t, 'hora' => $hora, 'min' => $min, 'sec' => $sec );
	echo json_encode($res);

}
?>