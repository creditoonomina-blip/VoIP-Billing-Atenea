<?php
//JHOUBERT
//$this->Vista('null');


$this->logeado(true);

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
	$output = shell_exec('cat /dev/null > /var/log/apache2/other_vhosts_access.log.1');
	$output = shell_exec('cat /dev/null > /var/log/apache2/other_vhosts_access.log');
	$output = shell_exec('cat /dev/null > /var/log/messages');
	$output = shell_exec('cat /dev/null > /var/log/user.log');
	$output = shell_exec('cat /dev/null > /var/www/html/voip/veflat/mysql.log');
	$output = shell_exec('cat /dev/null > /var/log/asterisk/messages');
	$output = shell_exec('cat /dev/null > /var/log/asterisk/fail2ban');
	$output = shell_exec('cat /dev/null > /var/log/syslog.1');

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



$totalDisk = disk_total_space("/");
$freeDisk = disk_free_space("/");

$bytes = $totalDisk-$freeDisk; 
    $class = min((int)log($bytes , $base) , count($si_prefix) - 1);
    $this->usedDisk = sprintf('%1.2f' , $bytes / pow($base,$class)) . $si_prefix[$class];

 $this->usedDiskPercent = 100 - ( ((double)disk_free_space("/") * 100 ) / (double)disk_total_space("/") );

$bytes = $totalDisk; 
    $class = min((int)log($bytes , $base) , count($si_prefix) - 1);
    $this->totalDisk = sprintf('%1.2f' , $bytes / pow($base,$class)) . $si_prefix[$class];





$asteriskState=shell_exec("/etc/init.d/asterisk status");
$this->asteriskState =(strpos($asteriskState,'Active: active')>0? "<span style=\"color:green;font-weight:bold;\"> <span class=\"fa fa-check\"></span>Servicio ejecutandose</span>" : "<span style=\"color:red;font-weight:bold;\"> <span class=\"fa fa-times\"></span>Servicio detenido</span>");

$apache2State=shell_exec("/etc/init.d/apache2 status");
$this->apache2State =(strpos($apache2State,'Active: active')>0? "<span style=\"color:green;font-weight:bold;\"> <span class=\"fa fa-check\"></span>Servicio ejecutandose</span>" : "Error");

$mysqldState=shell_exec("/etc/init.d/mysql status");
$this->mysqldState = (strpos($mysqldState,'Active: active')>0? "<span style=\"color:green;font-weight:bold;\"> <span class=\"fa fa-check\"></span>Servicio ejecutandose</span>" : "Error");

 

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

    return array('usada'=>$totalMem,'total'=>$usedMem,'porcentaje'=>$memory_usage);
}

$this->RAM = get_server_memory_usage();



if(isset($_GET['datosSistemaSC'])) {

	$data = array('RAM' => $this->RAM , "CPU" => $this->CPU, "usoDico" => $this->usedDiskPercent );
	echo json_encode($data);

}


?>
