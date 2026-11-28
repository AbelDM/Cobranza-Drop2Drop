<div class="card shadow mb-4">
  <div class="card-header py-3"><?php echo empty($customer->first_name) ? 'Nuevo Cliente' : 'Editar Cliente'; ?></div>
  <div class="card-body">
    <?php if ($this->session->flashdata('msg_error')): ?>
      <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        <?= html_escape($this->session->flashdata('msg_error')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif; ?>
    <?php if (validation_errors()) { ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo validation_errors('<li>', '</li>'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>

    <?php echo form_open(); ?>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label class="small mb-1" for="dni">Ingresar DNI de cliente</label>
          <div class="input-group">
            <input type="text" id="dni" name="dni" maxlength="20" class="form-control" value="<?php echo set_value('dni', $this->input->post('dni') ? $this->input->post('dni') : $customer->dni); ?>">
            <div class="input-group-append">
              <button type="button" id="buscard" class="btn btn-primary" title="Buscar en RENIEC">
                <i class="fa fa-search"></i>
              </button>
            </div>
          </div>
          <small class="form-text text-muted">Búsqueda desde <span class="text-danger"><i>RENIEC</i></span></small>
        </div>

        <div class="form-group col-md-4">
          <label class="small mb-1" for="nombre">Nombres</label>
          <input class="form-control" id="nombre" name="first_name" type="text" value="<?php echo set_value('first_name', $this->input->post('first_name') ? $this->input->post('first_name') : $customer->first_name); ?>">
        </div>

        <div class="form-group col-md-4">
          <label class="small mb-1" for="apellido">Apellidos</label>
          <input class="form-control" id="apellido" name="last_name" type="text" value="<?php echo set_value('last_name', $this->input->post('last_name') ? $this->input->post('last_name') : $customer->last_name); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label class="small mb-1" for="address">Dirección</label>
          <div class="input-group">
            <input class="form-control" id="address" type="text" name="address" value="<?php echo set_value('address', $this->input->post('address') ? $this->input->post('address') : $customer->address); ?>">
            <div class="input-group-append">
              <button type="button" class="btn btn-outline-primary" onclick="obtenerUbicacion()" title="Obtener ubicación GPS">
                <i class="fa fa-map-marker-alt"></i>
              </button>
            </div>
          </div>
          <div class="mt-1">
            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">
            <button type="button" id="ver_mapa" class="btn btn-link btn-sm p-0" style="display:none;" onclick="verEnMapas()">Ver en Google Maps</button>
          </div>
        </div>

        <div class="form-group col-md-4">
          <label class="small mb-1" for="mobile">Ingresar celular</label>
          <input class="form-control" id="mobile" type="text" name="mobile" value="<?php echo set_value('mobile', $this->input->post('mobile') ? $this->input->post('mobile') : $customer->mobile); ?>">
        </div>

        <div class="form-group col-md-4">
          <label class="small mb-1" for="phone">Ingresar teléfono</label>
          <input class="form-control" id="phone" type="text" name="phone" value="<?php echo set_value('phone', $this->input->post('phone') ? $this->input->post('phone') : $customer->phone); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-3">
          <label class="small mb-1" for="gender">Seleccionar Género</label>
          <select class="form-control" id="gender" name="gender">
            <option value="" <?php if ($customer->gender == 'none' || $customer->gender == '') echo 'selected'; ?>>Seleccionar género</option>
            <option value="masculino" <?php if ($customer->gender == 'masculino') echo 'selected'; ?>>Masculino</option>
            <option value="femenino" <?php if ($customer->gender == 'femenino') echo 'selected'; ?>>Femenino</option>
          </select>
        </div>

        <div class="form-group col-md-3">
          <label class="small mb-1" for="department_id">Departamento</label>
          <select class="form-control" id="department_id" name="department_id">
            <option value="0" <?php if (empty($customer->department_id)) echo 'selected'; ?>>Seleccionar departamento</option>
            <?php $selected_dp = str_pad((string) $customer->department_id, 2, '0', STR_PAD_LEFT); ?>
            <?php foreach ($departments as $dp) : ?>
              <option value="<?php echo html_escape($dp->id); ?>" <?php if ($dp->id == $selected_dp) echo 'selected'; ?>><?php echo html_escape($dp->name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group col-md-3">
          <label class="small mb-1" for="province_id">Provincia</label>
          <select class="form-control" id="province_id" name="province_id">
            <option value="0" <?php if (empty($customer->province_id)) echo 'selected'; ?>>Seleccionar provincia</option>
            <?php if (!empty($provinces)) : foreach ($provinces as $pr) : ?>
              <option value="<?php echo html_escape($pr->id); ?>" <?php if ($pr->id == $customer->province_id) echo 'selected'; ?>><?php echo html_escape($pr->name); ?></option>
            <?php endforeach; endif; ?>
          </select>
        </div>

        <div class="form-group col-md-3">
          <label class="small mb-1" for="district_id">Distrito</label>
          <select class="form-control" id="district_id" name="district_id">
            <option value="0" <?php if (empty($customer->district_id)) echo 'selected'; ?>>Seleccionar distrito</option>
            <?php if (!empty($districts)) : foreach ($districts as $ds) : ?>
              <option value="<?php echo html_escape($ds->id); ?>" <?php if ($ds->id == $customer->district_id) echo 'selected'; ?>><?php echo html_escape($ds->name); ?></option>
            <?php endforeach; endif; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label class="small mb-1" for="business_name">Razón social</label>
          <input class="form-control" id="business_name" type="text" name="business_name" value="<?php echo set_value('business_name', $this->input->post('business_name') ? $this->input->post('business_name') : $customer->business_name); ?>">
        </div>
        <div class="form-group col-md-4">
          <label class="small mb-1" for="ruc">RUC</label>
          <input class="form-control" id="ruc" type="text" name="ruc" value="<?php echo set_value('ruc', $this->input->post('ruc') ? $this->input->post('ruc') : $customer->ruc); ?>">
        </div>
        <div class="form-group col-md-4">
          <label class="small mb-1" for="company">Empresa</label>
          <input class="form-control" id="company" type="text" name="company" value="<?php echo set_value('company', $this->input->post('company') ? $this->input->post('company') : $customer->company); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label class="small mb-1" for="route_id">Ruta asignada</label>
          <?php $selected_route = (string) set_value('route_id', (string) $customer->route_id); ?>
          <select class="form-control" id="route_id" name="route_id" <?php echo has_role('jefe') ? 'required' : ''; ?>>
            <option value="0">Seleccionar ruta</option>
            <?php if (!empty($routes)): foreach ($routes as $rt): ?>
              <option value="<?php echo (int) $rt->id; ?>" <?php echo ($selected_route === (string) $rt->id) ? 'selected' : ''; ?>>
                <?php echo html_escape($rt->name . ($rt->cobrador_name ? ' - Cobrador: ' . $rt->cobrador_name : '')); ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </div>
      </div>

      <button class="btn btn-primary" type="submit">Registrar cliente</button>
      <a href="<?php echo site_url('admin/customers/'); ?>" class="btn btn-dark">Cancelar</a>

    <?php echo form_close(); ?>
  </div>
</div>

<script>
  function obtenerUbicacion() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(position) {
        var latitude = position.coords.latitude;
        var longitude = position.coords.longitude;
        document.getElementById('latitude').value = latitude;
        document.getElementById('longitude').value = longitude;
        document.getElementById('ver_mapa').style.display = 'inline-block';
        var addressInput = document.getElementById('address');
        if (!addressInput.value) {
          addressInput.value = latitude + ', ' + longitude;
        }
      }, function() {
        alert('No se pudo obtener la ubicación actual.');
      });
    } else {
      alert('Tu navegador no soporta geolocalización.');
    }
  }

  function verEnMapas() {
    var latitude = document.getElementById('latitude').value;
    var longitude = document.getElementById('longitude').value;
    if (!latitude || !longitude) return;
    var url = 'https://www.google.com/maps?q=' + encodeURIComponent(latitude + ',' + longitude);
    window.open(url, '_blank');
  }
</script>