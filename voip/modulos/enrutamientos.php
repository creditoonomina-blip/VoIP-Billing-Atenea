<?php
/* 
* 		Veflat, C.A
*
* Modulo: Reglas de ruta
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/

$this->Vista("default"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
$this->contenido ="";

if($this->logeado(true)){
	if($this->sessionGet("id_grupo") == 1 OR $this->sessionGet("id_grupo") == 2){

		if(isset($_GET['g']) AND $_GET['g'] != "" OR isset($_GET['ed']) AND $_GET['ed'] != "" ){
		

			if(isset($_GET['deli']) AND $_GET['deli'] != ""){	
				if($this->execMysql("DELETE FROM enrutamiento WHERE id = '{$_GET['deli']}' LIMIT 1;")){
					$this->mensaje ="Se ha eliminado el enrutamiento correctamente.";
				}else{
					$this->mensaje ="ERROR!";
				}
			}

			$grupo = (isset($_GET['g']) ? $_GET['g'] : '');
			
			$modo = array('1'=>'Prioridad','2'=>'Porcentaje');
			$defVal = array('1'=>'1','2'=>'0');
			$x = $this->getData("SELECT 'modo', tipo FROM grupos_enrutamiento WHERE id='$grupo' LIMIT 1");

			$enrutam_1 = array(
				'tabla' => 'enrutamiento',
				'form' => array('action'=>(isset($_GET['g']) ? "?".MODULO."&g=".$_GET['g']: "?".MODULO).(isset($_GET['ed']) ? '&ed='.$_GET['ed'] : '') ),

				'Tipo' => array('name'=>'tipo','type'=>'hidden','class'=>'chngr', 'value'=>'1'),
				'Prefijo' => 'prefix',
				'Quitar' => 'quitar',
				'Agregar' => 'agregar',
				$modo[$x['modo']] =>  array('name'=>'tipo','type'=>'number','min'=>'1','max'=>'100', 'value'=>$defVal[$x['modo']]),
				'Proveedor' => array('type'=>'select','name'=>'proveedor', 'data'=>$this->getData("SELECT id, nombre FROM proveedores WHERE 1")),
				' ' => array('type'=>'hidden','name'=>'grupo', 'value'=>$grupo),
			);

			if(isset($_GET['ed'])){ 
				$this->id = $_GET['ed'];
				$editQry = "SELECT * FROM enrutamiento WHERE id='".$this->id."' LIMIT 1";
				$this->alienEdit($editQry);
			}

			$this->okRedir="?enrutamientos&g=".$grupo;
			$this->contenido .= $this->makeAlienForm($enrutam_1);
			
			$Qdata = $this->getData("SELECT e.prefix,e.quitar,e.agregar,p.nombre,e.tipo,e.no_saltar,e.id as iid,e.id, IF(activo=1,'Desactivar', 'Activar') as actdes, IF(activo=1,'warning', 'success') as btn FROM enrutamiento as e, proveedores as p WHERE e.grupo = ".$grupo." AND e.proveedor = p.id ORDER BY  prefix ASC,LENGTH(prefix) ASC,tipo ASC",true);
		
			if(isset($Qdata) AND count($Qdata)>0){
				$rep = array(
					
					'iid' => array(
						'formato'=>'<a href="javascript:activarDesactivar({id},\'adid_{id}\');" id="adid_{id}" class="btn btn-{btn}-outline btn-sm">{actdes}<a/>',
						'titulo'=>'Acciones'),

					'id' => array('formato'=>'','titulo'=>''),

					'tipo' => array(
						//'formato'=>'<a href="?enrutamientos&g='.$grupo.'&ed={id}">Editar<a/>',
						'titulo'=>$modo[$x['modo']]),
					
					'actdes' => array(
						'formato'=>'<a href="?enrutamientos&g='.$grupo.'&ed={id}" class="btn btn-info-outline btn-sm">Editar<a/>',
						'titulo'=>''),

					'no_saltar' => array(
						'1' => 'checked="checked"',
						'0' => '',
						'formato'=>'<input type="checkbox" {field} id="{id}" class="typCheck" onClick="no_saltar({id})">',
						'titulo'=>'No saltar'),

					'btn' => array(
						'formato'=>'<a href="'.(isset($_GET['g']) ? "?".MODULO."&g=".$_GET['g']: "?".MODULO).'&deli={id}" class="btn btn-danger-outline btn-sm">Eliminar<a/>',
						'titulo'=>''),

				);

				$this->contenido .= '
<script>

        function actDesListener() {
            var d = this.responseText;
         
        }

        function activarDesactivar(val,dm){
        		var oReq = new XMLHttpRequest();
                oReq.addEventListener("load", actDesListener);
                oReq.open("GET", "?ajax_opts&ide="+val);
                oReq.send();

                var objBoton = document.getElementById(dm); 

                if (objBoton.className == "btn btn-warning-outline btn-sm" ){
					objBoton.className = "btn btn-success-outline btn-sm";
					objBoton.innerHTML = "Activar";
                }else{
					objBoton.className = "btn btn-warning-outline btn-sm";
					objBoton.innerHTML = "Desactivar";
                }

                
        }  


        function ad_ns() {
            var re = this.responseText;
            if(re == "Ok"){
            	alert(re);
            }else{
            	alert("Error al modificar el id:"+re);
            	//$("#")
            	//$(this).parent().children()[0].id;
            	//document.getElementById(re).checked = false;
            }
            
        }
        function no_saltar(val){
        		var oReq = new XMLHttpRequest();
                oReq.addEventListener("load", ad_ns);
                oReq.open("GET", "?ajax_opts&ide_ns="+val);
                oReq.send();
        }  


 document.onreadystatechange = function () {
     if (document.readyState == "complete") {
     	
     	$(".iCheck-helper").click(function(){
  			no_saltar($(this).parent().children()[0].id);
  			console.log($(this).parent().children()[0].id);
  		});
   }
 }



  
</script><br>'.$this->arrayTable($Qdata,true,$rep,"table-striped table-hover");	
			}
		}else
		{
			die("A!?");
		}
		unset($_SESSION['edit']);
	}else{
		$this->no = true;
	}

	
}

?> 
