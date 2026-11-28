<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends Admin_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->require_roles(['super_admin', 'jefe']);
    $this->load->model('coins_m');
    $this->load->model('reports_m');
  }

  public function index()
  {
    $data['coins'] = $this->coins_m->get();
    $data['subview'] = 'admin/reports/index';

    $this->load->view('admin/_main_layout', $data);
  }

  public function ajax_getCredits($coin_id)
  {
    $allowed_routes = $this->get_allowed_route_ids();
    $data['credits'] = $this->reports_m->get_reportLoan((int) $coin_id, $allowed_routes);

    echo json_encode($data);
  }

  public function dates()
  {
    $data['coins'] = $this->coins_m->get();
    $data['subview'] = 'admin/reports/dates';
    
    $this->load->view('admin/_main_layout', $data);
  }

  public function dates_pdf($coin_id, $start_d, $end_d)
  {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_d) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_d)) {
      show_error('Formato de fechas inválido. Debe ser YYYY-MM-DD.', 400);
    }

    require_once APPPATH.'third_party/fpdf183/html_table.php';

    $reportCoin = $this->reports_m->get_reportCoin((int) $coin_id);
    if (!$reportCoin) {
      show_404();
    }

    $pdf = new PDF();
    $pdf->AddPage('P','A4',0);
    $pdf->SetFont('Arial','B',13);
    $pdf->Ln(7);
    $pdf->Cell(0,0,'Reporte de prestamos por rango de fechas',0,1,'C');

    $pdf->Ln(8);
    
    $pdf->SetFont('Arial','',10);
    $html = '<table border="0">
    <tr>
    <td width="110" height="30"><b>Fecha inicial:</b></td><td width="400" height="30">'.html_escape($start_d).'</td><td width="110" height="30"><b>Tipo moneda:</b></td><td width="55" height="30">'.html_escape($reportCoin->name).'('.html_escape($reportCoin->short_name).')</td>
    </tr>
    <tr>
    <td width="110" height="30"><b>Fecha final:</b></td><td width="400" height="30">'.html_escape($end_d).'</td><td width="110" height="30"></td><td width="55" height="30"></td>
    </tr>
    </table>';

    $pdf->WriteHTML($html);

    $allowed_routes = $this->get_allowed_route_ids();
    $reportsDates = $this->reports_m->get_reportDates((int) $coin_id, $start_d, $end_d, $allowed_routes);

    $pdf->Ln(7);
    $pdf->SetFont('Arial','',10);
    $html1 = '';
    $html1 .= '<table border="1">
    <tr>
    <td width="80" height="30"><b>N'.chr(176).'Prest.</b></td><td width="100" height="30"><b>Fecha prest.</b></td><td width="120" height="30"><b>Monto prest.</b></td><td width="65" height="30"><b>Int. %</b></td><td width="65" height="30"><b>N'.chr(176).'cuot.</b></td><td width="90" height="30"><b>Modalidad</b></td><td width="100" height="30"><b>Total con Int.</b></td><td width="79" height="30"><b>Estado</b></td>
    </tr>';
    $sum_m = 0; $sum_mi = 0;
    foreach ($reportsDates as $rd) {
      $sum_m = $sum_m + $rd->credit_amount;
      $sum_mi = $sum_mi + $rd->total_int;
      $html1 .= '
    <tr>
    <td width="80" height="30">'.(int) $rd->id.'</td><td width="100" height="30">'.html_escape($rd->date).'</td><td width="120" height="30">'.html_escape($rd->credit_amount).'</td><td width="65" height="30">'.html_escape($rd->interest_amount).'</td><td width="65" height="30">'.(int) $rd->num_fee.'</td><td width="90" height="30">'.html_escape($rd->payment_m).'</td><td width="100" height="30">'.html_escape($rd->total_int).'</td><td width="79" height="30">'.($rd->status ? "Pendiente" : "Cancelado").'</td>
    </tr>';
    }

    $html1 .= '
    <tr>
    <td width="80" height="30"><b>Total</b></td><td width="100" height="30">-----</td><td width="120" height="30"><b>'.number_format($sum_m, 2).'</b></td><td width="65" height="30">-----</td><td width="65" height="30">-----</td><td width="90" height="30">-----</td><td width="100" height="30"><b>'.number_format($sum_mi, 2).'</b></td><td width="79" height="30">-----</td>
    </tr>';
    $html1 .= '</table>';

    $pdf->WriteHTML($html1);

    $pdf->Output('reporteFechas.pdf' , 'I');
  }

  public function customers()
  {
    $allowed_routes = $this->get_allowed_route_ids();
    $data['customers'] = $this->reports_m->get_reportCsts($allowed_routes);
    $data['subview'] = 'admin/reports/customers';
    $this->load->view('admin/_main_layout', $data);
  }

  public function customer_pdf($customer_id)
  {
    require_once APPPATH.'third_party/fpdf183/html_table.php';

    $allowed_routes = $this->get_allowed_route_ids();
    $reportCst = $this->reports_m->get_reportLC((int) $customer_id, $allowed_routes);
    if (empty($reportCst)) {
      show_error('No existen préstamos registrados para este cliente en tus rutas permitidas.', 404);
    }

    $pdf = new PDF();
    $pdf->AddPage('P','A4',0);
    $pdf->SetFont('Arial','B',13);
    $pdf->Ln(7);
    $pdf->Cell(0,0,'Historial #: - '.$reportCst[0]->customer_id,0,1,'C');
    $pdf->Ln(6);
    $pdf->Cell(0,0,'Nombre del cliente: '.$reportCst[0]->customer_name,0,1,'C');
    
    $pdf->Ln(8);
  
    $pdf->SetFont('Arial','',10);

    foreach ($reportCst as $rc) {

    $html = '<table border="0">
    <tr>
    <td width="120" height="30"><b>Monto credito:</b></td><td width="400" height="30">'.$rc->credit_amount.'</td><td width="120" height="30"><b>Numero Credito:</b></td><td width="55" height="30">'.$rc->id.'</td>
    </tr>
    <tr>
    <td width="120" height="30"><b>Interes credito:</b></td><td width="400" height="30">'.$rc->interest_amount.' %</td><td width="120" height="30"><b>Forma pago:</b></td><td width="55" height="30">'.$rc->payment_m.'</td>
    </tr>
    <tr>
    <td width="120" height="30"><b>Nro cuotas:</b></td><td width="400" height="30">'.$rc->num_fee.'</td><td width="120" height="30"><b>Fecha credito:</b></td><td width="55" height="30">'.$rc->date.'</td>
    </tr>
    <tr>
    <td width="120" height="30"><b>Monto cuota:</b></td><td width="400" height="30">'.$rc->fee_amount.'</td><td width="120" height="30"><b>Estado credito:</b></td><td width="55" height="30">'.($rc->status ? "Pendiente" : "Cancelado").'</td>
    </tr>
    <tr>
    <td width="120" height="30"><b>Tipo moneda:</b></td><td width="400" height="30">'.$rc->name.'('.$rc->short_name.')</td><td width="120" height="30"><b></b></td><td width="55" height="30"></td>
    </tr>
    </table>';

    $pdf->WriteHTML($html);

    $pdf->Ln(7);
    $pdf->SetFont('Arial','',10);

    $html1 = '';
    $html1 .= '<table border="1">
    <tr>
    <td width="120" height="30"><b>Nro Cuota</b></td><td width="120" height="30"><b>Fecha pago</b></td><td width="120" height="30"><b>Total pagar</b></td><td width="120" height="30"><b>Estado</b></td>
    </tr>';

    $loanItems = $this->reports_m->get_reportLI($rc->id);
    foreach ($loanItems as $li) {
      $html1 .= '
    <tr>
    <td width="120" height="30">'.$li->num_quota.'</td><td width="120" height="30">'.$li->date.'</td><td width="120" height="30">'.($li->status ? $li->fee_amount : "0.00").'</td><td width="120" height="30">'.($li->status ? "Pendiente" : "Cancelado").'</td>
    </tr>';
    }

    $html1 .= '</table>';
    $html1 .= '<p>-------------------------------------------------------------------------------------------------------------------------------------------------------------</p>';
    $pdf->WriteHTML($html1);

    $pdf->Ln(7);
    
    }

    $pdf->Output('reporte_global_cliente.pdf', 'I');
  }

}

/* End of file Reports.php */
/* Location: ./application/controllers/cobrador/Reports.php */