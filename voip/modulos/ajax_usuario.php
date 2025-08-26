<?php 

$this->Vista("null");
if($this->logeado() == true){

	if( isset($_REQUEST['username']) ) {

	    $username = $_REQUEST['username'];

	    $query = "SELECT * FROM usuarios WHERE usuario = '".strtolower($username)."'";
	    $results = $this->getData($query,FULLROWS);

	    if( is_array($results) && $results != null ) {

	        echo '<div class="form-tooltip-error">El usuario ya existe! </div>';
	    }
	}

	if( isset($_REQUEST['mail']) ) {

	    $mail = $_REQUEST['mail'];

	    $query = "SELECT * FROM usuarios WHERE correo = '".$mail."'";
	    $results = $this->getData($query,FULLROWS);

	    if( is_array($results) && $results != null ) {

	        echo '<div class="form-tooltip-error"> El correo ya existe! </div>';
	    }
	}

}else{

	$this->redirect(LOGIN);

}

?>