<div class="card shadow mb-4">
  <div class="card-header py-3">
    <?php echo $is_new ? 'Nueva Ruta' : 'Editar Ruta'; ?>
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
        <div class="form-group col-md-6">
          <label class="small mb-1" for="name">Nombre de la ruta</label>
          <input class="form-control" id="name" type="text" name="name"
                 value="<?php echo set_value('name', $route->name); ?>" placeholder="Ejm: Ruta 1 - Norte" required>
        </div>
        <div class="form-group col-md-6">
          <label class="small mb-1" for="zone">Zona / Sector</label>
          <input class="form-control" id="zone" type="text" name="zone"
                 value="<?php echo set_value('zone', $route->zone); ?>" placeholder="Ejm: Cercado / Mercado Central">
        </div>
      </div>

      <div class="form-row">
        <?php if (has_role('super_admin')): ?>
          <div class="form-group col-md-4">
            <label class="small mb-1" for="jefe_id">Jefe supervisor</label>
            <?php $selected_jefe = (string) set_value('jefe_id', (string) $route->jefe_id); ?>
            <select class="form-control" id="jefe_id" name="jefe_id">
              <option value="0">Sin jefe asignado</option>
              <?php foreach ($jefes as $j): ?>
                <option value="<?php echo (int) $j->id; ?>" <?php echo ($selected_jefe === (string) $j->id) ? 'selected' : ''; ?>>
                  <?php echo html_escape($j->first_name . ' ' . $j->last_name . ' (' . $j->email . ')'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>

        <div class="form-group col-md-<?php echo has_role('super_admin') ? '4' : '6'; ?>">
          <label class="small mb-1" for="cobrador_id">Cobrador asignado</label>
          <?php $selected_cobrador = (string) set_value('cobrador_id', (string) $route->cobrador_id); ?>
          <select class="form-control" id="cobrador_id" name="cobrador_id">
            <option value="0">Sin cobrador asignado</option>
            <?php foreach ($cobradores as $co): ?>
              <option value="<?php echo (int) $co->id; ?>" <?php echo ($selected_cobrador === (string) $co->id) ? 'selected' : ''; ?>>
                <?php echo html_escape($co->first_name . ' ' . $co->last_name . ' (' . $co->email . ')'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group col-md-<?php echo has_role('super_admin') ? '4' : '6'; ?>">
          <label class="small mb-1" for="status">Estado</label>
          <?php $selected_status = (string) set_value('status', (string) $route->status); ?>
          <select class="form-control" id="status" name="status">
            <option value="1" <?php echo ($selected_status === '1') ? 'selected' : ''; ?>>Activa</option>
            <option value="0" <?php echo ($selected_status === '0') ? 'selected' : ''; ?>>Inactiva</option>
          </select>
        </div>
      </div>

      <button class="btn btn-primary" type="submit"><?php echo $is_new ? 'Crear ruta' : 'Guardar cambios'; ?></button>
      <a href="<?php echo site_url('admin/routes'); ?>" class="btn btn-dark">Cancelar</a>

    <?php echo form_close(); ?>
  </div>
</div>
