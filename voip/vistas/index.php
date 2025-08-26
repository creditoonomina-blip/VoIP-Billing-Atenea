<?php

echo 'Modulo: '.MODULO.'<br>';

echo  'Hora actual: <b>'.$this->hora('12h').'</b><br>';

echo  '<br>Client IP:'.$this->getIp();

if($this->logeado())
{
	echo "<br>Bienvenido..";	
	echo '<br>Usuario:'.$this->sessionGet('usuario');

	echo '<br><hr>'.$this->linkCDR;
}

?>
