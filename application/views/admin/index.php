<div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap:0.5rem;">
  <div>
    <h2 class="h5 font-weight-bold mb-0" style="color:#0f172a;">
      Hola, <?php echo html_escape($this->session->userdata('first_name')); ?>
    </h2>
    <small style="color:#64748b;">
      Resumen operativo de <?php echo has_role('super_admin') ? 'todo el sistema' : (has_role('jefe') ? 'tus rutas supervisadas' : 'tus rutas asignadas'); ?>
      — <?php echo date('d/m/Y'); ?>
    </small>
  </div>
  <span class="badge <?php echo role_badge_class(current_role()); ?> px-3 py-2">
    <i class="fas fa-user-shield mr-1"></i> <?php echo role_label(current_role()); ?>
  </span>
</div>

<?php if ($this->session->flashdata('msg_error')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-triangle mr-1"></i>
    <?= html_escape($this->session->flashdata('msg_error')) ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
<?php endif; ?>

<!-- Accesos rápidos por rol -->
<div class="d2d-quick-actions">
  <a href="<?php echo site_url('admin/payments/edit'); ?>" class="d2d-quick-action primary-cta">
    <span class="d2d-quick-action-icon"><i class="fas fa-hand-holding-usd"></i></span>
    <span>
      Registrar Cobro
      <small>Cobrar cuotas por DNI</small>
    </span>
  </a>

  <a href="<?php echo site_url('admin/routes'); ?>" class="d2d-quick-action">
    <span class="d2d-quick-action-icon"><i class="fas fa-motorcycle"></i></span>
    <span>
      <?php echo has_role('cobrador') ? 'Mis Rutas' : 'Supervisar Rutas'; ?>
      <small>Ver cartera y avances</small>
    </span>
  </a>

  <?php if (has_role(['super_admin', 'jefe'])): ?>
    <a href="<?php echo site_url('admin/loans/edit'); ?>" class="d2d-quick-action">
      <span class="d2d-quick-action-icon"><i class="fas fa-plus-circle"></i></span>
      <span>
        Nuevo Préstamo
        <small>Crear cronograma</small>
      </span>
    </a>

    <a href="<?php echo site_url('admin/customers/edit'); ?>" class="d2d-quick-action">
      <span class="d2d-quick-action-icon"><i class="fas fa-user-plus"></i></span>
      <span>
        Nuevo Cliente
        <small>Registrar y asignar ruta</small>
      </span>
    </a>
  <?php else: ?>
    <a href="<?php echo site_url('admin/customers'); ?>" class="d2d-quick-action">
      <span class="d2d-quick-action-icon"><i class="fas fa-users"></i></span>
      <span>
        Mis Clientes
        <small>Ver directorio asignado</small>
      </span>
    </a>

    <a href="<?php echo site_url('admin/payments'); ?>" class="d2d-quick-action">
      <span class="d2d-quick-action-icon"><i class="fas fa-receipt"></i></span>
      <span>
        Historial de Pagos
        <small>Últimos cobros realizados</small>
      </span>
    </a>
  <?php endif; ?>

  <?php if (has_role('super_admin')): ?>
    <a href="<?php echo site_url('admin/users'); ?>" class="d2d-quick-action">
      <span class="d2d-quick-action-icon"><i class="fas fa-users-cog"></i></span>
      <span>
        Usuarios
        <small>Administrar roles</small>
      </span>
    </a>
  <?php endif; ?>
</div>

<!-- KPIs principales -->
<div class="row">
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Cobrado Hoy</div>
        <div class="kpi-value" style="color:#059669;"><?php echo number_format((float) $collectedToday->total, 2); ?></div>
        <div class="kpi-sub">Recaudación del día</div>
      </div>
      <span class="kpi-icon kpi-icon-emerald"><i class="fas fa-donate"></i></span>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Préstamos Activos</div>
        <div class="kpi-value"><?php echo (int) $qLoans->cantidad; ?></div>
        <div class="kpi-sub">Créditos vigentes</div>
      </div>
      <span class="kpi-icon kpi-icon-amber"><i class="fas fa-money-bill-wave"></i></span>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Clientes</div>
        <div class="kpi-value"><?php echo (int) $qCts->cantidad; ?></div>
        <div class="kpi-sub">Cartera registrada</div>
      </div>
      <span class="kpi-icon kpi-icon-blue"><i class="fas fa-users"></i></span>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Cancelados</div>
        <div class="kpi-value"><?php echo (int) $qPaids->cantidad; ?></div>
        <div class="kpi-sub">Préstamos liquidados</div>
      </div>
      <span class="kpi-icon kpi-icon-slate"><i class="fas fa-check-circle"></i></span>
    </div>
  </div>
</div>

<!-- Gráficas -->
<div class="row mt-1">
  <div class="col-lg-7 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="m-0">Cobranza de los últimos 7 días</h6>
        <span class="badge badge-success">Diario</span>
      </div>
      <div class="card-body">
        <div style="position:relative;height:270px;">
          <canvas id="grafica2"></canvas>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="m-0">Préstamos por tipo de moneda</h6>
        <span class="badge badge-info">Distribución</span>
      </div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <div style="position:relative;height:270px;width:100%;">
          <canvas id="grafica"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
  var cData = <?php echo $countLC ?: '{"label":[],"data":[]}'; ?>;
  var dData = <?php echo $last7Days ?: '{"label":[],"data":[]}'; ?>;

  var ctx1 = document.querySelector("#grafica");
  if (ctx1) {
    new Chart(ctx1, {
      type: 'doughnut',
      data: {
        labels: cData.label || [],
        datasets: [{
          data: cData.data || [],
          backgroundColor: ['#059669', '#2563eb', '#f59e0b', '#64748b', '#0ea5e9'],
          borderColor: '#ffffff',
          borderWidth: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutoutPercentage: 64,
        legend: {
          position: 'bottom',
          labels: { boxWidth: 12, padding: 16, fontFamily: 'Inter' }
        }
      }
    });
  }

  var ctx2 = document.querySelector("#grafica2");
  if (ctx2) {
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: dData.label || [],
        datasets: [{
          label: 'Cobrado',
          data: dData.data || [],
          backgroundColor: 'rgba(5, 150, 105, 0.85)',
          hoverBackgroundColor: '#047857',
          borderRadius: 6,
          barPercentage: 0.58
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: { display: false },
        scales: {
          yAxes: [{
            ticks: { beginAtZero: true, fontFamily: 'Inter', fontColor: '#64748b' },
            gridLines: { color: '#f1f5f9', zeroLineColor: '#e2e8f0' }
          }],
          xAxes: [{
            ticks: { fontFamily: 'Inter', fontColor: '#64748b' },
            gridLines: { display: false }
          }]
        }
      }
    });
  }
</script>