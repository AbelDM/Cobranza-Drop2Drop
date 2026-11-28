<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ticket Prestamo #<?php echo (int) $loan_id; ?></title>

  <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
  <style type="text/css" media="all">
    body { color: #000; }
    #wrapper { max-width: 520px; margin: 0 auto; padding-top: 20px; }
    .btn { margin-bottom: 5px; }
    .table { border-radius: 3px; }
    .table th { background: #f5f5f5; }
    .table th, .table td { vertical-align: middle !important; }
    tfoot tr th:first-child { text-align: right; }

    @media print {
      .no-print { display: none; }
      #wrapper { max-width: 480px; width: 100%; min-width: 250px; margin: 0 auto; }
    }
  </style>
</head>
<body>
  <div id="wrapper">
    <div id="receiptData" style="width: auto; max-width: 580px; min-width: 250px; margin: 0 auto;">
      <div id="receipt-data">
       
            <p style="text-align:center;"><strong>Pago Realizado</strong></p>
            <p>
              Fecha/hora:  <?php echo !empty($quotasPaid) ? html_escape($quotasPaid[0]->pay_date) : date('Y-m-d H:i:s'); $total = 0; ?><br>
              N° Prestamo: <?php echo (int) $loan_id; ?> <br>
              Cliente: <?php echo html_escape($name_cst); ?> <br>
              Tipo moneda: <?php echo html_escape($coin); ?><br>
            </p>
            <div style="clear:both;"></div>
            <table class="table table-condensed">
              <thead>
                <tr>
                  <th class="text-center" style="width: 50%; border-bottom: 2px solid #ddd;">Descripcion</th>
                  <th class="text-center" style="width: 24%; border-bottom: 2px solid #ddd;">Monto Cancelado</th>
                  <th class="text-center" style="width: 26%; border-bottom: 2px solid #ddd;">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($quotasPaid)): foreach ($quotasPaid as $qp): ?>
                  <tr>
                    <td>Cuota N° <?php echo (int) $qp->num_quota ?></td>
                    <td class="text-right"><?php echo number_format((float) $qp->fee_amount, 2); $total += (float) $qp->fee_amount; ?></td>
                    <td class="text-right"><?php echo number_format((float) $qp->fee_amount, 2) ?></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
              <tfoot>
                <tr>
                    <th colspan="2">Total</th>
                    <th class="text-right"><?php echo number_format($total, 2) ?></th>
                </tr>
              </tfoot>
              </table>
              <table class="table table-striped table-condensed" style="margin-top:10px;">
                <tbody>
                  <tr>
                    <td class="text-center">Pagado por : Efectivo</td>
                  </tr>

                </tbody>
              </table>
        
            
      </div>

        <!-- start -->
        <div id="buttons" style="text-transform:uppercase;" class="no-print">
        <hr>
        <span class="col-xs-12">
            <button onclick="window.print();" class="btn btn-block btn-primary">Imprimir</button></span>

            <span class="col-xs-12">
            <a class="btn btn-block btn-success" href="<?php echo site_url('admin/payments/'); ?>">Listar Pagos</a>
            </span>
            <div style="clear:both;"></div>
        </div>
        <!-- end -->
    </div>
  </div>
       
</body>
</html>
