<div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap:0.75rem;">
  <div>
    <h5 class="m-0 font-weight-bold" style="color:#0f172a;">
      <i class="fas fa-route mr-1 text-success"></i>
      <?php echo html_escape($route->name); ?>
    </h5>
    <small style="color:#64748b;">
      Zona: <?php echo html_escape($route->zone ?: 'Sin zona'); ?> &middot;
      Jefe: <b><?php echo html_escape($route->jefe_name ?: 'Sin asignar'); ?></b> &middot;
      Cobrador: <b><?php echo html_escape($route->cobrador_name ?: 'Sin asignar'); ?></b>
    </small>
  </div>
  <div class="d-flex flex-wrap" style="gap:0.5rem;">
    <a href="<?php echo site_url('admin/payments/edit'); ?>" class="btn btn-sm btn-primary">
      <i class="fas fa-donate fa-sm mr-1"></i> Registrar Cobro
    </a>
    <a href="<?php echo site_url('admin/routes'); ?>" class="btn btn-sm btn-dark">
      <i class="fas fa-arrow-left fa-sm mr-1"></i> Rutas
    </a>
  </div>
</div>

<div class="row">
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Clientes en Ruta</div>
        <div class="kpi-value"><?php echo (int) $summary->total_customers; ?></div>
      </div>
      <span class="kpi-icon kpi-icon-blue"><i class="fas fa-users"></i></span>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Préstamos / Cuotas Pend.</div>
        <div class="kpi-value"><?php echo (int) $summary->active_loans; ?> / <?php echo (int) $summary->pending_quotas; ?></div>
      </div>
      <span class="kpi-icon kpi-icon-amber"><i class="fas fa-clock"></i></span>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Cobrado Hoy</div>
        <div class="kpi-value" style="color:#059669;"><?php echo number_format((float) $summary->collected_today, 2); ?></div>
      </div>
      <span class="kpi-icon kpi-icon-emerald"><i class="fas fa-donate"></i></span>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Total Acumulado</div>
        <div class="kpi-value"><?php echo number_format((float) $summary->collected_total, 2); ?></div>
      </div>
      <span class="kpi-icon kpi-icon-slate"><i class="fas fa-coins"></i></span>
    </div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header">
    <h6 class="m-0">Cartera Activa en esta Ruta</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-sm" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>N° Prést.</th>
            <th>DNI</th>
            <th>Cliente</th>
            <th>Celular</th>
            <th>Monto</th>
            <th>Cuota</th>
            <th>Progreso</th>
            <th>Próx. Vencimiento</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($active_loans)): foreach ($active_loans as $al): ?>
            <tr>
              <td>#<?php echo (int) $al->id; ?></td>
              <td><?php echo html_escape($al->dni); ?></td>
              <td><?php echo html_escape($al->customer_name); ?></td>
              <td><?php echo html_escape($al->mobile); ?></td>
              <td><?php echo number_format((float) $al->credit_amount, 2) . ' ' . strtoupper(html_escape($al->short_name)); ?></td>
              <td><?php echo number_format((float) $al->fee_amount, 2); ?></td>
              <td>
                <span class="badge badge-success"><?php echo (int) $al->paid_quotas; ?> pagadas</span>
                <span class="badge badge-danger"><?php echo (int) $al->pending_quotas; ?> pend.</span>
              </td>
              <td><?php echo html_escape($al->next_due_date ?: '-'); ?></td>
              <td class="text-nowrap">
                <a href="<?php echo site_url('admin/payments/edit?dni=' . urlencode($al->dni)); ?>" class="btn btn-sm btn-primary mr-1">
                  <i class="fas fa-hand-holding-usd fa-sm"></i> Cobrar
                </a>
                <a href="<?php echo site_url('admin/loans/view/' . (int) $al->id); ?>" class="btn btn-sm btn-secondary" data-toggle="ajax-modal">
                  <i class="fas fa-eye fa-sm"></i> Cuotas
                </a>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr>
              <td colspan="9" class="text-center">No hay préstamos activos en esta ruta.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-success">Últimas Cobranzas Registradas en esta Ruta</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-sm" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>Fecha / Hora</th>
            <th>Préstamo</th>
            <th>DNI</th>
            <th>Cliente</th>
            <th>Cuota</th>
            <th>Monto</th>
            <th>Cobrado por</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($recent_payments)): foreach ($recent_payments as $rp): ?>
            <tr>
              <td><?php echo html_escape($rp->pay_date); ?></td>
              <td>#<?php echo (int) $rp->loan_id; ?></td>
              <td><?php echo html_escape($rp->dni); ?></td>
              <td><?php echo html_escape($rp->customer_name); ?></td>
              <td>Cuota <?php echo (int) $rp->num_quota; ?></td>
              <td class="text-right font-weight-bold"><?php echo number_format((float) $rp->fee_amount, 2); ?></td>
              <td><?php echo html_escape($rp->collector_name ?: 'Registro anterior'); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr>
              <td colspan="7" class="text-center">Aún no hay cobranzas registradas en esta ruta.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="myModal" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"></div>
