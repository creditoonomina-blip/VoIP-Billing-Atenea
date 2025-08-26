<?php
/* 
* 		RedVoz - Vattina Group
*
* Modulo: Extra
* Autor: Victor Riveros
* Framework v0.7
* 
*
*/
$this->Vista("default"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 

	if($this->sessionGet("id_grupo") == 1){

		$this->contenido = "<div align=\"center\">";
		$this->contenido .= "<a href=\"?".MODULO."&opt=blackList\" class=\"btn btn-primary\">Lista Negra (DST)</a> &nbsp;";
                $this->contenido .= "<a href=\"?".MODULO."&opt=blackListCli\" class=\"btn btn-primary\">Lista Negra (CLI)</a> &nbsp;";
		$this->contenido .= "<a href=\"?reporte_blacklist\" class=\"btn btn-primary\">Reportes Lista Negra</a> &nbsp;
                </div>";

                


		$aux = "1";

		if(isset($_GET['del']))
		{
			if($this->execMysql("DELETE FROM blacklist WHERE id = '{$_GET['del']}'")){
				$this->contenido .= "<br><h3>Numero eliminado de BlackList correctamente.</h3><hr>";
			}
		}


		if(isset($_GET['opt']) AND $_GET['opt'] == 'blackList')
		{ 
			$aux = "modo = '0'";
			$userForm = array(
				'tabla' => 'blacklist',
				'form' => array('action'=>(isset($_GET['opt']) ? "?".MODULO."&opt=".$_GET['opt'] : "?".MODULO), 'enctype'=>'multipart/form-data'),
				'Numero' => array('name'=>'numero', 'type'=>'text'),
				'climode' => array('type'=>'hidden','name'=>'modo','value'=>'0'),
				'Archivo' => array('type'=> 'file', 'name'=>'archivo'),
			);
		}

		if(isset($_GET['opt']) AND $_GET['opt'] == 'blackListCli')
		{ 
			$aux = "modo = '1'";
			$userForm = array(
				
				'tabla' => 'blacklist',
				'form' => array('action'=>(isset($_GET['opt']) ? "?".MODULO."&opt=".$_GET['opt'] : "?".MODULO), 'enctype'=>'multipart/form-data'),
				'climode' => array('type'=>'hidden','name'=>'modo','value'=>'1'),
				'CLI' => array('name'=>'numero', 'type'=>'text'),
				'Archivo' => array('type'=> 'file', 'name'=>'archivo'),
			);
		}


		
		if(isset($_POST)){
			$_POST['numero'] = trim($_POST['numero']);
			 if(!empty($_FILES['archivo']['name'])){
					$file = fopen($_FILES['archivo']['tmp_name'], "r");
					$c = 0;
					$numero = $_POST['numero'];
					while(!feof($file) AND $c<1000){
					    $numero = trim(fgets($file));
					    
					    if($numero != "" AND $this->execMysql("INSERT INTO blacklist (numero,modo) VALUES ('$numero','{$_POST['modo']}')")){echo "+1 ";}else{
					    	echo $this->mysql_error;
					    }
						$c++;					
					}
					fclose($file);
				
			 	unset($_POST);
			 }else
				 $_POST['archivo']=0;
		}

		


		if(isset($_GET['m']) AND $_GET['m'] != "")
		{	
			$this->id = $_GET['m'];
			$editQry = "SELECT * FROM blacklist WHERE id='".$this->id."' LIMIT 1";
			$this->alienEdit($editQry);
		}

		if(isset($userForm)){
			$this->contenido .= $this->makeAlienForm($userForm);				
		}
	
		$Qdata = $this->getData("SELECT numero, IF(modo=1,'CLI','Destino') as Modo,fecha, id as accion FROM blacklist WHERE $aux ORDER BY modo ASC,fecha DESC LIMIT ".$this->paginacion(100),true);		
		if(isset($Qdata) AND is_array($Qdata)){

			$rep = array(
				'accion' => array(
					'formato'=>'<a href="?'.MODULO.'&del={field}" class="btn btn-danger btn-xs">Eliminar</a>'),
			);

			
			$this->contenido .= $this->arrayTable($Qdata,true,$rep);	
		}



			//$this->contenido .= '<hr>'.$this->arrayTable();
			unset($_SESSION['edit']);

		}else{
			$this->no = true;
		}

	
}

?> 
