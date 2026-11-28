<div class="card shadow mb-4">
  <div class="card-header py-3">Crear prestamo </div>
  <div class="card-body">
    <?php if ($this->session->flashdata('msg_error')): ?>
      <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        <?= html_escape($this->session->flashdata('msg_error')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif ?>
    <?php if(validation_errors()) { ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo validation_errors('<li>', '</li>'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <?php echo form_open('admin/loans/edit', 'id="loan_form"'); ?>

      <div class="form-row">
        <div class="form-group col-12 col-md-8">
          <label class="small mb-1" for="dni">Buscar cliente por DNI</label>
          <div class="input-group">
            <input type="text" id="dni" class="form-control">
            <input type="hidden" name="customer_id" id="customer">
            <div class="input-group-append">
              <button type="button" id="btn_buscar" class="btn btn-primary">
                <i class="fa fa-search"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="dni_cst">DNI</label>
          <input class="form-control" id="dni_cst" type="text" disabled>
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="name_cst">Nombre completo</label>
          <input class="form-control" id="name_cst" type="text" disabled>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="cr_amount">Monto prestamo</label>
          <input class="form-control" id="cr_amount" type="number" step="0.01" min="0.01" name="credit_amount">
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="in_amount">Interes %</label>
          <input class="form-control" id="in_amount" type="number" step="0.01" min="0" name="interest_amount">
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="fee">Nro cuotas</label>
          <input class="form-control" id="fee" type="number" min="1" name="num_fee">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="payment_m">Forma de pago</label>
          <select class="form-control" id="payment_m" name="payment_m">

            <option value="diario_lv">DIARIO (LUNES A VIERNES)</option>
            <option value="diario_ls">DIARIO (LUNES A SABADO)</option>
            <option value="diario_ld">DIARIO (LUNES A DOMINGO)</option>
            <option value="semanal">SEMANAL</option>
            <option value="quincenal">QUINCENAL</option>
            <option value="mensual">MENSUAL</option>
            
          </select>
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="exampleFormControlSelect2">Tipo moneda</label>
          <select class="form-control" id="exampleFormControlSelect2" name="coin_id">

            <?php foreach ($coins as $coin): ?>
              <option value="<?php echo $coin->id ?>"><?php echo $coin->short_name ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="date">Fecha emisión del prestamo</label>
          <input class="form-control" id="date" type="date" name="date">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12 col-md-6">
          <label class="small mb-1" for="loan_route_id">Ruta (opcional — por defecto usa la ruta del cliente)</label>
          <select class="form-control" id="loan_route_id" name="route_id">
            <option value="0">Usar ruta del cliente</option>
            <?php if (!empty($routes)): foreach ($routes as $rt): ?>
              <option value="<?php echo (int) $rt->id; ?>">
                <?php echo html_escape($rt->name . ($rt->cobrador_name ? ' - Cobrador: ' . $rt->cobrador_name : '')); ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <button class="btn btn-success" type="button" id="calcular">Calcular</button>
      </div>

      <div class="form-row">
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="inputUsername">Valor por cuota</label>
          <input class="form-control" id="valor_cuota" type="text" name="fee_amount" readonly>
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="inputUsername">valor Interes</label>
          <input class="form-control" id="valor_interes" type="text" name="" disabled>
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="exampleFormControlTextarea1">Monto total</label>
          <input class="form-control" id="monto_total" type="text" name="" disabled>
        </div>
      </div>

      <button class="btn btn-primary" id="register_loan" type="submit" disabled>Registrar Prestamo</button>
      <a href="<?php echo site_url('admin/loans/'); ?>" class="btn btn-dark">Cancelar</a>

      <?php echo form_close() ?>
      
    </div>
  </div>