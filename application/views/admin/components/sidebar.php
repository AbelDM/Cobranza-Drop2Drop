<?php
  $seg2 = strtolower((string) $this->uri->segment(2));
  $seg3 = strtolower((string) $this->uri->segment(3));
?>
<ul class="navbar-nav sidebar sidebar-dark accordion d2d-sidebar" id="accordionSidebar">

  <!-- Sidebar Brand -->
  <li class="d2d-sidebar-header">
    <a class="d2d-brand" href="<?php echo site_url('admin/dashboard'); ?>">
      <span class="d2d-brand-mark"><i class="fas fa-wallet"></i></span>
      <span class="sidebar-brand-text">
        <span class="d2d-brand-title">Drop2Drop</span>
        <span class="d2d-brand-sub">Préstamos &amp; Cobros</span>
      </span>
    </a>
    <button type="button" class="d2d-drawer-close" id="d2dDrawerClose" aria-label="Cerrar menú">
      <i class="fas fa-times"></i>
    </button>
  </li>

  <li class="d2d-nav-section">Principal</li>

  <li class="nav-item <?php echo ($seg2 === '' || $seg2 === 'dashboard') ? 'active' : ''; ?>">
    <a class="nav-link" href="<?php echo site_url('admin/dashboard'); ?>">
      <i class="fas fa-fw fa-th-large"></i>
      <span>Panel de Inicio</span>
    </a>
  </li>

  <li class="d2d-nav-section">Operaciones</li>

  <li class="nav-item <?php echo ($seg2 === 'routes') ? 'active' : ''; ?>">
    <a class="nav-link" href="<?php echo site_url('admin/routes'); ?>">
      <i class="fas fa-fw fa-motorcycle"></i>
      <span><?php echo has_role('cobrador') ? 'Mis Rutas' : 'Rutas / Supervisión'; ?></span>
    </a>
  </li>

  <li class="nav-item <?php echo ($seg2 === 'payments') ? 'active' : ''; ?>">
    <a class="nav-link" href="<?php echo site_url('admin/payments'); ?>">
      <i class="fas fa-fw fa-donate"></i>
      <span>Cobranzas</span>
    </a>
  </li>

  <li class="nav-item <?php echo ($seg2 === 'loans') ? 'active' : ''; ?>">
    <a class="nav-link" href="<?php echo site_url('admin/loans'); ?>">
      <i class="fas fa-fw fa-hand-holding-usd"></i>
      <span>Préstamos</span>
    </a>
  </li>

  <li class="nav-item <?php echo ($seg2 === 'customers') ? 'active' : ''; ?>">
    <a class="nav-link" href="<?php echo site_url('admin/customers'); ?>">
      <i class="fas fa-fw fa-users"></i>
      <span><?php echo has_role('cobrador') ? 'Mis Clientes' : 'Clientes'; ?></span>
    </a>
  </li>

  <?php if (has_role(['super_admin', 'jefe'])): ?>
    <li class="d2d-nav-section">Gestión y Reportes</li>

    <li class="nav-item <?php echo ($seg2 === 'reports') ? 'active' : ''; ?>">
      <a class="nav-link <?php echo ($seg2 === 'reports') ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseReportes" aria-expanded="<?php echo ($seg2 === 'reports') ? 'true' : 'false'; ?>" aria-controls="collapseReportes">
        <i class="fas fa-fw fa-chart-bar"></i>
        <span>Reportes</span>
      </a>
      <div id="collapseReportes" class="collapse <?php echo ($seg2 === 'reports') ? 'show' : ''; ?>" data-parent="#accordionSidebar">
        <div class="py-1 collapse-inner">
          <a class="collapse-item <?php echo ($seg2 === 'reports' && ($seg3 === '' || $seg3 === 'index')) ? 'active' : ''; ?>" href="<?php echo site_url('admin/reports'); ?>">Resumen General</a>
          <a class="collapse-item <?php echo ($seg2 === 'reports' && $seg3 === 'dates') ? 'active' : ''; ?>" href="<?php echo site_url('admin/reports/dates'); ?>">Entre Fechas</a>
          <a class="collapse-item <?php echo ($seg2 === 'reports' && $seg3 === 'customers') ? 'active' : ''; ?>" href="<?php echo site_url('admin/reports/customers'); ?>">Historial x cliente</a>
        </div>
      </div>
    </li>
  <?php endif; ?>

  <?php if (has_role('super_admin')): ?>
    <li class="nav-item <?php echo ($seg2 === 'coins') ? 'active' : ''; ?>">
      <a class="nav-link" href="<?php echo site_url('admin/coins'); ?>">
        <i class="fas fa-fw fa-coins"></i>
        <span>Tipo de Moneda</span>
      </a>
    </li>

    <li class="nav-item <?php echo ($seg2 === 'users') ? 'active' : ''; ?>">
      <a class="nav-link <?php echo ($seg2 === 'users') ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseUsers" aria-expanded="<?php echo ($seg2 === 'users') ? 'true' : 'false'; ?>" aria-controls="collapseUsers">
        <i class="fas fa-fw fa-users-cog"></i>
        <span>Gestionar Usuarios</span>
      </a>
      <div id="collapseUsers" class="collapse <?php echo ($seg2 === 'users') ? 'show' : ''; ?>" data-parent="#accordionSidebar">
        <div class="py-1 collapse-inner">
          <a class="collapse-item <?php echo ($seg2 === 'users' && ($seg3 === '' || $seg3 === 'index')) ? 'active' : ''; ?>" href="<?php echo site_url('admin/users'); ?>">Listar Usuarios</a>
          <a class="collapse-item <?php echo ($seg2 === 'users' && $seg3 === 'edit') ? 'active' : ''; ?>" href="<?php echo site_url('admin/users/edit'); ?>">Agregar Usuario</a>
        </div>
      </div>
    </li>
  <?php endif; ?>

  <li class="d2d-nav-section">Cuenta</li>

  <li class="nav-item <?php echo ($seg2 === 'config') ? 'active' : ''; ?>">
    <a class="nav-link <?php echo ($seg2 === 'config') ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseConfiguracion" aria-expanded="<?php echo ($seg2 === 'config') ? 'true' : 'false'; ?>" aria-controls="collapseConfiguracion">
      <i class="fas fa-fw fa-user-circle"></i>
      <span>Mi Perfil</span>
    </a>
    <div id="collapseConfiguracion" class="collapse <?php echo ($seg2 === 'config') ? 'show' : ''; ?>" data-parent="#accordionSidebar">
      <div class="py-1 collapse-inner">
        <a class="collapse-item <?php echo ($seg2 === 'config' && ($seg3 === '' || $seg3 === 'index')) ? 'active' : ''; ?>" href="<?php echo site_url('admin/config'); ?>">Editar datos</a>
        <a class="collapse-item <?php echo ($seg2 === 'config' && $seg3 === 'change_password') ? 'active' : ''; ?>" href="<?php echo site_url('admin/config/change_password'); ?>">Cambiar Contraseña</a>
      </div>
    </div>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('user/logout'); ?>">
      <i class="fas fa-fw fa-sign-out-alt"></i>
      <span>Salir del sistema</span>
    </a>
  </li>

</ul>