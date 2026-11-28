<div class="card shadow mb-4">
  <div class="card-header d-flex align-items-center justify-content-between py-3">
    <h6 class="m-0 font-weight-bold text-primary">Gestionar Usuarios</h6>
    <a class="d-sm-inline-block btn btn-sm btn-success shadow-sm" href="<?php echo site_url('admin/users/edit'); ?>">
      <i class="fas fa-user-plus fa-sm"></i> Nuevo usuario
    </a>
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
            <th>Nombre completo</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($users)): foreach ($users as $u): ?>
            <tr>
              <td><?php echo (int) $u->id; ?></td>
              <td><?php echo html_escape($u->first_name . ' ' . $u->last_name); ?></td>
              <td><?php echo html_escape($u->email); ?></td>
              <td>
                <span class="badge <?php echo role_badge_class($u->rol); ?> px-2 py-1">
                  <?php echo role_label($u->rol); ?>
                </span>
              </td>
              <td>
                <?php if ((int) $u->status === 1): ?>
                  <span class="badge badge-success px-2 py-1">Activo</span>
                <?php else: ?>
                  <span class="badge badge-secondary px-2 py-1">Inactivo</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="<?php echo site_url('admin/users/edit/' . (int) $u->id); ?>" class="btn btn-sm btn-info shadow-sm">
                  <i class="fas fa-edit fa-sm"></i> Editar
                </a>
                <?php if ((int) $u->id !== (int) $this->session->userdata('user_id')): ?>
                  <a href="<?php echo site_url('admin/users/toggle_status/' . (int) $u->id); ?>"
                     class="btn btn-sm <?php echo ((int) $u->status === 1) ? 'btn-outline-danger' : 'btn-outline-success'; ?> shadow-sm"
                     onclick="return confirm('¿Seguro que deseas cambiar el estado de este usuario?');">
                    <i class="fas <?php echo ((int) $u->status === 1) ? 'fa-user-slash' : 'fa-user-check'; ?> fa-sm"></i>
                    <?php echo ((int) $u->status === 1) ? 'Desactivar' : 'Activar'; ?>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr>
              <td colspan="6" class="text-center">No existen usuarios registrados.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
