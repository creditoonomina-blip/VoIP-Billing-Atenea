<?php
if(1)
{

		$proveedor = $_GET['s']; 

			if($proveedor == "all"){
				$strProveedor = " LIKE '%' ";
				$strProvName = " LIKE '%' ";
				$this->allProvMode = true;
				$selIndx = "concat(oj.nombre,' : ',SUBSTRING(canal,1,2))";
				$acdSelIndx = "concat(proveedor.nombre,' : ',c.puerto)";
				$sm = "SUM(calllimit)";
				$menor = 0; 
				$numb = $this->getData("SELECT concat(proveedores.nombre,' : ',puertos.numero) as nn, puertos.numero as portid, proveedores.id as provid, puertos.* FROM puertos,proveedores WHERE puertos.proveedor = proveedores.id ORDER BY proveedores.nombre, puertos.numero",true);
			
			}else{
				$this->allProvMode = false;
				$strProveedor = " = '$proveedor'";
				$this->proveedorname = $this->getData("SELECT 'nombre',nombre FROM proveedores WHERE id $strProveedor");
				$this->proveedorname = $this->proveedorname['nombre'];
				$strProvName = " = '{$this->proveedorname}'";
				$selIndx = "SUBSTRING(canal,1,2)";
				$acdSelIndx = "c.puerto";
				$sm= "calllimit";
				$numb = $this->getData("SELECT * FROM puertos WHERE proveedor='".$_GET['s']."'",true);
					$menor = 2;

				if(is_array($numb)){
					foreach ($numb as $row_key => $rows) {
						$menor = ($rows['numero'] < $menor ? $rows['numero'] : $menor );
						$numero[$rows['numero']] = $rows;
					}
				}
			}



		
	

?>

<div class="row">
	<div class="col-md-12">
		
		<form method="POST" action="">
			
				<div class="col-md-12 asd" id="puertos" style="display:block;">

					<h3 align="center"><small> Proveedor:</small> <b><?php echo $this->proveedorname; ?></b></h3>
<hr>

				&nbsp;&nbsp;<b>Seleccione el puerto inicial:</b>
				<select name="iniPort" onchange="changeNum(this.value);"> <option value="0">0</option><option value="1" <?php echo ($menor > 0 ? 'selected':''); ?> >1</option></select>

			<hr>
			<div id="previewNum"></div><a class="btn btn-success" href="javascript:actAll();">Act Todos</a><a class="btn btn-danger" href="javascript:desAll();">Des Todos</a>
			<table class="table table-striped table-hover">
				<tr>
					<th>N°</th>
					<th>Tarificacion</th>
					<th>Disponible</th>
					<th>Activo</th>	
					<th>ACD</th>
					<th>ASR</th>
					<th></th>
					<th></th>
				</tr>	
				<tr>
					<th></th>
					<th></th>
					<th></th>
					<th></th>	
					<th></th>
					<th></th>
					<th></th>
					<th></th>		
				</tr>

				

				<?php

				if($proveedor == "all"){
					foreach ($numb as $key => $value) {
							echo '<tr>
									<td><input type="hidden" name="numero['.$key.']" value="'.$value['nn'].'"><div class="inum">'.$value['nn'].'</div></td>
									<td></td><td>'.($value['tarificacion'] == 1 ? $value['segundos']:$value['segundos']/60).'</td>
									<td>'.(isset($this->ACD[$value['nn']]) ? $this->ACD[$value['nn']] : 'N/D' ).'</td>
									<td>'.(isset($this->ASR[$value['nn']]) ? $this->ASR[$value['nn']] : 'N/D' ).'</td>
									<td><span class="btn btn-warning btn-xs " onClick="clearPort(\''.$value['provid'].'_'.$value['portid'].'\');">Clear</span></td>
								</tr>';
					}

				}else{
					$n = $this->puertos;
					for ($i=($menor==0?0:1); $i < $n+($menor==0?0:1); $i++){ 

						if(isset($numero[$i])){
							$asi = (strlen($numero[$i]['numero'])==1? '0'.$numero[$i]['numero'] : $numero[$i]['numero']);							
							echo '<tr>
									<td><input type="hidden" name="numero['.$i.']" value="'.$numero[$i]['numero'].'"><div class="inum">'.$numero[$i]['numero'].'</div></td>
									<td><select name="tarificacion['.$i.']"><option value="1" '.($numero[$i]['tarificacion'] == 1 ? 'selected' : '' ).'>Segundos</option><option value="60" '.($numero[$i]['tarificacion'] == 60 ? 'selected' : '' ).'>Minutos</option></select></td>
									<td><input type="text" size="5" name="segundos['.$i.']" value="'.($numero[$i]['tarificacion'] == 1 ? $numero[$i]['segundos']:$numero[$i]['segundos']/60).'"></td>
									<td><input type="checkbox"  class="activo" '.($numero[$i]['activo']==1 ? 'checked' : '' ).' name="activo['.$i.']" value="'.$i.'"></td>
									<td>'.(isset($this->ACD[$numero[$i]['numero']]) ? $this->ACD[$numero[$i]['numero']] : 'N/D' ).'</td>
									<td>'.(isset($this->ASR[$asi]) ? $this->ASR[$asi] : 'N/D' ).'</td>
									<td><span class="btn btn-warning btn-xs " onClick="clearPort(\''.$_GET['s'].'_'.$numero[$i]['numero'].'\');">Clear</span></td>
								</tr>';
						}else{
							echo '<tr>
									<td><input type="hidden" name="numero['.$i.']" value="'.$i.'"><div class="inum">'.$i.'</div></td>
									<td><select name="tarificacion['.$i.']"><option value="1">Segundos</option><option value="60">Minutos</option></select></td>
									<td><input type="text" size="5" name="segundos['.$i.']"></td>
									<td><input type="checkbox" class="activo" checked name="activo['.$i.'] value="'.$i.'"><small><small style="color:red;"> &nbsp; &nbsp; &nbsp; *Nuevo</small></small></td>
									<td>'.(isset($this->ACD[$i]) ? $this->ACD[$i] : 'N/D' ).'</td>
									<td>'.(isset($this->ASR[(strlen($i)==1? '0'.$i : $i )]) ? $this->ASR[(strlen($i)==1? '0'.$i : $i )] : 'N/D' ).'</td>
									<td><span class="btn btn-warning btn-xs " onClick="clearPort(\''.$_GET['s'].'_'.$i.'\');">Clear</span></td>
								</tr>';
						//die($n.' < '.$i);
						}
					}
				}
				
		//			echo $this->puertos;
				?> 
				</table>
				<input type="submit" class="btn btn-primary" value="Guardar">
			</div>

			<div class="col-md-12 asd" id="default" style="display:none;">
				<?php
					if(isset($this->default)){echo $this->default;}
				?> 
				<input type="submit" class="btn btn-primary" value="Guardar">
			</div>
			
		</form>
	</div>
</div>

<script>

var dialTemp = "";

function changeNum(d){
	 $(".inum").each(function (index) 
        { 
        	 var num = document.getElementsByName('numero['+index+']');
        	 num.value = d;
        	 $(this).fadeOut(function() {
			  $(this).text(d).fadeIn();
			  $(this).enable

			   d++;
			});
        });
}


function actAll(){
		$(".activo").attr('checked', true);
}

function desAll(){
		$(".activo").removeAttr("checked");
}

function reqListener () {
  	var d = this.responseText;
    alert(d);
}

function clearPort(id){ 
	var oReq = new XMLHttpRequest();
		oReq.addEventListener("load", reqListener);
		oReq.open("GET", "?ajax_port&idp="+id);
		oReq.send();
}

</script>


<?php
}

?>