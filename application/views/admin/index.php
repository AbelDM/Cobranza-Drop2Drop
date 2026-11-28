<div class="py-3 d-flex align-items-center justify-content-between">
  <h6 class="m-0 font-weight-bold text-primary">
    Bienvenido/a al sistema
    <b><?php echo html_escape($this->session->userdata('first_name') . ' ' . $this->session->userdata('last_name')); ?></b>!
    <span class="badge <?php echo role_badge_class(current_role()); ?> ml-2"><?php echo role_label(current_role()); ?></span>
  </h6>
</div>

<?php if ($this->session->flashdata('msg_error')): ?>
  <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
    <?= html_escape($this->session->flashdata('msg_error')) ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
<?php endif; ?>

<div class="row">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
              Número Clientes</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo (int) $qCts->cantidad; ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-user fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
              Préstamos Activos</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo (int) $qLoans->cantidad; ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Préstamos Cancelados</div>
            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo (int) $qPaids->cantidad; ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-warning shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cobrado Hoy</div>
            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format((float) $collectedToday->total, 2); ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-donate fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="card col-xl-6 shadow mb-4">
    <div class="card-body">
      <p class="text-center h5 mb-4">Total de prestamos por tipo de moneda</p>

      <canvas id="grafica"></canvas>
    </div>
  </div>

  <div class="card col-xl-6 shadow mb-4">
    <div class="card-body">
      <p class="text-center h5 mb-4">Total Cobrado</p>

      <canvas id="grafica2"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
  var cData = <?php echo $countLC ?: '{}'; ?>;

  const $grafica = document.querySelector("#grafica");
  const $grafica2 = document.querySelector("#grafica2");
  const etiquetas = cData.label || [];
  const datosIngresos = {
    data: cData.data || [],
    backgroundColor: [
      'rgba(163,221,203,0.2)',
      'rgba(232,233,161,0.2)',
      'rgba(230,181,102,0.2)',
      'rgba(229,112,126,0.2)',
    ],
    borderColor: [
      'rgba(163,221,203,1)',
      'rgba(232,233,161,1)',
      'rgba(230,181,102,1)',
      'rgba(229,112,126,1)',
    ],
    borderWidth: 2,
  };

  new Chart($grafica, {
    type: 'pie',
    data: {
      labels: etiquetas,
      datasets: [
        datosIngresos,
      ]
    },
  });

  new Chart($grafica2, {
    type: 'pie',
    data: {
      labels: etiquetas,
      datasets: [
        datosIngresos,
      ]
    },
  });
</script>