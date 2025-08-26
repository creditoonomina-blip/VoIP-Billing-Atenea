<?php

//ini_set("display_errors",true);

/**
* 
*/
class jami
{
	private $sk;
	public $peers;
	public $callInfo;


	function conectar(){
		$this->sk = fsockopen("127.0.0.1","5038", $errno, $errstr, 10) or die("Error al conectar al AMI". $errstr);
		fputs($this->sk, "Action: Login\r\n");
		fputs($this->sk, "UserName: atenea\r\n");
		fputs($this->sk, "Secret: aTEneas0luti.n\r\n\r\n");


	}

	function comando($cmd) {
		$this->conectar(); 
		fputs($this->sk, "Action: $cmd\r\n\r\n");
		fputs($this->sk, "Action: Logoff\r\n\r\n");
		
		return $this->resultado();
	}

	function resultado(){

		$line = 0;
		$data[$line] = "";
		$indx = 0;
		$indxItem = array(
			'Channeltype',
			'ObjectName',
			'IPaddress',
			'IPport',
			'Status',
			'Description',
			);

		while (!feof($this->sk)) {
			$x = fread($this->sk, 1);
				//echo $x; 
			if(ord($x) == 13){	
				if(trim($data[$line]) == "")
				{
					//$line--;
				}else{

					$aux = explode(":", $data[$line]);
//echo  $data[$line];

					if(count($aux)>1){
						if(trim($aux[0]) == "ListItems"){
							$this->peers=$aux[1];
						}elseif(trim($data[$line]) == "Event: PeerEntry"){
							$indx++;
						}elseif(in_array(trim($aux[0]), $indxItem)) {
							$aee = trim($aux[0]);
							unset($aux[0]);
							$this->callInfo[$indx][$aee] = trim($aux[1]);
							
						}
					}

					//echo $data[$line].'<br>';
					$line++;
					$data[$line] = "";
				}
				
			}else{
				$data[$line] .= $x;
			}			
		}

		return $data;
	}
}



	$j = new jami();
	$data = $j->comando("SIPpeers");
$t=0;
//$all = ""; 

$proveedoresT4 = "";
$ipT4 = "" ;

if(count($j->callInfo) > 0){
	foreach ($j->callInfo as $key => $d) { 

		if( isset($d['ObjectName']) ) {
			if(isset($d['Description']) AND trim($d['Description']) == "Proveedor") {

				if(substr($d['Status'],0,2) == "OK"){
					$dStatus = "OK"; 
				}else $dStatus=$d['Status'];
					
				//echo $d['ObjectName'].' - '.$d['Status'].'<br>';
				
				$color = ($dStatus == "OK" ? ($d['Status'] =='OK (1 ms)'?'blue':'green') : ($dStatus == "UNKNOWN" ? 'gray' : 'red') );

				$proveedoresT4[$d['ObjectName']] = '<span width="20px" heigth="17px" style="color:'.$color.'" title="'.$d['Status'].'" class="fa fa-truck"></span> '.$d['ObjectName'];
				$ipT4[$d['ObjectName']] = $d['IPaddress'];

			}
		}
		

	}

//var_dump($proveedoresT4);
}


?>
