<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Sistema de Préstamos y Cobranzas Drop2Drop - Acceso seguro por rol">

  <title>Iniciar Sesión — Sistema de Préstamos</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

  <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
  <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>

<body class="d2d-login-body">

  <main class="d2d-login-shell">
    <section class="d2d-login-aside" aria-label="Información del sistema">
      <div>
        <div class="d2d-brand mb-5">
          <span class="d2d-brand-mark"><i class="fas fa-wallet"></i></span>
          <span>
            <span class="d2d-brand-title">Drop2Drop</span>
            <span class="d2d-brand-sub">Préstamos &amp; Cobranzas</span>
          </span>
        </div>

        <h1>Control total de préstamos, rutas y cobranzas diarias.</h1>
        <p>Gestiona tu cartera en tiempo real con perfiles dedicados para Super Admin, Jefes de ruta y Cobradores en campo.</p>

        <ul class="d2d-login-features">
          <li>
            <i class="fas fa-route"></i>
            <span>Supervisión de rutas y recaudación diaria en vivo</span>
          </li>
          <li>
            <i class="fas fa-mobile-alt"></i>
            <span>Optimizado para registro rápido de cobros desde celular</span>
          </li>
          <li>
            <i class="fas fa-shield-alt"></i>
            <span>Acceso controlado por rol y auditoría de cada cuota</span>
          </li>
        </ul>
      </div>

      <small class="text-muted" style="color: #64748b !important;">
        &copy; <?php echo date('Y'); ?> Sistema de Préstamos Drop2Drop
      </small>
    </section>

    <section class="d2d-login-main">
      <div class="d2d-login-card">
        <div class="d2d-login-mobile-brand">
          <span class="d2d-brand-mark"><i class="fas fa-wallet"></i></span>
          <div class="text-left">
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.1rem;color:#0f172a;line-height:1.1;">Drop2Drop</div>
            <div style="font-size:0.74rem;color:#64748b;">Préstamos &amp; Cobranzas</div>
          </div>
        </div>

        <div class="mb-4">
          <h2 class="h4 font-weight-bold mb-1" style="color:#0f172a;">Iniciar Sesión</h2>
          <p class="mb-0" style="font-size:0.88rem;color:#64748b;">Ingresa tus credenciales para acceder a tu panel.</p>
        </div>

        <?php if ($this->session->flashdata('msg')): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            <?= html_escape($this->session->flashdata('msg')) ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        <?php endif ?>

        <?php if (validation_errors()): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo validation_errors(); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        <?php endif; ?>

        <form action="<?php echo site_url('user/login'); ?>" method="post" novalidate>
          <div class="form-group">
            <label class="small" for="login_email">Correo electrónico</label>
            <input type="email" id="login_email" class="form-control" name="email" placeholder="nombre@empresa.com" autocomplete="username" autofocus required>
          </div>

          <div class="form-group mb-4">
            <label class="small" for="login_password">Contraseña</label>
            <div class="d2d-password-wrap">
              <input type="password" id="login_password" class="form-control" name="password" placeholder="Ingresa tu contraseña" autocomplete="current-password" required>
              <button type="button" class="d2d-password-toggle" id="toggleLoginPassword" aria-label="Mostrar u ocultar contraseña">
                <i class="far fa-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-block py-2" style="min-height:46px;font-size:0.95rem;">
            Ingresar al sistema <i class="fas fa-arrow-right ml-1"></i>
          </button>
        </form>
      </div>
    </section>
  </main>

  <script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
  <script>
    (function() {
      var btn = document.getElementById('toggleLoginPassword');
      var input = document.getElementById('login_password');
      if (btn && input) {
        btn.addEventListener('click', function() {
          var isPass = input.type === 'password';
          input.type = isPass ? 'text' : 'password';
          btn.innerHTML = isPass ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
        });
      }
    })();
  </script>
</body>

</html>