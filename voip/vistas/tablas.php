<div class="box-typical box-typical-padding">
	<table class="table table-hover" cellspacing="0" id="datatable-ajax" data-url="?ajax_gestion_prefijos&tabla=true">
		<thead>
			<tr>
				<th>NOMBRE</th>
				<th>PREFIJO</th>
				<th>PAIS</th>
			</tr>
		</thead>
		<tbody>
		</tbody>
	</table>
</div>


<!-- Modal Con boton -->

<button class="btn btn-primary" id="newUser">Modal</button>

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-usuarios" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-content">
        <div class="modal-header">
          <div class="modal-title">Titulo del modal</div>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button id="save_prefijo" type="button" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
          <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times" aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </div>
</div>