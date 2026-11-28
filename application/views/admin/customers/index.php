<div class="card shadow mb-4">
  <div class="card-header d-flex align-items-center justify-content-between py-3">
    <h6 class="m-0 font-weight-bold text-primary">Lista de clientes</h6>
    <a class="d-sm-inline-block btn btn-sm btn-success shadow-sm" href="<?php echo site_url('admin/customers/edit'); ?>"><i class="fas fa-plus-circle fa-sm"></i> Agregar nuevo cliente</a>
  </div>
  <div class="card-body">
    <?php if ($this->session->flashdata('msg')): ?>
      <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        <?= $this->session->flashdata('msg') ?>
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
            <th>DNI</th>
            <th>Nombres</th>
            <th>Apellidos</th>
      
            <th>Celular</th>
            
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($customers)): foreach($customers as $ct): ?>
            <tr>
              <td><?php echo (int) $ct->id ?></td>
              <td><?php echo html_escape($ct->dni) ?></td>
              <td><?php echo html_escape($ct->first_name) ?></td>
              <td><?php echo html_escape($ct->last_name) ?></td>
              <td><?php echo html_escape($ct->mobile) ?></td>
              
              <td>
                <button type="button" class="btn btn-sm <?php echo $ct->loan_status ? 'btn-outline-danger': 'btn-outline-success' ?> status-check"><?php echo $ct->loan_status ? 'Con Crédito': 'Sin Crédito' ?></button>
              </td>
              <td>              
                <a href="<?php echo site_url('admin/customers/view/'.$ct->id); ?>" class="btn btn-sm btn-warning shadow-sm" data-toggle="ajax-modal"><i class="fas fa-eye fa-sm"></i> Ver cliente</a>
                <a href="<?php echo site_url('admin/customers/edit/'.$ct->id); ?>" class="btn btn-sm btn-info shadow-sm"><i class="fas fa-edit fa-sm"></i> Editar</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center">No existen Clientes, agregar un nuevo cliente.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="myModal" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"></div>
