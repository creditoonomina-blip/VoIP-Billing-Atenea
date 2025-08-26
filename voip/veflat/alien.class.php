<?php
/* 
* 		Veflat Team.
*
* Clase : ALIEN
* Autor: Jhoubert Rincon
* Veflat Framework v0.8
* 
*
*/

class Alien extends Sesiones{

	var $visibleName = true;
	var $formCols=1;
	var $editQuery=false;
	var $req;
	var $noReq;
	//var $fields;
	function setVisibleName($val)
	{
		$this->visibleName = $val;
	}

	public function alienRequired($d=""){
		$this->req = 'todos';
		$this->noReq = $d;
	}

	private function checkAlienForm($postData,$fields)
	{
		if(count($postData) != count($fields))
		{
			if(count($fields)>0)
			error_log('['.$this->hora().']['.$this->getIp().']['.MODULO.' checkAlienForm]:posted:['.implode(',', $postData).']fields:['.implode(',', $fields).']'."
", 3, WARNING_LOG);
		
			return false;
		}else
		{
			return true;
		}
	}

	private function execPlugins($postData)
	{
		/*
		if (isset($_POST['plugin']))
		{
			$p = explode(",", $_POST['plugin']);
			foreach ($p as $key => $value) {
			include(PLUGIN.'/'.$value.'.php');
			unset($_POST['plugin']);
			}
		}*/
		return true;
	}

	private function checkAlienMode($postData)
	{
		//Comprobar si es desarrollador o usuario final
		//Si es desarrollador, agregar tabla e insertar.
	}

	private function exceAlien($postData){
		$err_code;
//		$this->insertData();

		if(1)
			return true;
		else
			return $err_code;
	}

	function alienEdit($qry){
		$this->editQuery = $qry;
	}

	function makeAlienForm($fields,$cols=0)
	{
		$propTable = "";
		$propForm = "";
		$checkForm = "";
		$tabla = $fields['tabla'];
		unset($fields['tabla']);
		if(!isset($fields['form']['action'])) $fields['form']['action']='?'.$_SERVER['QUERY_STRING'];
		if(!isset($fields['table']['class'])) $fields['table']['class']='table';

		if(is_array($fields))
		{
			if(isset($fields['table']))
			{
				foreach ($fields['table'] as $key => $value) {
					$propTable .= ' '.$key.' = "'.$value.'"';
				}
				unset($fields['table']);
			}else $propTable="";

			if(isset($fields['form']))
			{
				foreach ($fields['form'] as $key => $value) {
					$propForm .= ' '.$key.' = "'.$value.'"';
				}
				unset($fields['form']);
			}else $propForm="";

			$form = "<form method='post' ".$propForm.">
			<table ".$propTable.">";

			$alter = 0;
			if(isset($this->editQuery))
			if($this->editQuery){
				$fields = $this->alienFillData($fields,$this->editQuery);
			}
			$fHidden ="";

			foreach ($fields as $name => $field) 
			{

				if($cols==0){$form.= '<tr>';}

				if(!is_array($field))
				{
						$checkForm[$field] = 1;
						//echo $this->noReq.' => ' .$field.'<br>';
						$form.=($this->visibleName ?'<td>'.(!is_numeric($name)?$name:'&nbsp').'</td>':'').'<td><input class="form-control" type="text" '.($this->req == 'todos' ? (is_array($this->noReq)?(!in_array($field,$this->noReq) ? 'required="required"':''):($this->noReq==$field ? '' : 'required="required"')):'').' name="'.$field.'"></td>';
				}
				else
				{				
					$fieldType = "input";
					$propiedades = "";
					$data = "";//'<option value="">Seleccione...</option>';
					$tdCols = "";
					
					$hidden = false;
					$fieldName = "";
					
					if(isset($field['class'])){
						$field['class'] .= "form-control";
					}else{
						$field['class'] = "form-control";
					}

					foreach ($field as $arg => $value) 
					{
						if($arg == 'name'){$fieldName  = $value;}

						if(isset($field['cols']))
						{
							$alter+=$field['cols'];
							$tdCols = ' colspan="'.$field['cols'].'"';
							unset($field['cols']);
						}

						if($arg == 'type' && $value == 'select')
						{
							$fieldType = "select";
							if(isset($field['data']))
							{							
								foreach ($field['data'] as $optVal => $optDesc) {
									if(is_array($optDesc)){
										$data .= '<option value="'.$optDesc['value'].'" '.(isset($optDesc['selected']) ? 'selected' : ' ').'>'.$optDesc['name'].'</option>';
									}else
									$data .= '<option value="'.$optVal.'">'.$optDesc.'</option>';
								}
								unset($field['data']);
							}else
							{
								$data = '<option value="">Sin datos</option>';
							}
						}
						elseif($arg == 'type' && $value == 'textarea')
						{
							$fieldType = "textarea";
						}elseif($arg == 'type' && $value == 'hidden')
						{
							$hidden = true;
						}elseif($arg != 'data')
						{
							$propiedades .= ' '.$arg.'="'.$value.'"';
							
						}
					}
					
					if($hidden){
						$fHidden.='<input type="hidden" '.$propiedades.'>';
					}else{
						//echo $this->noReq.' => ' .$name.'<br>';

						$form.=($this->visibleName ?'<td>'.(!is_numeric($name)?$name:'&nbsp').'</td>':'').'<td'.$tdCols.'><'.($fieldType=='input'? 'input':$fieldType).' '.$propiedades.' '.($this->req == 'todos' ? (is_array($this->noReq)?(!in_array($fieldName,$this->noReq) ? 'required="required"':''):($this->noReq==$fieldName ? '' : 'required="required"')):'').' >'.($fieldType=='input' ? '':$data.'</'.$fieldType.'>').'</td>';
						
					}
					$checkForm[(isset($field['name'])?$field['name']:'')] = 1;
					$tdCols="";

				}

				if(++$alter>=$cols){$form.= '</tr>
					';$alter=0;}
			}
			$form.=$fHidden;
		}

/**

*/
		if(isset($_POST)){

			if (isset($_POST['submit'])){unset($_POST['submit']);}
			$postData = $_POST;	
			if($this->checkAlienForm($checkForm,$postData))
			{ 
				if($this->execPlugins($postData))
				{ 
					if($this->editQuery)
					{		
						if($this->updateData($postData,$tabla,$this->id))
						{
							$this->okRedir = str_replace("{id}", $this->id, $this->okRedir);
							
							if(isset($this->okMsg)){
								$this->mensaje = $this->okMsg;
							}else{
								$this->mensaje = ACTUALIZADO_MSG;
							}
							
							if(isset($this->okRedir)){
								$this->sessionSet("mensaje",$this->mensaje);
								$this->sessionSet("mensajeFLAG",0);

								$this->redirect($this->okRedir != "" ? $this->okRedir : ACTUALIZADO);
								
							}else{
								$this->redirect(ACTUALIZADO);
								
							}

						}
					}
					else
					{
						
						if($this->insertData($postData,$tabla)){
							if(isset($this->okMsg)){
									$this->mensaje = $this->okMsg;
								}else{
									$this->mensaje = INSERTADO_MSG;
								}

								if(isset($this->okRedir)){

								$this->okRedir = str_replace("{id}", $this->id_insertado, $this->okRedir);

								$this->sessionSet("mensaje",$this->mensaje);
								$this->sessionSet("mensajeFLAG",0);
								$this->redirect( $this->okRedir != "" ? $this->okRedir : INSERTADO);
								
							}else{
								$this->redirect(INSERTADO);
								
							}	
							
						}else{
							$this->mensaje = $this->mysql_error;
						}
					}
				}
			}else{$this->error_msg = "Error al comprobar formulario";}
		}	
/**

*/

		$form .=($alter>0?'</tr>':'').'<tr><td colspan="'.(($this->visibleName ?2:1)*$cols).'" align="center"><input class="btn btn-primary-outline btn-sm" type="submit" value="Guardar"></td></tr>';
		$form .= "</table></form>";

		return $form;
	}


	function alienFillData($form, $qry){
		unset($form['form']);

		//echo $qry;
		$qData = $this->getData($qry,true);
		$k = array_keys($qData);
		foreach ($form as $campo => $valor) {
			if(is_array($valor)){
				
				if(isset($valor['type']) AND ($valor['type'] == 'password') ) {
					$this->omitirEnBlanco[$campo];
				}elseif(isset($valor['type']) AND ($valor['type'] == 'select') ) {
					
					if(isset($qData[$k[0]][$valor['name']])){
						foreach ($form[$campo]['data'] as $optK => $opTV) {
							if(is_array($opTV)){
								if($optK == $qData[$k[0]][$valor['name']]){
									$form[$campo]['data'][$optK]['selected']=true;
								}
							}else
							{
								if($optK == $qData[$k[0]][$valor['name']]){
									$form[$campo]['data'][$optK] = array('value' => $optK,'name' => $opTV ,'selected'=>true);
								}
							}
						}
					}
				}else
				{	
					if(isset($qData[$k[0]][$valor['name']])){
						$form[$campo]['value'] = $qData[$k[0]][$valor['name']];
					}
				}
			}else
			{
				if(isset($qData[$k[0]][$valor])){
					$form[$campo]=array('name'=>$valor, 'value'=>$qData[$k[0]][$valor]);
				}
				
			}
		}
		return $form;
	}
	
	
	public function procesarFiles($limite=0, $directorio = "", $formatos="all")
	{
		

		if(is_string($formatos) AND !$formatos=="all"){
			$pos = strpos($formatos, ",");
			if ($pos === false) {
				$formatos = array_map('trim', explode(',', $formatos));
			} 
		}

		$dir = ($directorio == "" ? "images/" : $directorio);
		$im = array_keys($_FILES)[0];
		
		if(isset($_FILES[$im]) AND is_array($_FILES[$im]['name']))
		{
			$vals = array_keys($_FILES[$im]['name']);

			$limite = ($limite>0 ? (count($vals) > $limite ? $limite : count($vals)) : count($vals));

			for ($i=0; $i < $limite; $i++) {


				$ext=explode('.',$_FILES[$im]['name'][$vals[$i]]);
				$ext = $ext[count($ext)-1];
				$_FILES[$im]["extension"][$vals[$i]] = $ext;
				$_FILES[$im]['name'] = $this->sessionGet("id").time()."_".$i.".".$ext;

				if($formatos == "all" OR $_FILES[$im]["extension"][$vals[$i]] == $formatos OR (is_array($formatos) AND in_array($_FILES[$im]["extension"][$vals[$i]], $formatos) ) ){
					$error = $_FILES[$im]["error"][$vals[$i]];
					if ($error == UPLOAD_ERR_OK) {
						if(!$_FILES[$im]['error'][$vals[$i]]){
							move_uploaded_file($_FILES[$im]['tmp_name'][$vals[$i]], $dir.$_FILES[$im]['name'][$vals[$i]]);
							$img = $dir.$_FILES[$im]['name'][$vals[$i]];
							$_POST[$im.'_'.($i+1)] = $img;
						}
					}
				}
			}	unset($_FILES['imagen']);
		}elseif(isset($_FILES[$im]) AND !is_array($_FILES[$im]['name'])){

				$ext=explode('.',$_FILES[$im]['name']);
				$ext = $ext[count($ext)-1];
				$_FILES[$im]["extension"] = $ext;
				$_FILES[$im]['name'] = $this->sessionGet("id").time().".".$ext;

				if($formatos == "all" OR $_FILES[$im]["extension"] == $formatos OR (is_array($formatos) AND in_array($_FILES[$im]["extension"], $formatos) ) ){
				$error = $_FILES[$im]["error"];
				if ($error == UPLOAD_ERR_OK) {
					if(!$_FILES[$im]['error']){
						move_uploaded_file($_FILES[$im]['tmp_name'], $dir.$_FILES[$im]['name']);
						//echo '<br>'.$vals[$i] . ' -  ' . $dir.$_FILES[$im]['name'] . '  | ';
						$img = $dir.$_FILES[$im]['name'];
						$_POST[$im] = $img;
						unset($_FILES['imagen']);
					}
				}
			}
		}
	}
}

?>
