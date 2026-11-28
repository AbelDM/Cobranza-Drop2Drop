<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo site_url('admin/dashboard'); ?>">
    <div class="sidebar-brand-icon rotate-n-15">
      <i class="fas fa-money-bill"></i>
    </div>
    <div class="sidebar-brand-text mx-3">Sistema de Prestamo</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item active">
    <a class="nav-link" href="<?php echo site_url('admin/dashboard'); ?>">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Panel de Inicio</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('admin/routes'); ?>">
      <i class="fas fa-fw fa-motorcycle"></i>
      <span><?php echo has_role('cobrador') ? 'Mis Rutas' : 'Rutas / Supervisión'; ?></span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('admin/loans'); ?>">
      <i class="fas fa-fw fa-hand-holding-usd"></i>
      <span>Préstamos</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('admin/customers'); ?>">
      <i class="fas fa-fw fa-user"></i>
      <span><?php echo has_role('cobrador') ? 'Mis Clientes' : 'Clientes'; ?></span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('admin/payments'); ?>">
      <i class="fas fa-fw fa-donate"></i>
      <span>Cobranzas</span></a>
  </li>

  <?php if (has_role('super_admin')): ?>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo site_url('admin/coins'); ?>">
        <i class="fas fa-fw fa-coins"></i>
        <span>Tipo de Moneda</span></a>
    </li>
  <?php endif; ?>

  <?php if (has_role(['super_admin', 'jefe'])): ?>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReportes" aria-expanded="false" aria-controls="collapseReportes">
        <i class="fas fa-fw fa-clipboard-list"></i>
        <span>Reportes</span>
      </a>
      <div id="collapseReportes" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <a class="collapse-item" href="<?php echo site_url('admin/reports'); ?>">Resumen General</a>
          <a class="collapse-item" href="<?php echo site_url('admin/reports/dates'); ?>">Entre Fechas</a>
          <a class="collapse-item" href="<?php echo site_url('admin/reports/customers'); ?>">Historial x cliente</a>
        </div>
      </div>
    </li>
  <?php endif; ?>

  <?php if (has_role('super_admin')): ?>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
        <i class="fas fa-fw fa-users-cog"></i>
        <span>Gestionar Usuarios</span>
      </a>
      <div id="collapseUsers" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <a class="collapse-item" href="<?php echo site_url('admin/users'); ?>">Listar Usuarios</a>
          <a class="collapse-item" href="<?php echo site_url('admin/users/edit'); ?>">Agregar Usuario</a>
        </div>
      </div>
    </li>
  <?php endif; ?>

  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseConfiguracion" aria-expanded="false" aria-controls="collapseConfiguracion">
      <i class="fas fa-fw fa-user-secret"></i>
      <span>Mi Perfil</span>
    </a>
    <div id="collapseConfiguracion" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <a class="collapse-item" href="<?php echo site_url('admin/config'); ?>">Editar datos</a>
        <a class="collapse-item" href="<?php echo site_url('admin/config/change_password'); ?>">Cambiar Contraseña</a>
      </div>
    </div>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('user/logout'); ?>">
      <i class="fas fa-fw fa-sign-out-alt"></i>
      <span>Salir del sistema</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider d-none d-md-block">

  <!-- Sidebar Toggler (Sidebar) -->
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>

</ul>