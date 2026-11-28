<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="staticBackdropLabel">
        <b>Nombre del Cliente:</b> <?= html_escape($customer->first_name . ' ' . $customer->last_name); ?>
      </h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="table-responsive">
            <div class="clearfix mb-2">
              <div>
                <h6 class="font-weight-bold mb-2">Datos personales:</h6>
              </div>
              <div class="float-left">
                <b>DNI:</b> <?= html_escape($customer->dni); ?>
                <br>
                <b>Género:</b> <?= html_escape($customer->gender); ?>
                <br>
                <b>Dirección:</b> <?= html_escape($customer->address); ?>
                <br>
                <b>Celular:</b> <?= html_escape($customer->mobile); ?>
                <br>
                <b>Teléfono:</b> <?= html_escape($customer->phone); ?>
                <br>
                <b>Ruta:</b> <?= html_escape(!empty($customer->route_name) ? $customer->route_name : 'Sin ruta'); ?>
                <?php if (!empty($customer->ruc) || !empty($customer->business_name)): ?>
                  <br>
                  <b>RUC:</b> <?= html_escape($customer->ruc); ?>
                  <br>
                  <b>Razón Social:</b> <?= html_escape($customer->business_name); ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cerrar</button>
    </div>
  </div>
</div>
