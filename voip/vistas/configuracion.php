<?php

function makeForm($params){
	$btn = true;
	if(is_array($params))foreach ($params as $conf) {
		echo '<div class="row"><div class="col-md-3">'.$conf['name'].'</div><div class="col-md-9">';
		if($conf['opt'] == 'bool'){
			echo '<select class="form-control" name="'.$conf['name'].'">';
				echo '<option value="0" '.(0 == $conf['value'] ? 'selected':'').'>No</option>';
				echo '<option value="1" '.(1 == $conf['value'] ? 'selected':'').'>Si</option>';
			echo '</select>';

		}elseif($conf['opt'] == 'int'){
			echo '<input class="form-control" type="number" name="'.$conf['name'].'" value="'.$conf['value'].'">';
		}elseif($conf['opt'] == 'text'){
			echo '<textarea class="form-control" name="'.$conf['name'].'">'.$conf['value'].'</textarea>';
			//echo '<input class="form-control" type="text" name="'.$conf['name'].'" value="'.$conf['value'].'">';
		}elseif($conf['opt'] == 'image'){
			echo '<input class="form-control" type="file" name="'.$conf['name'].'">';
		}elseif(substr($conf['opt'], 0 , 6) == 'select'){
			$opts = substr($conf['opt'], 7);

			$elm = explode(",", $opts);

			echo '<select class="form-control" name="'.$conf['name'].'">';

			foreach ($elm as $v) {
				echo '<option value="'.$v.'" '.($v == $conf['value'] ? 'selected':'').'>'.$v.'</option>';
			}
			echo '</select>';
		}else{
			echo 'IDK';
		}//*/
		echo '</div><br></div><br>';
	
	}else{
		echo "No hay configuraciones disponibles.";
		$btn = false;
	}
	if($btn){
		echo "<div align=\"center\"><input type=\"submit\" name=\"guardar\" class=\"btn btn-primary-outline\" value=\"Guardar\"></div>";
	}
}
?>

<section class="tabs-section">
	<div class="tabs-section-nav tabs-section-nav-icons">
		<div class="tbl">
			<ul class="nav" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" href="#tabs-1-tab-1" role="tab" data-toggle="tab">
						<span class="nav-link-in">
							<i class="font-icon font-icon-cogwheel"></i>
							&nbsp;&nbsp;&nbsp;Atenea &nbsp;&nbsp;&nbsp;
						</span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-2" role="tab" data-toggle="tab">
						<span class="nav-link-in">
							<span class="glyphicon glyphicon-asterisk"></span>
							&nbsp;&nbsp;Asterisk&nbsp;&nbsp;
						</span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-3" role="tab" data-toggle="tab">
						<span class="nav-link-in">
							<i class="fa fa-puzzle-piece"></i>
						&nbsp;&nbsp;&nbsp;&nbsp; Etc &nbsp;&nbsp;&nbsp;&nbsp;
						</span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-4" role="tab" data-toggle="tab">
						<span class="nav-link-in">
							<i class="fa fa-phone"></i>
							Notificaciones
						</span>
					</a>
				</li>
			</ul>
		</div>
	</div><!--.tabs-section-nav-->

	<div class="tab-content">
		<div role="tabpanel" class="tab-pane fade in active" id="tabs-1-tab-1">
		<form action="?configuracion" method="POST" enctype="multipart/form-data">
			<?php makeForm($this->myConfs['Atenea']); ?>
		</form>
		</div><!--.tab-pane-->



		<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-2">
		<form action="?configuracion" method="POST" enctype="multipart/form-data">
			<?php makeForm($this->myConfs['Asterisk']); ?>
		</form>
		</div><!--.tab-pane-->



		<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-3">
		<form action="?configuracion" method="POST" enctype="multipart/form-data">
			<?php makeForm($this->myConfs['Etc']); ?>
		</form>

		</div><!--.tab-pane-->



		<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-4">
		<h4>Servidor de SMS</h4>
	<form action="?configuracion&smsServer" method="POST" id="formAdd">
		<div class="row">
			<div class="col-lg-6">
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-link tx-16 lh-0 op-6"></i></span>
					<input class="form-control" placeholder="Ip" name="ip" placeholder="192.168.0.100:9121" required type="text">
				</div>
			</div>

		</div>

		<br>

		<div class="row">
			<div class="col-md-6">			
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-user tx-16 lh-0 op-6"></i></span>
					<input class="form-control" placeholder="Usuario" name="usuario" required type="text">
				</div>
			</div>

			<div class="col-md-6">			
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-key tx-16 lh-0 op-6"></i></span>
					<input class="form-control" placeholder="Clave" name="clave" required type="password">
				</div>
			</div>
		</div>

<br>
		<div class="row pd-t-30">

			<div class="col-lg-1"></div>
			<div class="col-lg-3">
				<button class="btn btn-primary btn-block" onclick="guardar();return false;"><i class="fa fa-send mg-r-10"></i> Guardar</button>
			</div>

		</div>
		<input type="hidden" name="smsServer" value="1">
			</form>


			<hr>

		</div><!--.tab-pane-->
	</div><!--.tab-content-->
</section>