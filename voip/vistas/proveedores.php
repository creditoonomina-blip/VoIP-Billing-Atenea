<?php
$tarifas = $this->getData('SELECT id,nombre FROM grupos_tarifa WHERE modo = 2');

?><div class="container-fluid">
	<div id="barra">
        <div class="box-typical box-typical-padding">
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-md-2">
                        <a title="Ir atras" href="javascript:window.history.back();" class="btn btn-primary-outline"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                    </div>

                    <div class="col-md-6 text-center"><h4><?php echo ucfirst(MODULO) ?></h4></div>
                    
                    <div class="col-md-4">
                    <div align="right">
                     
	                    <button id="b_ip" title="Validacion IP" class="btn btn-primary"><i class="fa fa-globe" aria-hidden="true"></i></button>

	                    <button id="b_gate" title="Registro Local (Gateway)" class="btn btn-success"><i class="fa fa-hdd-o" aria-hidden="true"></i></button>

	                    <button id="b_sip" title="Registro Remoto (SIP)" class="btn btn-warning"><i class="fa fa-link" aria-hidden="true"></i></button>

                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="box-typical box-typical-padding">
      <div class="row">
        <div class="col-md-12">
          
            <table class="table" id="tabla_proveedores">
              <thead> <tr>
                <th>Nombre</th>
                <th>Host</th>
                <th>IP</th>
                <th title="Llamadas Conectadas / Total Llamdas" >Conteo</th>
                <th title="Radio de éxito promedio">ASR(%)</th>
                <th title="Duración media de las llamada (Segundos)" >ACD(s)</th>
                <th title="Duración Total" >DUR(min:s)</th>
                <th>NAT</th>
                <th>Codecs</th>
                <th>-</th>
              </tr> 
              </thead> 
              <tbody> 

              </tbody> 
            </table>

        </div>
      </div>
    </div>




