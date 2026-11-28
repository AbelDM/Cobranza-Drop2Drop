<div class="card shadow mb-4">
  <div class="card-header d-flex align-items-center justify-content-between py-3">
    <h6 class="m-0 font-weight-bold text-primary">Listado de Préstamos</h6>
    <?php if (has_role(['super_admin', 'jefe'])): ?>
      <a class="d-sm-inline-block btn btn-sm btn-success shadow-sm" href="<?php echo site_url('admin/loans/edit'); ?>"><i class="fas fa-plus-circle fa-sm"></i> Nuevo prestamo</a>
    <?php endif; ?>
  </div>
  <div class="card-body">
    <?php if ($this->session->flashdata('msg')): ?>
      <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        <?= html_escape($this->session->flashdata('msg')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif ?>
    <?php if ($this->session->flashdata('msg_error')): ?>
      <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        <?= html_escape($this->session->flashdata('msg_error')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif ?>
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>N° Prestamo</th>
            <th>Cliente</th>
            <th>Ruta</th>
            <th>Monto de prestamo</th>
            <th>Monto interes</th>
            <th>Monto total</th>
            <th>T. moneda</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($loans)): foreach($loans as $loan): ?>
            <?php
              $credit_amount = (float) $loan->credit_amount;
              $monto_interes = $credit_amount * ((float) $loan->interest_amount / 100);
              $monto_total = $credit_amount + $monto_interes;
            ?>
            <tr>
              <td><?php echo (int) $loan->id ?></td>
              <td><?php echo html_escape($loan->customer) ?></td>
              <td><?php echo $loan->route_name ? html_escape($loan->route_name) : '<span class="text-muted">Sin ruta</span>'; ?></td>
              <td><?php echo number_format($credit_amount, 2) ?></td>
              <td><?php echo number_format($monto_interes, 2) ?></td>
              <td><?php echo number_format($monto_total, 2) ?></td>
              <td style="text-transform:uppercase;"><?php echo html_escape($loan->short_name) ?></td>
              <td>
                <button type="button" class="btn btn-sm <?php echo $loan->status ? 'btn-outline-danger': 'btn-outline-success' ?> status-check"><?php echo $loan->status ? 'Pendiente': 'Pagado' ?></button>
              </td>
              <td>
                <a href="<?php echo site_url('admin/loans/view/'.$loan->id); ?>" class="btn btn-sm btn-secondary shadow-sm" data-toggle="ajax-modal"><i class="fas fa-eye fa-sm"></i> Ver pagos</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="text-center">No existen Préstamos registrados.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="myModal" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"></div>