<?php

if($this->sessionGet("MEGAUSER") == "1"){
	if($user= $this->getData("SELECT * FROM usuarios WHERE id='{$_GET['id']}' LIMIT 1",true)){
		$this->sessionNew($user);	
	}
}elseif($this->isUser(2)){
	if($user= $this->getData("SELECT * FROM usuarios WHERE id='{$_GET['id']}' AND superior = '".$this->sessionGet('id')."' LIMIT 1",true)){
		$this->sessionNew($user);	
	}
}
		
	$this->redirect("?inicio");

?>