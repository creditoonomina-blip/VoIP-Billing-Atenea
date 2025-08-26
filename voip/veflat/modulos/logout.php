<?php
	$this->sessionUnset();
	header("location:".LOGIN."?logout=success");
	die();

?>