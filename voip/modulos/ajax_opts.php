<?php

$this->Vista("null"); //vista a cargar (null no carga nada)
if($this->logeado(false)){ // true para redireccionar a "?login" si no tiene sesion
	
	if(isset($_GET['ide'])){
		if(!$this->isUser(1)){die("");}
		$ide = $_GET['ide'];

		$activo = $this->getData("SELECT '0',activo FROM enrutamiento WHERE id = '$ide' LIMIT 1;")[0];
		if(isset($_GET['dd'])){
			$actQry = "0";
		}elseif(isset($_GET['aa'])){
			$actQry = "1";
		}else{
			$actQry = "IF(activo = 0, 1, 0)";
		}
		if($this->execMysql("UPDATE enrutamiento SET activo = $actQry WHERE id = '$ide'  LIMIT 1;")){
			echo "Se ha ".($activo==0?'Activado':'Desactivado')." con <b>exito!</b> ($ide)";
		}else{
			echo "<b>Error</b> al ".($activo==0?'Activar':'Desactivar')."! ($ide)";
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['ide_ns'])){
		if(!$this->isUser(1)){die("");}
		$ide = $_GET['ide_ns'];
		if($this->execMysql("UPDATE enrutamiento SET no_saltar = IF(no_saltar = 0, 1, 0)  WHERE id = '$ide'  LIMIT 1;")){
			echo "Ok";
		}else{
			echo $ide;
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['ide_prov'])){
		if(!$this->isUser(1)){die("");}
		$ide = $_GET['ide_prov'];
		if($this->execMysql("UPDATE proveedores SET activo = IF(activo = 0, 1, 0)  WHERE id = '$ide'  LIMIT 1;")){
			echo "Se ha modificado correctamente";
		}else{
			echo "Error al modificar $ide";
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['addPrefix'])){
		if(!$this->isUser(1)){die("");}
		unset($_GET['addPrefix'],$_GET['ajax_opts']);
		if($this->insertData($_GET,'prefijos')){
			echo "1";
		}else{
			$nombre = $_GET['nombre'];
			$pais = $_GET['pais'];
			if($this->execMysql("UPDATE prefijos SET nombre='$nombre', pais='$pais' WHERE prefijo='".$_GET['prefijo']."' LIMIT 1")>0) echo "2";else
			echo "0";
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['delusr'])){
		if(!$this->isUser(1)){$axu="AND superior='"+$this->sessionGet('id')+"'";}else{$axu="";}
		$ide = $_GET['delusr'];
		if($this->execMysql("DELETE FROM usuarios WHERE id = '$ide' $axu LIMIT 1;")){
			echo "Ok";
		}else{
			echo $ide;
		}
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['delRuta'])){
		if(!$this->isUser(1)){die("error");}
		//if(!$this->isUser(1)){$axu="AND superior='"+$this->sessionGet('id')+"'";}else{$axu="";}
		$idR = $_GET['delRuta'];
		$grupo = $_GET['grupo'];
		if($this->execMysql("DELETE FROM enrutamiento WHERE id = '$idR' AND grupo='$grupo' LIMIT 1;")){
			echo "ok";
		}else{
			echo "error";
		}
		die();
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['priorRuta'])){
		if(!$this->isUser(1)){die("error");}
		//if(!$this->isUser(1)){$axu="AND superior='"+$this->sessionGet('id')+"'";}else{$axu="";}
		$idR = $_GET['priorRuta'];
		$valor = $_GET['valor'];
		if($this->execMysql("UPDATE enrutamiento SET tipo=tipo".($valor>0?'+':'').$valor." WHERE id = '$idR' LIMIT 1;")){
			$nv = $this->getData("SELECT '0',tipo FROM enrutamiento WHERE id = '$idR' LIMIT 1;")[0];
			echo "ok:".$nv;
		}else{
			echo "error:";
		}
		die();
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['limpiarRuta'])){

		if(!$this->isUser(1)){die("error");}
		$idR = $_GET['limpiarRuta'];
		if($this->execMysql("DELETE FROM enrutamiento WHERE grupo = '$idR';")){
			echo "ok";
		}else{
			echo "error";
		}
		die();
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['log'])){
		$lastid = $_GET['log'];
		if($lastid == 'init'){
			$lastid=0;
		}
		$Qdata = $this->getData("SELECT id,uniqueid,mensaje,user,SUBSTRING(clid,1,12) as clid,hora,channel,proveedor,puerto FROM log WHERE id > $lastid ORDER BY id DESC LIMIT 150",true);
		if(is_array($Qdata)){
			$nData = "";
			foreach ($Qdata as $key => $value) {
				$nData[] = $value;
			}
			
			$x = array_keys($Qdata, max($Qdata))[0];unset($Qdata);
			$all = json_encode( array('lastid'=>$x,'data'=>$nData));

			echo  $all;

		}else{
			$all = json_encode( array('lastid'=>$lastid,'data'=>'null'));
			echo $all;
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['procesarPago'])){

		$ide = $_GET['procesarPago'];

		$sql1 = "SELECT * FROM callshop WHERE clid='". $ide ."' AND estado = 0";
		$sql2 = "UPDATE callshop SET estado = 1 WHERE clid='". $ide ."' AND estado = 0";

		$callData=$this->getData($sql1,true);
		if($this->execMysql($sql2)){
			echo "Ok";

		}else{
			echo $ide;
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['setTarifa'])){
		$ide = $_GET['setTarifa'];
		$newPrice = $_GET['price'];
		$usr = $this->sessionGet('id');

		if($tarifa = $this->getData("SELECT * FROM tarifas_callshop WHERE id = '$ide' AND grupo_tarifa = '$usr' LIMIT 1",true)){
			$pref = $tarifa[$ide]['prefix'];
			if($this->execMysql("UPDATE tarifas_callshop SET precio='$newPrice' WHERE id = '$ide' AND grupo_tarifa = '$usr'") !== false){
				$this->execMysql("UPDATE callshop SET precio='$newPrice' WHERE prefix = '$pref' AND cuenta = '$usr'");
				echo "Se ha modificado correctamente la tarifa.";
				
			}else{
				echo "No se ha modificado la tarifa. ERROR";
			}
		}elseif($tarifa = $this->getData("SELECT * FROM tarifas WHERE id = '$ide' AND grupo_tarifa = '".$this->sessionGet('tarifa')."' LIMIT 1",true)){
			$pref = $tarifa[$ide]['prefix'];
			$ins_campos = '';
			$ins_values = '';
			$tarifa[$ide]['grupo_tarifa'] =  $this->sessionGet("id");
			$tarifa[$ide]['iduser'] =  $usr;

			$tarifa[$ide]['precio'] = $newPrice;
			
			foreach ($tarifa[$ide] as $key => $value) {
				$ins_campos .= $key.',';
				$ins_values .= '\''.$value.'\',';
			}

			if(strlen($ins_campos) > 0){
				$ins_campos = substr($ins_campos,0,-1);
				$ins_values = substr($ins_values,0,-1);
				$sql = "INSERT INTO tarifas_callshop ($ins_campos) VALUES ($ins_values)";
				$this->execMysql("UPDATE callshop SET precio='$newPrice' WHERE prefix = '$pref' AND cuenta = '$usr'");
				$this->execMysql($sql);
				echo "Se ha modificado correctamente la tarifa ($pref).";
			}else{
				echo "err";
			}


		}else{
			echo $ide.' - '.$usar_tarifa;
		}

	////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['setTarifa2'])){

		$prefix = str_replace(array('X','x','*'),"%", $_GET['setTarifa2']);
		$newPrice = $_GET['price'];
		$usr = $this->sessionGet('id');
		$totalcambios = 0;
		$totalagregados = 0;
		if($tarifa_cs = $this->getData("SELECT * FROM tarifas WHERE prefix LIKE '$prefix' AND grupo_tarifa = '{$this->sessionGet('tarifa')}'",true)){
		
			foreach ($tarifa_cs as $tarifa_i) {
				$pref = $tarifa_i['prefix'];
				
				if($tarifa = $this->getData("SELECT * FROM tarifas_callshop WHERE prefix = '$pref' AND grupo_tarifa = '$usr'",true)){
					if(is_array($tarifa))foreach ($tarifa as $iTx) {
						$pref = $iTx['prefix'];
						$id2 = $iTx['id'];
						if($totalcambios += $this->execMysql("UPDATE tarifas_callshop SET precio='$newPrice' WHERE id = '$id2' AND grupo_tarifa = '$usr'")){
							$this->execMysql("UPDATE callshop SET precio='$newPrice' WHERE prefix LIKE '$pref' AND cuenta = '$usr'");
						}
					}
				}else{
					
					$ins_campos = '';
					$ins_values = '';

					$tarifa_i['grupo_tarifa'] =  $usr;
					$tarifa_i['iduser'] =  $usr;
					$tarifa_i['precio'] = $newPrice;
					
					foreach ($tarifa_i as $key => $value) {
						$ins_campos .= $key.',';
						$ins_values .= '\''.$value.'\',';
					}

					if(strlen($ins_campos) > 0){
						$ins_campos = substr($ins_campos,0,-1);
						$ins_values = substr($ins_values,0,-1);
						$sql = "INSERT INTO tarifas_callshop ($ins_campos) VALUES ($ins_values)";
						$this->execMysql("UPDATE callshop SET precio='$newPrice' WHERE prefix = '$pref' AND cuenta = '$usr'");
						$this->execMysql($sql);
						$totalagregados++;
					}else{
						die ("error");
					}
				}
	
			}
			
		}

		echo 'Actualizados: '.$totalcambios . ' Agregados: '. $totalagregados;

	////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['tarifaName'])){
		$ide = $_POST['id'];
		$nombre = $_POST['nombre'];
		if($this->execMysql("UPDATE grupos_tarifa SET nombre = '$nombre' WHERE id = '$ide' LIMIT 1")){
			die("1");
		}else{
			die("0");
		}
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['grupoName'])){
		if(!$this->isUser(1)){die("");}
		$ide = $_POST['id'];
		$nombre = $_POST['nombre'];
		if($this->execMysql("UPDATE grupos_enrutamiento SET nombre = '$nombre' WHERE id = '$ide' LIMIT 1")){
			die("1");
		}else{
			die("0");
		}
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['prefixProveedores'])){
		$ide = $_GET['prefixProveedores'];
		$grupo = $this->getData("SELECT '0',tarifa FROM proveedores WHERE id='$ide'")[0];
		if($rs = $this->getData("SELECT prefix,descripcion,FORMAT(precio,2) as precio FROM tarifas_compra WHERE grupo_tarifa='$grupo' ORDER BY descripcion ASC, CHAR_LENGTH(prefix) ASC",FULLROWS)){
			sort($rs);
			echo json_encode(array("estado"=>"ok","result"=>$rs));
			die();
		}else{
			echo json_encode(array("estado"=>"error","result"=>"Este proveedor no tiene asignadas tarifas de compra"));
			die(0);
		}
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}elseif(isset($_GET['updTarifa'])){
		$ide = $_GET['updTarifa'];
		$newPrice = $_GET['price'];
		$usr = $this->sessionGet("id");

		$tarif = $this->getData("SELECT * FROM callshop WHERE id = '$ide' LIMIT 1",true)[$ide];
		
		//$tarifaid = substr($tarif['usuarios'], 0,strpos($tarif['usuarios'], ":"));
		$pref = $tarif['prefix'];
		$spl = $tarif['cuenta'];	
		$usar_tarifa = $this->getData("SELECT '0', tarifa FROM usuarios WHERE id='$spl' LIMIT 1;")[0];
		/*foreach ($spl as $xw) {
			if($usar_tarifa == "NULL"){
				$da = explode(":", $xw);
				
				if($res_tarifa = $this->getData("SELECT 'id', tarifas.id FROM grupos_tarifa,tarifas WHERE tarifas.grupo_tarifa = grupos_tarifa.id AND grupos_tarifa.id = '{$da[1]}' AND tarifas.prefix = '$pref'")){
					$usar_tarifa = $res_tarifa['id'];
				}
			}
		}*/

		if($tarifa = $this->getData("SELECT * FROM tarifas_callshop WHERE id = '$usar_tarifa' AND grupo_tarifa = '$usr' LIMIT 1",true)){
			if($this->execMysql("UPDATE tarifas_callshop SET precio='$newPrice' WHERE prefix = '$pref' AND grupo_tarifa = '$usr' ") !== false){
				if($this->execMysql("UPDATE callshop SET precio='$newPrice' WHERE prefix = '$pref' AND cuenta = '$usr'")){
					echo "Se ha modificado correctamente la tarifa ($pref).";
				}else{
					echo "No se ha modificado la tarifa ($pref).";
				}
			}else{
				echo "No se ha modificado la tarifa ($pref). ERROR";
			}
		}elseif($tarifa = $this->getData("SELECT * FROM tarifas WHERE id = '$usar_tarifa' LIMIT 1",true)){
			$ins_campos = '';
			$ins_values = '';
			$tarifa[$usar_tarifa]['grupo_tarifa'] =  $this->sessionGet("id");
			$tarifa[$usar_tarifa]['precio'] =  $newPrice;
			foreach ($tarifa[$usar_tarifa] as $key => $value) {
				$ins_campos .= $key.',';
				$ins_values .= '\''.$value.'\',';
			}

			if(strlen($ins_campos) > 0){
				$ins_campos = substr($ins_campos,0,-1);
				$ins_values = substr($ins_values,0,-1);
				$sql = "INSERT INTO tarifas_callshop ($ins_campos) VALUES ($ins_values)";
				$this->execMysql("UPDATE callshop SET precio='$newPrice' WHERE prefix = '$pref' AND cuenta = '$usr'");
				$this->execMysql($sql);
				echo "Se ha modificado correctamente la tarifa ($pref).";
			}else{
				echo "err";
			}


		}else{
			echo $ide.' - '.$usar_tarifa;
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	}else{
		echo "nd";
	}
}else
echo "Sesion expirada.";


?>