<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Loans extends Admin_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('loans_m');
    $this->load->model('routes_m');
    $this->load->library('form_validation');
  }

  public function index()
  {
    $allowed_routes = $this->get_allowed_route_ids();
    $data['loans'] = $this->loans_m->get_loans($allowed_routes);
    $data['subview'] = 'admin/loans/index';
    $this->load->view('admin/_main_layout', $data);
  }

  public function edit()
  {
    $this->require_roles(['super_admin', 'jefe']);

    $allowed_routes = $this->get_allowed_route_ids();
    $data['coins'] = $this->loans_m->get_coins();
    $data['routes'] = $this->routes_m->get_dropdown($allowed_routes);

    $rules = $this->loans_m->loan_rules;
    $this->form_validation->set_rules($rules);

    if ($this->form_validation->run() == TRUE) {
      $customer_id = (int) $this->input->post('customer_id');
      $customer = $this->loans_m->get_customer_by_id($customer_id);

      if (!$customer) {
        $this->session->set_flashdata('msg_error', 'El cliente seleccionado no existe');
        redirect('admin/loans/edit');
      }

      if (!$this->can_access_route($customer->route_id)) {
        $this->session->set_flashdata('msg_error', 'No tienes permiso para otorgar préstamos a clientes de otra ruta');
        redirect('admin/loans/edit');
      }

      if ((int) $customer->loan_status !== 0) {
        $this->session->set_flashdata('msg_error', 'El cliente ya cuenta con un préstamo pendiente');
        redirect('admin/loans/edit');
      }

      $route_id = (int) $this->input->post('route_id');
      if ($route_id <= 0) {
        $route_id = (int) $customer->route_id;
      }
      if ($route_id > 0 && !$this->can_access_route($route_id)) {
        $this->session->set_flashdata('msg_error', 'La ruta seleccionada no está permitida para tu usuario');
        redirect('admin/loans/edit');
      }

      $credit_amount = (float) $this->input->post('credit_amount');
      $interest_amount = (float) $this->input->post('interest_amount');
      $num_fee = (int) $this->input->post('num_fee');
      $payment_m = strtolower(trim((string) $this->input->post('payment_m')));
      $start_date_str = trim((string) $this->input->post('date'));

      $start_date = DateTime::createFromFormat('Y-m-d', $start_date_str);
      if (!$start_date || $start_date->format('Y-m-d') !== $start_date_str) {
        $this->session->set_flashdata('msg_error', 'La fecha de emisión no es válida');
        redirect('admin/loans/edit');
      }

      $total_amount = $credit_amount + ($credit_amount * ($interest_amount / 100));
      $fee_amount = round($total_amount / $num_fee, 2);

      $items = $this->_generate_schedule($start_date, $payment_m, $num_fee, $fee_amount);

      $loan_data = [
        'customer_id' => $customer_id,
        'credit_amount' => $credit_amount,
        'interest_amount' => $interest_amount,
        'num_fee' => $num_fee,
        'fee_amount' => $fee_amount,
        'payment_m' => $payment_m,
        'coin_id' => (int) $this->input->post('coin_id'),
        'route_id' => $route_id > 0 ? $route_id : NULL,
        'date' => $start_date_str
      ];

      if ($this->loans_m->add_loan($loan_data, $items)) {
        $this->session->set_flashdata('msg', 'Prestamo agregado correctamente');
      } else {
        $this->session->set_flashdata('msg_error', 'No se pudo registrar el préstamo');
      }

      redirect('admin/loans');
    }

    $data['subview'] = 'admin/loans/edit';
    $this->load->view('admin/_main_layout', $data);
  }

  private function _generate_schedule(DateTime $start_date, $payment_m, $num_fee, $fee_amount)
  {
    $items = [];
    $current = clone $start_date;

    for ($quota = 1; $quota <= $num_fee; $quota++) {
      switch ($payment_m) {
        case 'diario_lv':
          do {
            $current->add(new DateInterval('P1D'));
            $dow = (int) $current->format('N'); // 6=Sat, 7=Sun
          } while ($dow >= 6);
          break;
        case 'diario_ls':
          do {
            $current->add(new DateInterval('P1D'));
            $dow = (int) $current->format('N'); // 7=Sun
          } while ($dow === 7);
          break;
        case 'diario_ld':
        case 'diario':
          $current->add(new DateInterval('P1D'));
          break;
        case 'semanal':
          $current->add(new DateInterval('P7D'));
          break;
        case 'quincenal':
          $current->add(new DateInterval('P15D'));
          break;
        case 'mensual':
        default:
          $current->add(new DateInterval('P1M'));
          break;
      }

      $items[] = [
        'date' => $current->format('Y-m-d'),
        'num_quota' => $quota,
        'fee_amount' => $fee_amount
      ];
    }

    return $items;
  }

  function ajax_searchCst() 
  {
    $this->require_roles(['super_admin', 'jefe']);
    $dni = $this->input->post('dni');
    $allowed_routes = $this->get_allowed_route_ids();
    $cst = $this->loans_m->get_searchCst($dni, $allowed_routes);
    
    echo json_encode($cst);
  }

  function view($id) 
  {
    $loan = $this->loans_m->get_loan((int) $id);
    if (!$loan) {
      show_404();
    }
    if (!$this->can_access_route($loan->route_id)) {
      show_error('No tienes permiso para ver este préstamo.', 403);
    }

    $data['loan'] = $loan;
    $data['items'] = $this->loans_m->get_loanItems((int) $id);

    $this->load->view('admin/loans/view', $data);
  }
}

/* End of file Loans.php */
/* Location: ./application/controllers/cobrador/Loans.php */