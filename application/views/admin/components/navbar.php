<?php
  $seg2 = strtolower((string) $this->uri->segment(2));
  $titles = [
    '' => 'Panel de Inicio',
    'dashboard' => 'Panel de Inicio',
    'routes' => has_role('cobrador') ? 'Mis Rutas' : 'Rutas y Supervisión',
    'loans' => 'Préstamos',
    'customers' => has_role('cobrador') ? 'Mis Clientes' : 'Clientes',
    'payments' => 'Cobranzas',
    'coins' => 'Tipos de Moneda',
    'reports' => 'Reportes',
    'users' => 'Gestionar Usuarios',
    'config' => 'Mi Perfil'
  ];
  $page_title = isset($titles[$seg2]) ? $titles[$seg2] : 'Sistema de Préstamos';
  $first = (string) $this->session->userdata('first_name');
  $last = (string) $this->session->userdata('last_name');
  $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
  if ($initials === '') {
    $initials = 'US';
  }
?>
<nav class="navbar navbar-expand navbar-light d2d-topbar">

  <button type="button" id="d2dMenuToggle" class="d2d-menu-btn" aria-label="Alternar navegación">
    <i class="fas fa-bars"></i>
  </button>

  <h1 class="d2d-topbar-title"><?php echo html_escape($page_title); ?></h1>

  <ul class="navbar-nav ml-auto align-items-center">
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle d2d-user-trigger" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="badge <?php echo role_badge_class(current_role()); ?> d-none d-sm-inline"><?php echo role_label(current_role()); ?></span>
        <span class="d-none d-md-inline text-dark font-weight-600" style="font-size:0.86rem;font-weight:600;">
          <?php echo html_escape(trim($first . ' ' . $last)); ?>
        </span>
        <span class="d2d-avatar" aria-hidden="true"><?php echo html_escape($initials); ?></span>
      </a>

      <div class="dropdown-menu dropdown-menu-right animated--grow-in" aria-labelledby="userDropdown">
        <div class="px-3 py-2 border-bottom mb-1">
          <div style="font-weight:700;font-size:0.88rem;color:#0f172a;"><?php echo html_escape(trim($first . ' ' . $last)); ?></div>
          <span class="badge <?php echo role_badge_class(current_role()); ?> mt-1"><?php echo role_label(current_role()); ?></span>
        </div>

        <a class="dropdown-item" href="<?php echo site_url('admin/config'); ?>">
          <i class="fas fa-user-circle fa-sm fa-fw mr-2 text-muted"></i>
          Mi Perfil
        </a>
        <a class="dropdown-item" href="<?php echo site_url('admin/config/change_password'); ?>">
          <i class="fas fa-key fa-sm fa-fw mr-2 text-muted"></i>
          Cambiar contraseña
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item text-danger" href="<?php echo site_url('user/logout'); ?>">
          <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
          Salir del sistema
        </a>
      </div>
    </li>
  </ul>

</nav>