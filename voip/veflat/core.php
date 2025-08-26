<?php

class Veflat extends Helpers{

	var $veflat;
	var $notificaciones;

	function set($key,$value){
		$veflat[$key] = $value;
	}

	function get($key){
		return $veflat[$key];
	}
	
	public function ver($args){
		$this->cargarModulo();
		if(isset($this->vista) AND $this->vista == "null"){
			die($this->output);
		}else{
			include(ESTRUCTURA);
		}
	}

	function cargarModulo(){
		$flag = false;
		$keys = array_keys($_GET);
		$vals = array_values($_GET);
		ob_start();

		if(count($_GET)>0)
		{
			$idx = $keys[0];
			if(is_file(MODULOS.$idx.'.php')){ 
				define("MODULO",$idx);
				if(!$this->getPermiso()){$this->redirect("sinpermiso.php");}
				include(MODULOS.$idx.'.php');
				$flag = true;
				unset($_GET[$idx]);
			}elseif(is_file('veflat/'.MODULOS.$idx.'.php')){ 
				define("MODULO",$idx);
				if(!$this->getPermiso()){$this->redirect("sinpermiso.php");}
				include(MODULOS.$idx.'.php');
				$flag = true;
				unset($_GET[$idx]);
			}
		}

		if(!$flag){
			define("MODULO","index");				
			if(!$this->getPermiso()){$this->redirect("sinpermiso.php");}
			include(INDEX_MODULO);
		}

		$this->output = ob_get_contents();
		ob_end_clean();

	}


	public function Vista($arg = ""){
		if($arg != ""){
			$this->vista = $arg;
		}
		elseif(isset($this->vista)){
			include(VISTAS.$this->vista.'.php');
		}
		else{
			if(is_file(VISTAS.MODULO.'.php')){	
				include(VISTAS.MODULO.'.php');
			}
			else{
				//include(VISTAS.'null.php');
				echo "Error al cargar vista, defina en el modulo: \$this->Vista(\"file\") en ".MODULO;
			}
		}
	}


}

?>