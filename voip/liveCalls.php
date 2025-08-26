
<?php
ini_set("log_errors", 0);
/**
*  
*/

include("/var/lib/asterisk/agi-bin/mysql_conf.php");

function getData($qry,$conexion, $allField=false){  
	if ($result = $conexion->query($qry)) {			
		if($result->num_rows > 0){
			$akey = 0;
			while($row = ($allField?$result->fetch_assoc():$result->fetch_row()))
			{
				$keys = array_keys($row);
				if($allField && isset($row['id'])){
					$index = $row['id'];
				}elseif($allField){
					$index = $akey++;
				}else{
					if(isset($row[$keys[0]])) 
						$index = $row[$keys[0]];
					//unset($row[0]);
				}

				if($allField){
					foreach ($row as $key => $value) {
						$rec[$key] = $value;
					}	
				}else{
					$rec = $row[1];
				}
				$data[$index] = $rec;		 
			}
		}else{
			return false;
		}
	    $result->close();
	}else{
		return false;
	}
	return $data;
}


if(!$conexion = mysqli_connect(MySQL_S, MySQL_U, MySQL_P)) {

	die("Ha ocurrido un error al conectar a la base de datos.");
}
$conexion->select_db(MySQL_DB);
$qry = "SELECT pkg_sip.name as user, usuarios.nombre as nombre FROM usuarios, pkg_sip WHERE pkg_sip.id_user = usuarios.id";

$cuentasUsuarios = getData($qry,$conexion,false);
//var_dump($cuentasUsuarios);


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
$all = "";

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

	$orderby = "Duration"; //change this to whatever key you want from the array

	array_multisort($sortArray[$orderby],SORT_DESC,$callData);

$llamadasCount["Timbrando"] = 0;
$llamadasCount["Hablando"] = 0;

	foreach ($callData as $key => $d) {
		//var_dump($d);

		if( trim($d['Application']) == 'AppDial' ) {

			//var_dump($d);

			$accountC = trim($d['ConnectedLineNum']);
			$d['AccountCode'] = trim($d['ConnectedLineNum']);
		}

		if( trim($d['Application']) == 'Dial' ) {

			$var = explode('SIP/', $d['Channel']);
			$sip = explode('-', $var[1]);

			//echo $d['Channel'].' | '; 
			$accountC = trim($sip[0]); //trim($d['ConnectedLineNum']);
			$d['AccountCode'] = trim($sip[0]); //trim($d['CallerIDnum']);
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

		if($ok AND !empty($exten)){
			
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

			$mycodecsEntrante = $j->comando("GetVar\nChannel:{$d['Channel']}\nVariable:CHANNEL(audioreadformat)");
			$mycodecsEnviado = $j->comando("GetVar\nChannel:{$d['Channel']}\nVariable:CHANNEL(audionativeformat)");

			//$mycodecs = strtoupper($mycodecsEntrante) . ' <i class="fa fa-long-arrow-right" aria-hidden="true"></i> ' . strtoupper($mycodecsEnviado);
			$mycodecs = strtoupper($mycodecsEnviado);


			if(isset($llamadasCount[$estado])){
				$llamadasCount[$estado]++;	
			}else{
				$llamadasCount[$estado] = 1;
			}
		//	echo $proveedores.$usuarios;
			if($proveedores == "all" AND $usuarios == "all"){
				$count[$canal] ++;
				if(isset($clientes[$d['ConnectedLineNum']])){$clientes[$d['ConnectedLineNum']]++;}else{$clientes[$d['ConnectedLineNum']]=1;}
			

				$all[$canal] .=  
				'
					<tr class="table">
						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Destino</div>
							'.$exten.'
						</td>
						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Codec</div>
							'.$mycodecs.'
						</td>
						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Tiempo</div>
							'.$myBillsec.'
						</td>

						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Cliente</div>
							<a href="javascript:aply2(\''.$cuentasUsuarios[$accountC].'\');">'.$cuentasUsuarios[$accountC] .'</a>
						</td>
						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Ruta</div>
							<a href="javascript:aply2(\''.trim($canal).'\');">'.trim($canal).'</a>
						</td>
						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Estado</div>
							<span class="label label-pill label-'.($estado == 'Timbrando' ? 'warning': 'success').'" style="color:black">'.$estado.'</span>
						</td>
						<td align="center">
							<div class="font-11 color-blue-grey-lighter uppercase">Colgar</div>
							<a href="javascript:hangup(\''.trim($d['Channel']).'\');" class="font-icon font-icon-del"></a>
						</td>
					</tr>';

			}elseif(is_array($proveedores) OR is_array($usuarios)){
				$count[$canal] ++;
				if(isset($clientes[$d['ConnectedLineNum']])){$clientes[$d['ConnectedLineNum']]++;}else{$clientes[$d['ConnectedLineNum']]=1;}
				

				$all[$canal] .= '
							<tr class="table table-striped">
									<td align="center"><div class="font-11 color-blue-grey-lighter uppercase">Destino</div>
									'.$exten.'
									</td>
									<td align="center">
									<div class="font-11 color-blue-grey-lighter uppercase">Codec</div>
										'.$mycodecs.'
									</td>
									<td align="center">
										<div class="font-11 color-blue-grey-lighter uppercase">Tiempo</div>
										'.$myBillsec.'
									</td>
									<td align="center">
									<div class="font-11 color-blue-grey-lighter uppercase">Cliente</div><a href="javascript:aply2(\''.$accountC .'\');">'.$cuentasUsuarios[$accountC] .'</a></td>
									'.''.'
									<td align="center">
										<div class="font-11 color-blue-grey-lighter uppercase">Estado</div>
										<span class="label label-pill label-'.($estado == 'Timbrando' ? 'warning': 'success').'" style="color:black">'.$estado.'</span>
									</td>
									<td align="center">
										<div class="font-11 color-blue-grey-lighter uppercase">Colgar</div>
										<a href="javascript:hangup(\''.trim($d['Channel']).'\');" class="font-icon font-icon-del"></a>
									</td>
									
								</tr>';


			}else{
				die("Error.");
			}
		}
	}
}

?>
		
								<div class="col-sm-4">
			                        <article class="statistic-box yellow">
			                            <div>
			                                <div class="number"><?=$llamadasCount["Timbrando"];?></div>
			                                <div class="caption"><div>Timbrando</div></div>
			                            </div>
			                        </article>
			                    </div><!--.col-->
			                    <div class="col-sm-4">
			                        <article class="statistic-box green">
			                            <div>
			                                <div class="number"><?=$llamadasCount["Hablando"];?></div>
			                                <div class="caption"><div>Conectadas</div></div>
			                            </div>
			                        </article>
			                    </div><!--.col-->
			                    <div class="col-sm-4">
			                        <article class="statistic-box blue">
			                            <div>
			                                <div class="number"><?=$t;?></div>
			                                <div class="caption"><div>Total</div></div>

			                            </div>
			                        </article>
			                    </div><!--.col-->
			                    <hr>
						<table class="table table-hover">
							<tbody>


						<?php
						if(is_array($all)){
							ksort($all);
							foreach ($all as $key => $value) {
								echo $value;
							}
						}

						?>
							</tbody>
						</table>