<!-- Modal sip -->

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-pro-sip" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-content">
        <div class="modal-header">
          <div class="modal-title">Proveedor Nuevo: SIP</div>
        </div>
        <div class="modal-body">

        <form id="form_prov_sip">

          <div class="row">

            <div class="container-fluid">

              <div class="row">

                <div class="col-md-4">Nombre</div>
                <div class="col-md-4">Usuario</div>
                <div class="col-md-4">Clave</div>

              </div>
              <div class="row">

                <input name="id_prov" id="id_prov_sip" type="hidden">
                <div class="col-md-4">

                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-truck"></span>
                    </div>
                    <input name="prov_name" id="id_name_sip" class="form-control SIP" required="" type="text">
                  </div>

                </div>
                <div class="col-md-4">

                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-user"></span>
                    </div>
                    <input name="usr_name" id="id_user_sip" class="form-control SIP" required="" type="text">
                  </div>

                </div>
                <div class="col-md-4">
                  
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-key"></span>
                    </div>
                    <input name="usr_key" id="id_secret_sip" class="form-control SIP" required="" type="text">
                  </div>

                </div>

              </div>
    
              <div class="row"><br>

                <div class="col-md-6">Host</div>
                <div class="col-md-6">NAT</div>

              </div>
              <div class="row">

                <div class="col-md-6">

                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-globe"></span>
                    </div>
                    <input name="host" id="id_host_sip" class="form-control SIP" required="" type="text">
                  </div>

                </div>
                <div class="col-md-6">
                    
                    <select name="nat_prov" class="form-control" id="id_nat_sip">
                      <option value="force_rport,comedia">force_rport,comedia</option>
                      <option value="force_rport">force_rport</option>
                      <option value="comedia">comedia</option>
                      <option value="no">no</option>
                    </select>

                </div>

              </div><br>
              <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-3">Limite de llamadas</div>
                <div class="col-md-5">Tarifa de Compra</div>
              </div>
              <div class="row">
                
                <div class="col-md-2"></div>
                <div class="col-md-3">
                  
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-exclamation-triangle"></span>
                    </div>
                    <input name="call_lim" id="id_call_sip" class="form-control SIP" required="" type="text">
                  </div>

                </div>
                <div class="col-md-5">
                  
                  <select name="tari_com" class="form-control" id="id_tari_sip">
                  <?php echo $this->tarifaCom ?>
                  </select>

                </div>
                
              </div><br>
              <div class="row">
                <div class="col-md-12">Codecs:</div>
              </div>
              <div class="row text-center"><br>
            
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g729" value="g729_sip" checked="" id="id_g729_sip" type="checkbox">
                    <label for="id_g729_sip">g729</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g723" value="g723_sip" checked="" id="id_g723_sip" type="checkbox">
                    <label for="id_g723_sip">g723</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g726" value="g726_sip" checked="" id="id_g726_sip" type="checkbox">
                    <label for="id_g726_sip">g726</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="gsm" value="gsm_sip" checked="" id="id_gsm_sip" type="checkbox">
                    <label for="id_gsm_sip">gsm</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="ulaw" value="ulaw_sip" checked="" id="id_ulaw_sip" type="checkbox">
                    <label for="id_ulaw_sip">ulaw</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="alaw" value="alaw_sip" checked="" id="id_alaw_sip" type="checkbox">
                    <label for="id_alaw_sip">alaw</label>
                  </div>
                </div>

              </div>

            </div>
          </div>

        </form>

        </div>

      <div class="modal-footer">

        <div class="row">
          <div class="col-md-12 text-right">
            <button title="Guardar Proveedor" id="save-pro-sip" type="button" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
            <button title="Salir" id="close-pro-sip" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
          </div>
        </div>

      </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Gateway -->

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-pro-gate" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-content">
        <div class="modal-header">
          <div class="modal-title">Proveedor Nuevo: GATEWAY</div>
        </div>
        <div class="modal-body">

        <form id="form_prov_gate">

          <div class="row">

            <div class="container-fluid">

              <div class="row">

                <div class="col-md-4">Nombre</div>
                <div class="col-md-4">Usuario</div>
                <div class="col-md-4">Clave</div>

              </div>
              <div class="row">

                <input name="id_prov" id="id_prov_gate" type="hidden">
                <div class="col-md-4">

                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-truck"></span>
                    </div>
                    <input name="prov_name" id="name_gate" class="form-control" required="" type="text">
                  </div>

                </div>
                <div class="col-md-4">

                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-user"></span>
                    </div>
                    <input name="usr_name" id="user_gate" class="form-control" required="" type="text">
                  </div>

                </div>
                <div class="col-md-4">
                  
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-key"></span>
                    </div>
                    <input name="usr_key" id="secret_gate" class="form-control SIP" required="" type="text">
                  </div>

                </div>

              </div>
    
              <div class="row"><br>

                <div class="col-md-4">NAT</div>
                <div class="col-md-3">Limite de llamadas</div>
                <div class="col-md-5">Tarifas de Compra</div>

              </div>
              <div class="row">

                <div class="col-md-4">

                    <select name="nat_prov" class="form-control" id="id_nat_gate">
                      <option value="force_rport,comedia">force_rport,comedia</option>
                      <option value="force_rport">force_rport</option>
                      <option value="comedia">comedia</option>
                      <option value="no">no</option>
                    </select>

                </div>
                <div class="col-md-3">
                    
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-exclamation-triangle"></span>
                    </div>
                    <input name="call_lim" id="id_call_gate" class="form-control SIP" required="" type="text">
                  </div>

                </div>
                <div class="col-md-5">
                  
                  <select name="tari_com" class="form-control" id="id_tari_gate">
                  <?php echo $this->tarifaCom ?>
                  </select>

                </div>

              </div><br>
              <div class="row">
                <div class="col-md-12">Codecs:</div>
              </div>
              <div class="row text-center"><br>
            
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g729" value="g729_sip" checked="" id="id_g729_gate" type="checkbox">
                    <label for="id_g729_gate">g729</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g723" value="g723_sip" checked="" id="id_g723_gate" type="checkbox">
                    <label for="id_g723_gate">g723</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g726" value="g726_sip" checked="" id="id_g726_gate" type="checkbox">
                    <label for="id_g726_gate">g726</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="gsm" value="gsm_sip" checked="" id="id_gsm_gate" type="checkbox">
                    <label for="id_gsm_gate">gsm</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="ulaw" value="ulaw_sip" checked="" id="id_ulaw_gate" type="checkbox">
                    <label for="id_ulaw_gate">ulaw</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="alaw" value="alaw_sip" checked="" id="id_alaw_gate" type="checkbox">
                    <label for="id_alaw_gate">alaw</label>
                  </div>
                </div>

              </div>

            </div>
          </div>

        </form>

        </div>

      <div class="modal-footer">

        <div class="row">
          <div class="col-md-12 text-right">
            <button title="Guardar Proveedor" id="save-pro-gate" type="button" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
            <button title="Salir" id="close-pro-gate" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
          </div>
        </div>

      </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal IP -->

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal-pro-ip" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-content">
        <div class="modal-header">
          <div class="modal-title">Proveedor Nuevo: IP</div>
        </div>
        <div class="modal-body">

        <form id="form_prov_ip">

          <div class="row">

            <div class="container-fluid">

              <div class="row">

                <div class="col-md-4">Nombre</div>
                <div class="col-md-4">Host</div>
                <div class="col-md-4">NAT</div>

              </div>
              <div class="row">

                <div class="col-md-4">
                  <input name="id_prov" id="id_prov_ip" type="hidden">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-truck"></span>
                    </div>
                    <input name="prov_name" id="id_name_ip" class="form-control SIP" required="" type="text">
                  </div>

                </div>
                <div class="col-md-4">

                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-globe"></span>
                    </div>
                    <input name="host" id="id_host_ip" class="form-control" required="" type="text">
                  </div>

                </div>
                <div class="col-md-4">
                  
                  <select name="nat_prov" class="form-control" id="id_nat_ip">
                    <option value="force_rport,comedia">force_rport,comedia</option>
                    <option value="force_rport">force_rport</option>
                    <option value="comedia">comedia</option>
                    <option value="no">no</option>
                  </select>

                </div>

              </div><br>

              <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-3">Limite de llamadas</div>
                <div class="col-md-5">Tarifa de Compra</div>
              </div>
              <div class="row">
                
                <div class="col-md-2"></div>
                <div class="col-md-3">
                  
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="fa fa-exclamation-triangle"></span>
                    </div>
                    <input name="call_lim" id="id_call_ip" class="form-control" required="" type="text">
                  </div>

                </div>
                <div class="col-md-5">
                  
                  <select name="tari_com" class="form-control" id="id_tari_ip">
                  <?php echo $this->tarifaCom ?>
                  </select>

                </div>
                
              </div><br>
              <div class="row">
                <div class="col-md-12">Codecs:</div>
              </div>
              <div class="row text-center"><br>
            
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g729" value="g729_sip" checked="" id="id_g729_ip" type="checkbox">
                    <label for="id_g729_ip">g729</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g723" value="g723_sip" checked="" id="id_g723_ip" type="checkbox">
                    <label for="id_g723_ip">g723</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="g726" value="g726_sip" checked="" id="id_g726_ip" type="checkbox">
                    <label for="id_g726_ip">g726</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="gsm" value="gsm_sip" checked="" id="id_gsm_ip" type="checkbox">
                    <label for="id_gsm_ip">gsm</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="ulaw" value="ulaw_sip" checked="" id="id_ulaw_ip" type="checkbox">
                    <label for="id_ulaw_ip">ulaw</label>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="checkbox">
                    <input name="alaw" value="alaw_sip" checked="" id="id_alaw_ip" type="checkbox">
                    <label for="id_alaw_ip">alaw</label>
                  </div>
                </div>

              </div>

            </div>
          </div>

        </form>

        </div>

      <div class="modal-footer">

        <div class="row">
          <div class="col-md-12 text-right">
            <button title="Guardar Proveedor" id="save-pro-ip" type="button" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
            <button title="Salir" id="close-pro-ip" type="button" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i></button>
          </div>
        </div>

      </div>
      </div>
    </div>
  </div>
</div>