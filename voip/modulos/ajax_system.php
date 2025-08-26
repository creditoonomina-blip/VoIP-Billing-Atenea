<?php $this->Vista('null');
if( $this->logeado(true) AND $this->sessionGet('SUPERUSER') == 1 ) {


    $si_prefix = array( 'B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB' );
    $base = 1000;


$actions = array(
	'1'=>'start',
	'2'=>'stop',
	'3'=>'restart'
	);

$msjes = array(
	'1'=>'iniciado',
	'2'=>'detenido',
	'3'=>'reiniciado'
	);
 


if(isset($_GET['clearLogs'])){
	$this->execMysql("TRUNCATE TABLE log;");	
	$this->sessionSet("mensaje","Logs borrados.".$l2);
	$this->redirect("?system");
	die();

}

if(isset($_GET['serverRestart'])){
	shell_exec('reboot');
	$this->sessionSet("mensaje","Servidor reiniciado");	
	$this->redirect("?system");
	die();
}

if(isset($_GET['mysqlService'])){
	$output = shell_exec('sudo /etc/init.d/mysql '.$actions[$_GET['mysqlService']]);
	$this->sessionSet("mensaje","Listo");
	$this->redirect("?system");
	die();
}

if(isset($_GET['apacheService'])){
	$output = shell_exec('sudo /etc/init.d/apache2 '.$actions[$_GET['apacheService']]);
	$this->sessionSet("mensaje","Listo");	
	$this->redirect("?system");
	die();
}


if(isset($_GET["asteriskService"])){ 
	if($_GET['asteriskService'] == "3"){
		$output = shell_exec("sudo /usr/sbin/asterisk -rx \"core restart now\"");
	}elseif($_GET['asteriskService'] == "1"){
		$output = shell_exec("sudo /usr/sbin/asterisk");
	}elseif($_GET['asteriskService'] == "2"){ 
		$output = shell_exec("sudo /usr/sbin/asterisk -rx \"reload\"");
	}
	$this->redirect("?system");
	die();
}

#Load del procesador
$salida = shell_exec("cat /proc/loadavg");
$this->loadProcessor = explode(" ", $salida);

# prueba de uso de disto
$disco = shell_exec("df -h | grep /dev/root");
$disco_porcentaje = explode(" ", $disco);
$trimmed = trim($disco_porcentaje[15], "%");
$this->usedDiskPercent = $trimmed;

$asteriskState=shell_exec("/etc/init.d/asterisk status");
$this->asteriskState =(strpos($asteriskState,'Active: active')>0? "<span style=\"color:green;font-weight:bold;\"> <span class=\"fa fa-check\"></span> <i class=\"fa fa-asterisk\"></i> VoIP</span>" : "<span style=\"color:red;font-weight:bold;\"> <span class=\"fa fa-times\"></span>Servicio detenido</span>");

$apache2State=shell_exec("/etc/init.d/apache2 status");
$this->apache2State =(strpos($apache2State,'Active: active')>0? "<span style=\"color:green;font-weight:bold;\"> <span class=\"fa fa-check\"></span> <i class=\"fa fa-globe\"></i> Web</span>" : "Error");

$mysqldState=shell_exec("/etc/init.d/mysql status");
$this->mysqldState = (strpos($mysqldState,'Active: active')>0? "<span style=\"color:green;font-weight:bold;\"> <span class=\"fa fa-check\"></span> <i class=\"fa fa-database\"></i> MySql</span>" : "Error");

$loads=sys_getloadavg();
$core_nums=trim(shell_exec("grep -P '^physical id' /proc/cpuinfo|wc -l"));
$this->CPU=$loads[0]/$core_nums*100;


function get_server_memory_usage(){
 
    $free = shell_exec('free -b');
    $free = (string)trim($free);
    $free_arr = explode("\n", $free);
    $mem = explode(" ", $free_arr[1]);
    $mem = array_filter($mem);
    $mem = array_merge($mem);

    $memory_usage = $mem[2]/$mem[1]*100;

    $si_prefix = array( 'B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB' );
    $base = 1024;

	$class = min((int)log($mem[1] , $base) , count($si_prefix) - 1);
    $totalMem = sprintf('%1.2f' , $mem[1] / pow($base,$class)) . $si_prefix[$class];
    
    $class = min((int)log($mem[2] , $base) , count($si_prefix) - 1);
    $usedMem = sprintf('%1.2f' , $mem[2] / pow($base,$class)) . $si_prefix[$class];

    return array( 'usada'=>$totalMem,'total'=>$usedMem,'porcentaje'=>CEIL($memory_usage) );
}

$this->RAM = get_server_memory_usage();


if(isset($_GET['datosSistemaSC'])) {

	$data = array('RAM' => $this->RAM , "CPU" => CEIL($this->CPU), "usoDiscoPorcentaje" => CEIL($this->usedDiskPercent), "usedDisk" => $this->usedDisk, "totalDisco" => $this->totalDisk, "voip" => $this->asteriskState, "apache" => $this->apache2State, "mysql" => $this->mysqldState, "LoadAvg" => $this->loadProcessor );

	echo json_encode($data);

}



}?>