<div class="card shadow mb-4">
  <div class="card-header py-3">
    <?php echo $is_new ? 'Nuevo Usuario' : 'Editar Usuario'; ?>
  </div>
  <div class="card-body">
    <?php if (validation_errors()): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo validation_errors('<li>', '</li>'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif; ?>

    <?php echo form_open(); ?>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label class="small mb-1" for="first_name">Nombre(s)</label>
          <input class="form-control" id="first_name" type="text" name="first_name"
                 value="<?php echo set_value('first_name', $user->first_name); ?>" required>
        </div>
        <div class="form-group col-md-4">
          <label class="small mb-1" for="last_name">Apellido(s)</label>
          <input class="form-control" id="last_name" type="text" name="last_name"
                 value="<?php echo set_value('last_name', $user->last_name); ?>" required>
        </div>
        <div class="form-group col-md-4">
          <label class="small mb-1" for="email">Correo electrónico</label>
          <input class="form-control" id="email" type="email" name="email"
                 value="<?php echo set_value('email', $user->email); ?>" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label class="small mb-1" for="rol">Rol del usuario</label>
          <?php $selected_role = set_value('rol', normalize_role($user->rol)); ?>
          <select class="form-control" id="rol" name="rol">
            <option value="super_admin" <?php echo ($selected_role === 'super_admin') ? 'selected' : ''; ?>>Super Admin (Control total del sistema)</option>
            <option value="jefe" <?php echo ($selected_role === 'jefe') ? 'selected' : ''; ?>>Jefe (Supervisa cobradores y rutas)</option>
            <option value="cobrador" <?php echo ($selected_role === 'cobrador') ? 'selected' : ''; ?>>Cobrador (Cobra en sus rutas asignadas)</option>
          </select>
        </div>
        <div class="form-group col-md-6">
          <label class="small mb-1" for="status">Estado</label>
          <?php $selected_status = (string) set_value('status', (string) $user->status); ?>
          <select class="form-control" id="status" name="status">
            <option value="1" <?php echo ($selected_status === '1') ? 'selected' : ''; ?>>Activo</option>
            <option value="0" <?php echo ($selected_status === '0') ? 'selected' : ''; ?>>Inactivo</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label class="small mb-1" for="password">
            Contraseña <?php echo $is_new ? '' : '(dejar vacío para mantener la actual)'; ?>
          </label>
          <input class="form-control" id="password" type="password" name="password" <?php echo $is_new ? 'required' : ''; ?>>
        </div>
        <div class="form-group col-md-6">
          <label class="small mb-1" for="confirm_password">Confirmar contraseña</label>
          <input class="form-control" id="confirm_password" type="password" name="confirm_password" <?php echo $is_new ? 'required' : ''; ?>>
        </div>
      </div>

      <button class="btn btn-primary" type="submit"><?php echo $is_new ? 'Crear usuario' : 'Guardar cambios'; ?></button>
      <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-dark">Cancelar</a>

    <?php echo form_close(); ?>
  </div>
</div>
