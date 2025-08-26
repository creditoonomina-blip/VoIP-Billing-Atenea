<?php
/* 
* 		Veflat, C.A
*
* Modulo: Usuarios
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/

$this->Vista("puertos"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 
//SELECT SUBSTRING(canal,1,2) as nport, COUNT(uniqueid) as Llamadas FROM bit_cdr,proveedores as p, puertos WHERE p.id = puertos.proveedor AND puertos.numero = CAST(SUBSTRING(canal,1,2) AS SIGNED) AND disposition = 'ANSWERED' AND SUBSTRING(canal,3) = 'dinstar33' AND SUBSTRING(canal,3) = p.nombre AND calldate >= DATE_SUB(NOW(), INTERVAL 1 HOUR) group by nport
	if($this->isUser(1,9) ){
		$proveedor = $_GET['s']; 

		if($proveedor == "all"){
			$strProveedor = " LIKE '%' ";
			$strProvName = " LIKE '%' ";
			$this->allProvMode = true;
			$selIndx = "concat(oj.nprov,' : ',CAST(SUBSTRING(canal,1,2) AS SIGNED))";
			$acdSelIndx = "concat(p.nombre,' : ',c.puerto)";
			$sm = "SUM(calllimit)";
		}else{
			$this->allProvMode = false; 
			$strProveedor = " = '$proveedor'";
			$this->proveedorname = $this->getData("SELECT 'nombre',nombre FROM proveedores WHERE id $strProveedor")['nombre'];
			$strProvName = " = '{$this->proveedorname}'";
			$selIndx = "SUBSTRING(canal,1,2)";
			$acdSelIndx = "c.puerto";
			$sm= "calllimit";

			$func = $this->getData("SELECT 'da',tipo_funcionamiento FROM proveedores WHERE id $strProveedor")['da'];

		}

		if($func == 2){
			$this->Vista("default");
			
			$this->execMysql("DELETE FROM puertos WHERE proveedor='$proveedor'");

			if($this->execMysql("INSERT INTO puertos (numero,proveedor,estado,segundos,tarificacion,activo) VALUES (0,'$proveedor',0,0,0,1)")){
				$this->contenido ="Se ha configurado {$this->proveedorname} como gateway normal, no requiere configuracion adicional..";
				$this->redirect("?proveedores");
			}


		}else{

				$this->ACD = $this->getData("SELECT $acdSelIndx as id, concat( TRUNCATE((SUM(billsec)/COUNT(billsec))/60,2),' Mins' ) as ACD
											FROM CDR as c, proveedores as p, puertos as dp
											WHERE dp.proveedor = c.proveedor AND dp.numero = c.puerto AND c.proveedor = p.id AND c.proveedor $strProveedor AND hora >= IF(dp.lastclear >= DATE_SUB(NOW(), INTERVAL 1 HOUR),dp.lastclear,DATE_SUB(NOW(), INTERVAL 1 HOUR)) GROUP BY c.puerto 
											ORDER BY puerto");
											
				$n = $this->getData("SELECT 'calllimit',$sm FROM proveedores WHERE id $strProveedor");
						


				$conectadas = $this->getData("SELECT $selIndx as bport, COUNT(uniqueid) as Llamadas
											FROM bit_cdr as bc LEFT OUTER JOIN (
												SELECT proveedores.nombre nprov,concat(IF(LENGTH(puertos.numero) = 1 , '0',''),puertos.numero) as nport, lastclear 
												FROM puertos, proveedores WHERE proveedores.id = puertos.proveedor AND lastclear >= DATE_SUB(NOW(), INTERVAL 60 MINUTE)) as oj 
												ON oj.nport = SUBSTRING(bc.canal,1,2) AND SUBSTRING(canal,3) = oj.nprov
											WHERE disposition = 'ANSWERED' AND SUBSTRING(canal,3) $strProvName  AND calldate >= IF(oj.lastclear >= DATE_SUB(NOW(), INTERVAL 60 MINUTE),oj.lastclear,DATE_SUB(NOW(), INTERVAL 60 MINUTE)) group by SUBSTRING(canal,1,2), SUBSTRING(canal,3)");
													


				$fallidas = $this->getData("SELECT $selIndx as bport, COUNT(uniqueid) as Llamadas
											FROM bit_cdr as bc LEFT OUTER JOIN (
												SELECT proveedores.nombre nprov,concat(IF(LENGTH(puertos.numero) = 1 , '0',''),puertos.numero) as nport, lastclear 
												FROM puertos, proveedores WHERE proveedores.id = puertos.proveedor AND lastclear >= DATE_SUB(NOW(), INTERVAL 60 MINUTE)) as oj 
												ON oj.nport = SUBSTRING(bc.canal,1,2) AND SUBSTRING(canal,3) = oj.nprov
											WHERE disposition = 'ANSWERED' AND SUBSTRING(canal,3) $strProvName  AND calldate >= IF(oj.lastclear >= DATE_SUB(NOW(), INTERVAL 60 MINUTE),oj.lastclear,DATE_SUB(NOW(), INTERVAL 60 MINUTE)) group by SUBSTRING(canal,1,2), SUBSTRING(canal,3)");
													
				$fails = $this->getData("SELECT $selIndx as bport, COUNT(status) as Llamadas
									FROM fails LEFT OUTER JOIN (
										SELECT proveedores.nombre nprov,concat(IF(LENGTH(puertos.numero) = 1 , '0',''),puertos.numero) as nport, lastclear 
										FROM puertos, proveedores WHERE proveedores.id = puertos.proveedor AND lastclear >= DATE_SUB(NOW(), INTERVAL 60 MINUTE)) as oj 
										ON oj.nport = SUBSTRING(canal,1,2) AND SUBSTRING(canal,3) = oj.nprov
									WHERE SUBSTRING(canal,3) $strProvName  AND fecha >= IF(oj.lastclear >= DATE_SUB(NOW(), INTERVAL 60 MINUTE),oj.lastclear,DATE_SUB(NOW(), INTERVAL 60 MINUTE)) group by SUBSTRING(canal,1,2), SUBSTRING(canal,3)");
											

			if(isset($conectadas) AND is_array($conectadas))
			foreach ($conectadas as $key => $value) {
				if(isset($fallidas[$key])){			
    				$total = $conectadas[$key]+$fallidas[$key]+(isset($fails[$key])?$fails[$key]:0);
    				$ASRaux=  ((($conectadas[$key]/$total)*100));

				}else{
					$total = $conectadas[$key];
					$ASRaux = 100;
					$fallidas[$key] = (isset($fails[$key])?$fails[$key]:0);
				}
			    $this->ASR[$key] = '<span align="center">'.number_format($ASRaux, 2, ',', '') ."%	<br> <span style='color:green'>".$conectadas[$key]."</span>/<span style='color:red'>".($fallidas[$key]+(isset($fails[$key])?$fails[$key]:0))."</span>/<span style='color:blue'>".$total."</span></span>";	
			}
			if(isset($fallidas) AND is_array($fallidas))
			foreach ($fallidas as $key => $value) {
				if(!isset($conectadas[$key])){			
    				$total = $fallidas[$key];
    				$conectadas[$key] = 0;
    				$ASRaux= 0;
    				$this->ASR[$key] = '<span align="center">'.number_format($ASRaux, 2, ',', '') ."%	<br> <span style='color:green'>".$conectadas[$key]."</span>/<span style='color:red'>".($fallidas[$key]+(isset($fails[$key])?$fails[$key]:0))."</span>/<span style='color:blue'>".$total."</span></span>";	
				}  
			}

			if(isset($fails) AND is_array($fails))
			foreach ($fails as $key => $value) {
				if(!isset($conectadas[$key]) AND !isset($fallidas[$key])){			
    				$total = $fails[$key];
    				$conectadas[$key] = 0;
    				$fallidas[$key] = 0;
    				$ASRaux= 0;
    				$this->ASR[$key] = '<span align="center">'.number_format($ASRaux, 2, ',', '') ."%	<br> <span style='color:green'>".$conectadas[$key]."</span>/<span style='color:red'>".($fallidas[$key]+(isset($fails[$key])?$fails[$key]:0))."</span>/<span style='color:blue'>".$total."</span></span>";	
				}  
			}


			//echo "SELECT SUBSTRING(canal,1,2) as nport, COUNT(uniqueid) as Llamadas FROM bit_cdr WHERE disposition = 'ANSWERED' AND SUBSTRING(canal,3) $strProvName group by nport";
			$this->puertos =$n['calllimit'];
			

			if(isset($_POST['numero'])){
				//var_dump($_POST);	

				$this->total = 0;
				$this->error = 0;

				$this->mmssjj=$proveedor.'<hr>';
				$pIn = "";


				if($_POST['iniPort'] == 1){
					if(isset($_POST['numero'][0])){$add=1;}else{$add=0;}
				}elseif($_POST['iniPort'] == 0){
					if(!isset($_POST['numero'][0])){$add=-1;}else{$add=0;}
				}
				
				//$cnt = 1;

				foreach ($_POST['numero'] as $key => $value) {
					$ports['numero'] = $_POST['numero'][$key]+$add;
					$ports['proveedor'] = $proveedor;
					$ports['estado'] = 0;
					$ports['segundos'] = $_POST['segundos'][$key]*$_POST['tarificacion'][$key];
					$ports['tarificacion'] = $_POST['tarificacion'][$key];
					$ports['activo'] = (isset($_POST['activo'][$key]) ? 1 : 0);
					$pIn .= ($pIn == "" ? $ports['numero'] : ','.$ports['numero']);
				

					if($rw = $this->getData("SELECT 0,id FROM puertos WHERE numero = '{$ports['numero']}' AND proveedor = '$proveedor'")){							
						$this->updateData($ports,"puertos",$rw[0]);
						//echo "EDITADO";;
					}
					else
					{
						$this->insertData($ports,"puertos");
					}
				}
				$this->execMysql("DELETE FROM puertos WHERE proveedor='$proveedor' AND numero NOT IN ($pIn);");

				$this->sessionSet("mensaje","Puertos actualizados correctamente!");
				$this->redirect('?'.MODULO.'&s='.$_GET['s']);
			}

		} // END FUNC 1


	}else{
		$this->no = true;
	}

	
}

?> 