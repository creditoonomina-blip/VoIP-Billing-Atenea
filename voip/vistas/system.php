

<div class="col-md-12" >
	
	<div class="col-md-4">

		<section class="widget">
						<header class="widget-header-dark">Espacio Usado</header>
						<div class="tab-content widget-tabs-content">
							
								<div class="circle-progress-bar-typical pieProgress"
									 role="progressbar" data-goal="<?=$this->usedDiskPercent;?>"
									 data-barcolor="#00a8ff"
									 data-barsize="10"
									 aria-valuemin="0"
									 aria-valuemax="100">
									<span class="pie_progress__number">0%</span>
								</div>
							
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">
							
								<li class="nav-item">
									<a class="nav-link blue" href="#w-2-tab-2">
										<i class="font-icon font-icon-folder"></i>
										<?=$this->usedDisk;?> de <?=$this->totalDisk;?>
									</a>
								</li>
							
							</ul>
						</div>
		</section>

	</div>

	<div class="col-md-4">

		<section class="widget">
						<header class="widget-header-dark">MEMORIA RAM</header>
							<div class="tab-content widget-tabs-content">
							
								<div class="circle-progress-bar-typical pieProgress"
									 role="progressbar" data-goal="<?=$this->RAM['porcentaje'];?>"
									 data-barcolor="#00a8ff"
									 data-barsize="10"
									 aria-valuemin="0"
									 aria-valuemax="100">
									<span class="pie_progress__number">0%</span>
								</div>
							
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">
							
								<li class="nav-item">
									<a class="nav-link blue" href="#w-2-tab-2">
										<i class="font-icon font-icon-zigzag"></i>
										Usada <?=$this->RAM['total'].' De '.$this->RAM['usada'];?>
									</a>
								</li>
							
							</ul>
						</div>
		</section>

	</div>


	<div class="col-md-4">

		<section class="widget">
						<header class="widget-header-dark">PROCESADOR</header>
						<div class="tab-content widget-tabs-content">
								<div class="circle-progress-bar-typical pieProgress"
									 role="progressbar" data-goal="<?=$this->CPU;?>"
									 data-barcolor="#00a8ff"
									 data-barsize="10"
									 aria-valuemin="0"
									 aria-valuemax="100">
									<span class="pie_progress__number">0%</span>
								</div>
						
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">
							
								<li class="nav-item">
									<a class="nav-link blue" href="#w-2-tab-2">
										<i class="font-icon font-icon-speed"></i>
										USO TOTAL DEL PROCESADOR
									</a>
								</li>
							
							</ul>
						</div>
		</section>

	</div>

</div>



<div class="col-md-12" >

	<div class="col-md-3">

		<section class="widget widget-tabs-compact">
						<div class="tab-content widget-tabs-content">
							<div class="tab-pane active" id="w-4-tab-1" role="tabpanel">
								<div class="user-card-row">
									<div class="tbl-row">
									
										<div class="tbl-cell">
											<p class="user-card-row-name font-16"><span class="fa fa-asterisk"></span> Servidor VOIP</p>
											<p class="user-card-row-email font-12"><?=$this->asteriskState;?> </p>
										</div>
									</div>
								</div>
							</div>
						 
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">
								<li class="nav-item">
									<a class="nav-link blue" href="?system&asteriskService=2">
										<i class="font-icon font-icon-refresh"></i>
										Recargar
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link green" href="?system&asteriskService=1">
										<i class="font-icon font-icon-play"></i>
										Iniciar
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link orange" href="?system&asteriskService=3">
										<i class="font-icon font-icon-refresh-2"></i>
										Reiniciar
									</a>
								</li>
							</ul>
						</div>
		</section>

	</div>

	<div class="col-md-3">

					<section class="widget widget-tabs-compact">
						<div class="tab-content widget-tabs-content">
							<div class="tab-pane active" id="w-4-tab-1" role="tabpanel">
								<div class="user-card-row">
									<div class="tbl-row">
									
										<div class="tbl-cell">
											<p class="user-card-row-name font-16"><span class="fa fa-globe"></span> Servidor web</p>
											<p class="user-card-row-email font-12"><?=$this->apache2State;?></p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">							
						
								<li class="nav-item">
									<a class="nav-link blue" href="?system&apacheService=3">
										<i class="font-icon font-icon-refresh-2"></i>
										Reiniciar
									</a>
								</li>
							</ul>
						</div>
		</section>

	</div>

	<div class="col-md-3">


		<section class="widget widget-tabs-compact">
						<div class="tab-content widget-tabs-content">
							<div class="tab-pane active" id="w-4-tab-1" role="tabpanel">
								<div class="user-card-row">
									<div class="tbl-row">
									
										<div class="tbl-cell">
											<p class="user-card-row-name font-16"><span class="fa fa-database"></span> Base de datos</p>
											<p class="user-card-row-email font-12"><?=$this->mysqldState;?> </p>
										</div>
									</div>
								</div>
							</div>
						
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">
								<li class="nav-item">
									<a class="nav-link blue" href="?system&mysqlService=3">
										<i class="font-icon font-icon-refresh-2"></i>
										Reiniciar
									</a>
								</li>
							</ul>
						</div>
		</section>

	</div>
		<div class="col-md-3">


		<section class="widget widget-tabs-compact">
						<div class="tab-content widget-tabs-content">
							<div class="tab-pane active" id="w-4-tab-1" role="tabpanel">
								<div class="user-card-row">
									<div class="tbl-row">
										<div class="tbl-cell">
											<p class="user-card-row-name font-16"><span class="fa fa-trash"></span> Registros del sistema</p>
											<p class="user-card-row-email font-12">Liberar espacio en el sistema</p>
										</div>
									</div>
								</div>
							</div>
						
						</div>
						<div class="widget-tabs-nav colored">
							<ul class="tbl-row" role="tablist">							
						
								<li class="nav-item">
									<a class="nav-link orange" href="?system&clearLogs">
										<i class="font-icon font-icon-trash"></i>
										Liberar espacio
									</a>
								</li>
							</ul>
						</div>
		</section>

	</div>

	


</div>



