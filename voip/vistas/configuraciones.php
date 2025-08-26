<?php
$ed = false;

?>

<script type="text/javascript">
	function togg(element){
		$(".C_class").hide();
		$("#"+element).show(300);
	}

$(document).ready(function(){
		$(".pwWW").keyup(function(){
		if($("#pw").val()==""){
			$(".pwWW").removeAttr("required");
		}else{
			$(".pwWW").attr("required","required");
		}
	});

});

</script>


			<section class="tabs-section">
				<div class="tabs-section-nav tabs-section-nav-icons">
					<div class="tbl">
						<ul class="nav" role="tablist">

						<?php if( $this->sessionGet("MEGAUSER") == '1' ){ ?>

							<li class="nav-item">
								<a class="nav-link active" href="#tabs-1-tab-1" role="tab" data-toggle="tab">
									<span class="nav-link-in">
										<i class="font-icon font-icon-cogwheel"></i>
										Cabinas
									</span>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#tabs-1-tab-2" role="tab" data-toggle="tab">
									<span class="nav-link-in">
										<span class="glyphicon glyphicon-wrench"></span>
										Usuario
									</span>
								</a>
							</li>

						<?php } else { ?>
						
							<li class="nav-item">
								<a class="nav-link active" href="#tabs-1-tab-2" role="tab" data-toggle="tab">
									<span class="nav-link-in">
										<span class="glyphicon glyphicon-wrench"></span>
										Usuario
									</span>
								</a>
							</li>

						<?php } ?>

						</ul>
					</div>
				</div><!--.tabs-section-nav-->

				<div class="tab-content">

					<?php if( $this->sessionGet("MEGAUSER") == "1" ): ?>

						<div role="tabpanel" class="tab-pane fade in active" id="tabs-1-tab-1">

							<div class="row">
								<div class="col-md-1"></div>
								<div class="col-md-10">
									<form action="" method="post">
									<?php
										echo implode("\n", $this->configFields);
									?>
									<center><input type="submit" value="Guardar cambios" class="btn btn-success-outline"></center>
								</form>
								</div>
								<div class="col-md-1"></div>
							</div>
							
						</div><!--.tab-pane-->

					<?php endif ?>


					<?php if( $this->sessionGet("MEGAUSER") == '1' ) { ?>

					<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-2">

					<?php } else { ?>

					<div role="tabpanel" class="tab-pane active" id="tabs-1-tab-2">

					<?php } ?>


						<form action="" method="post">
					<div class="row">
						<div class="col-md-1"></div>
						<div class="col-md-10">
						<h4 align="center">Modificar correo electronico</h4>
							Correo<br><input type="text" name="correo" class="form-control" placeholder="correo@redvoz.com" value="<?php echo $this->usrCorreo;?>" ><br>
							<h4 align="center">Cambiar Clave</h4><br>
							Nueva Clave<br><input type="password" id="pw" class="form-control pwWW" name="clave" value="" placeholder="********"><br>
							Repetir Clave<br><input type="password" class="form-control pwWW" name="clave2" value="" placeholder="********"><br>
							<center><input type="submit" value="Guardar cambios" class="btn btn-success-outline"><br></center>
							</table>
						</form>
						<div class="col-md-1"></div>
					</div>
					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-3">
						No hay configuraciones adicionales.
					</div><!--.tab-pane-->

				</div><!--.tab-content-->
			
			</section><!--.tabs-section-->

