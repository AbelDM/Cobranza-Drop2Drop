<div class="card shadow mb-4">
  <div class="card-header d-flex align-items-center justify-content-between py-3">
    <h6 class="m-0 font-weight-bold text-primary">
      <?php echo has_role('cobrador') ? 'Mis Rutas Asignadas' : 'Rutas y Supervisión de Cobradores'; ?>
    </h6>
    <?php if (has_role(['super_admin', 'jefe'])): ?>
      <a class="d-sm-inline-block btn btn-sm btn-success shadow-sm" href="<?php echo site_url('admin/routes/edit'); ?>">
        <i class="fas fa-plus-circle fa-sm"></i> Nueva ruta
      </a>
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
            <th>N°</th>
            <th>Ruta / Zona</th>
            <th>Jefe Supervisor</th>
            <th>Cobrador</th>
            <th>Clientes</th>
            <th>Prést. Activos</th>
            <th>Cuotas Pend.</th>
            <th>Cobrado Hoy</th>
            <th>Total Cobrado</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($routes)): foreach ($routes as $rt): ?>
            <tr>
              <td><?php echo (int) $rt->id; ?></td>
              <td>
                <strong><?php echo html_escape($rt->name); ?></strong>
                <?php if (!empty($rt->zone)): ?>
                  <br><small class="text-muted"><?php echo html_escape($rt->zone); ?></small>
                <?php endif; ?>
              </td>
              <td><?php echo $rt->jefe_name ? html_escape($rt->jefe_name) : '<span class="text-muted">Sin asignar</span>'; ?></td>
              <td><?php echo $rt->cobrador_name ? html_escape($rt->cobrador_name) : '<span class="text-muted">Sin asignar</span>'; ?></td>
              <td class="text-center"><?php echo (int) $rt->total_customers; ?></td>
              <td class="text-center"><?php echo (int) $rt->active_loans; ?></td>
              <td class="text-center"><?php echo (int) $rt->pending_quotas; ?></td>
              <td class="text-right font-weight-bold text-success"><?php echo number_format((float) $rt->collected_today, 2); ?></td>
              <td class="text-right"><?php echo number_format((float) $rt->collected_total, 2); ?></td>
              <td>
                <span class="badge <?php echo ((int) $rt->status === 1) ? 'badge-success' : 'badge-secondary'; ?> px-2 py-1">
                  <?php echo ((int) $rt->status === 1) ? 'Activa' : 'Inactiva'; ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('admin/routes/view/' . (int) $rt->id); ?>" class="btn btn-sm btn-primary shadow-sm mb-1">
                  <i class="fas fa-eye fa-sm"></i> Supervisar
                </a>
                <?php if (has_role(['super_admin', 'jefe'])): ?>
                  <a href="<?php echo site_url('admin/routes/edit/' . (int) $rt->id); ?>" class="btn btn-sm btn-info shadow-sm mb-1">
                    <i class="fas fa-edit fa-sm"></i> Editar
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr>
              <td colspan="11" class="text-center">No existen rutas asignadas.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
