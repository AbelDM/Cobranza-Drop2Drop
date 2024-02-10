<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="staticBackdropLabel">
        <b>Nombre del Cliente:</b> <?= $customer->customer_name; ?>
        </h5>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="table-responsive">
            <div class="clearfix mb-2">
              <div>
                <h2><b>Datos personales:</b></h2>
              </div>
              <div class="float-left">
                DNI: <?= $customer->customer_dni; ?>
                <br>
                Género: <?= $customer->customer_gender; ?>
                <br>
                Dirección <?= $customer->customer_address; ?>
                <br>
                Celular: <?= $customer->customer_mobile; ?>
                </div>
              <div class="float-right">
                Foto: *PRONTO*
              </div>
            </div>

            </div>
        </div>
      </div>
    </div>
  </div>
</div>
