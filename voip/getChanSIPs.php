<?php

class jami2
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

 ////////////////////END CLASS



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

	 


	$j = new jami2();
	$callData = $j->comando("CoreShowChannels");

$t=0;
$providerCalls = array();
if(count($callData)>0){
	$sortArray = array();

	foreach($callData  as $person){
	    foreach($person as $key=>$value){
	        if(!isset($sortArray[$key])){
	            $sortArray[$key] = array();
	        }
	        $sortArray[$key][] = $value;
	    }
	}


	$llamadasCount["Timbrando"] = 0;
	$llamadasCount["Hablando"] = 0;

	foreach ($callData as $key => $d) {
		$accountC = $d['AccountCode'];
		$exten = $d['ConnectedLineName'];
		$okF = false;
		$okP = false;
		$okU = false;
		$ok  = false;

		$okF = true;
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
						///echo $accountC.' == '. $value.'<br>';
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

		if($ok AND !empty($exten)){
			
			$okF = false;
			$okP = false;
			$okU = false;
			$ok  = false;

			$t++;
			$canal = explode('-', $d['Channel']);
			unset($canal[count($canal)-1]);

			$canal = trim(str_replace("SIP/","", implode('-', $canal)));

			if(!isset($providerCalls[$canal])){$providerCalls[$canal] = "";}

			$estado = (trim($d['ChannelStateDesc']) == "Up" ? 'Hablando' : (trim($d['ChannelStateDesc']) == 'Ring' ? 'Timbrando' : (trim($d['ChannelStateDesc']) == 'Down' ? 'Timbrando' : (trim($d['ChannelStateDesc']) == 'Ringing' ? 'Timbrando' : $d['ChannelStateDesc']))));

			if(isset($providerCalls[$canal][($estado == 'Timbrando' ? 'R': 'H')])){
				$providerCalls[$canal][($estado == 'Timbrando' ? 'R': 'H')]++;
			}else{
				$providerCalls[$canal][($estado == 'Timbrando' ? 'R': 'H')]=1;
			}

		}
	}
	

	if(is_array($providerCalls)){
		foreach ($providerCalls as $key => $value) {
			$providerCalls[$key]['H'] = (isset($value['H']) ? $value['H'] : 0);
			$providerCalls[$key]['R'] = (isset($value['R']) ? $value['R'] : 0);
		}
	}
}else{
	//echo "None";

}


?>


