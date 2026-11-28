<div class="card shadow mb-4">
  <div class="card-header d-flex align-items-center justify-content-between py-3">
    <h6 class="m-0 font-weight-bold text-primary">Listar Pagos</h6>
    <a class="d-sm-inline-block btn btn-sm btn-success shadow-sm" href="<?php echo site_url('admin/payments/edit'); ?>"><i class="fas fa-plus-circle fa-sm"></i> Realizar Pago</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>N°</th>
            <th>DNI</th>
            <th>Cliente</th>
            <th>Ruta</th>
            <th>N° Prest.</th>
            <th>N° cuota</th>
            <th>M. cancelado</th>
            <th>Cobrado por</th>
            <th>Fecha pago</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($payments)): foreach($payments as $py): ?>
            <tr>
              <td><?php echo (int) $py->id ?></td>
              <td><?php echo html_escape($py->dni) ?></td>
              <td><?php echo html_escape($py->name_cst) ?></td>
              <td><?php echo $py->route_name ? html_escape($py->route_name) : '<span class="text-muted">-</span>'; ?></td>
              <td><?php echo (int) $py->loan_id ?></td>
              <td><?php echo (int) $py->num_quota ?></td>
              <td><?php echo html_escape($py->fee_amount) ?></td>
              <td><?php echo $py->collector_name ? html_escape($py->collector_name) : '<span class="text-muted">-</span>'; ?></td>
              <td><?php echo html_escape($py->pay_date) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="text-center">No existen pagos, registrar un nuevo pago.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>