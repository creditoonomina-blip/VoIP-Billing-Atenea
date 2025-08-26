<?php
class Jhou extends veflat{
	static public $qwerty = array();
	var $titulo = "Atenea Voip";
	var $pageTitle = "<img src=images/admin.png alt='Portal Admin'>";
	var $pageTitle1 = "Administrador";
	function __construct(){
		$this->conexion();

		//$this->getConfig();  // ("sqlparams",useDefine(true[define(key,value)],false[$value = $this->key]))

		if($this->sessionGet("id_grupo") == 2)
		{
			$this->pageTitle="<img src=images/reseller.png alt='Portal Reseller'>";
		}

		if($this->sessionGet("id_grupo") == 3)
		{
			$this->pageTitle="<img src=images/cliente.png alt='Portal Cliente'>";
		}

		if($this->isUser()){
			$qd = $this->getData("SELECT id, nombre, valor FROM config_user WHERE usuario ='".$this->sessionGet('id')."'", true);

			$this->config = $this->getData("SELECT name,value FROM config WHERE 1;");

			$qd2 = $this->getData("SELECT balance,credito,nombre,usuario,correo,imagen,datos_actuales,balance_electronica, credito_electronica, deuda_giros,plan_electronicas FROM usuarios WHERE id ='".$this->sessionGet('id')."'", true);

			if(is_array($qd2)) foreach ($qd2 as $sessionNew) {
				$this->sessionSet('balance',$sessionNew['balance']);
				$this->sessionSet('credito',$sessionNew['credito']);

				$this->sessionSet('balance_electronica',$sessionNew['balance_electronica']);
				$this->sessionSet('credito_electronica',$sessionNew['credito_electronica']);

				$this->sessionSet('plan_electronicas',$sessionNew['plan_electronicas']);
				
				$this->sessionSet('deuda_giros',$sessionNew['deuda_giros']);
				
				$this->sessionSet('correo',$sessionNew['correo']);
				$this->sessionSet('datos_actuales',$sessionNew['datos_actuales']);
				$this->sessionSet('imagen',$sessionNew['imagen']);
				//$this->sessionSet('dominio',$sessionNew['dominio']);

			}

			
			if(is_array($qd)) foreach ($qd as $k => $cfV) {
				$this->veflat_usuario[$cfV['nombre']] = $cfV['valor'];
			}
		}
		

		$this->ver("");
	}
}
$d = new Jhou();	
?>
