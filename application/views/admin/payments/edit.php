<div class="card mb-4">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h6 class="m-0">Registrar Cobranza — Pagar Cuotas</h6>
    <a href="<?php echo site_url('admin/payments'); ?>" class="btn btn-sm btn-secondary">
      <i class="fas fa-list fa-sm mr-1"></i> Ver historial
    </a>
  </div>
  <div class="card-body">
    <?php if ($this->session->flashdata('msg_error')): ?>
      <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        <?= html_escape($this->session->flashdata('msg_error')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif ?>

    <?php echo form_open('admin/payments/ticket'); ?>

      <div class="form-row">
        <div class="form-group col-12 col-lg-6">
          <label class="small mb-1" for="dni_c">Buscar cliente por DNI</label>
          <div class="input-group">
            <input type="text" id="dni_c" inputmode="numeric" class="form-control" placeholder="Ingresa el DNI del cliente..." value="<?php echo html_escape((string) $this->input->get('dni')); ?>">
            <input type="hidden" name="loan_id" id="loan_id">
            <input type="hidden" name="customer_id" id="customer_id">
            <div class="input-group-append">
              <button type="button" id="btn_buscar_c" class="btn btn-primary">
                <i class="fa fa-search mr-1"></i> Buscar
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-6 col-md-4">
          <label class="small mb-1" for="dni_cst">DNI</label>
          <input class="form-control" id="dni_cst" type="text" disabled>
        </div>
        <div class="form-group col-6 col-md-8">
          <label class="small mb-1" for="name_cst">Nombre completo</label>
          <input class="form-control" id="name_cst" name="name_cst" type="text" readonly>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-6 col-md-4">
          <label class="small mb-1" for="credit_amount">Monto prestado</label>
          <input class="form-control" id="credit_amount" type="text" disabled>
        </div>
        <div class="form-group col-6 col-md-4">
          <label class="small mb-1" for="payment_m">Forma de pago</label>
          <input class="form-control" id="payment_m" type="text" disabled>
        </div>
        <div class="form-group col-12 col-md-4">
          <label class="small mb-1" for="coin">Tipo moneda</label>
          <input class="form-control" id="coin" name="coin" type="text" readonly>
        </div>
      </div>

      <div class="form-row mt-2">
        <div class="form-group col-12 col-lg-8">
          <div class="table-responsive">
            <table class="table table-bordered" id="quotas" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th><input type="checkbox" id="select_all_quotas" title="Seleccionar todas las cuotas pendientes"></th>
                  <th>N° cuota</th>
                  <th>Fecha de pago</th>
                  <th>Monto cuota</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>

              </tbody>
            </table>
          </div>
        </div>
        <div class="form-group col-12 col-lg-4">
          <div class="d2d-pay-summary text-center">
            <label class="small mb-2 d-block text-uppercase" for="total_amount">Total a Cobrar</label>
            <input class="form-control mb-3 text-center d2d-pay-total-input" id="total_amount" type="text" placeholder="0.00" disabled>

            <button class="btn btn-primary btn-block py-2 mb-2" style="min-height:48px;font-size:0.95rem;" id="register_loan" type="submit" disabled>
              <i class="fas fa-check-circle mr-1"></i> Registrar Pago
            </button>
            <a href="<?php echo site_url('admin/payments/'); ?>" class="btn btn-dark btn-block">Cancelar</a>
          </div>
        </div>
      </div>

    <?php echo form_close() ?>

  </div>
</div>