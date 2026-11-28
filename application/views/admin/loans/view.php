
<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="staticBackdropLabel">
        <b>Prestamo:</b> # <?php echo $loan->id ?>
        <br>
        <b>Cliente:</b> <?= $loan->customer_name; ?>
        </h5>
      <div class="d-flex flex-row-reverse">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fas fa-times fa-sm"></i></button>
        <button type="button" class="close" onclick="window.print();"><i class="fas fa-print fa-sm"></i></button>
      </div>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="table-responsive">
            <div class="clearfix mb-2">
              <div class="float-left">
                Monto Prestamo: <?= $loan->credit_amount; ?>
                <br>
                Interés %: <?= $loan->interest_amount.'%'; ?>
                <br>
                Nro cuotas: <?= $loan->num_fee; ?>
                <br>
                Monto x cuota: <?= $loan->fee_amount; ?>
                <br>
                Tipo de moneda: <?= strtoupper($loan->short_name); ?>
                <br>
              </div>
              <div class="float-right">
                Fecha Prestamo: <?= $loan->date; ?>
                <br>
                Forma Pago: <?= $loan->payment_m; ?>
                <br>
                Estado: <?= $loan->status ? 'Pendiente': 'Pagado'; ?>
                <br>
                Ruta: <?= html_escape(!empty($loan->route_name) ? $loan->route_name : 'Sin asignar'); ?>
                <?php if (!empty($loan->cobrador_name)): ?>
                  <br>
                  Cobrador: <?= html_escape($loan->cobrador_name); ?>
                <?php endif; ?>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-striped table-condensed">
                <thead>
                  <tr class="active">
                    <th>Nro Cuota</th>
                    <th class="col-xs-2">Fecha Pago</th>
                    <th class="col-xs-2 text-right">Total pagar</th>
                    <th class="col-xs-2 text-center">Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if ($items) {
                    $i = 0;
                    foreach ($items as $item) {
                      echo '<tr>';
                      echo '<td>'.++$i.'</td>';
                      echo '<td>'.$item->date.'</td>';
                      echo '<td class="text-right">'.$item->fee_amount.'</td>';
                      $status = ($item->status) ? 'Pendiente' : 'Cancelado' ;
                      echo '<td class="text-center">'.$status.'</td>';
                      echo '</tr>';
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
