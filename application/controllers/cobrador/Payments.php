<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payments extends CI_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('payments_m');
    $this->load->library('form_validation');
    $this->load->library('session');
    $this->session->userdata('loggedin') == TRUE || redirect('user/login');
  }

  public function index()
  {
    $data['payments'] = $this->payments_m->get_payments();
    $data['subview'] = 'admin/payments/index';

    $this->load->view('admin/_main_layout', $data);
  }

  public function edit()
  {
    $data['subview'] = 'admin/payments/edit';
    $this->load->view('admin/_main_layout', $data);
  }

  function ajax_searchCst() 
  {
    $dni = $this->input->post('dni');
    $cst = $this->payments_m->get_searchCst($dni);
    $quota_data = '';

    if ($cst != null) {
      $quota_data = $this->payments_m->get_quotasCst($cst->loan_id);
    } 

    $search_data = ['cst' => $cst, $quota_data];

    echo json_encode($search_data);
  }

  function ticket()
  {
    $loan_id = (int) $this->input->post('loan_id');
    $quota_ids = $this->input->post('quota_id');

    if ($loan_id <= 0 || !is_array($quota_ids) || empty($quota_ids)) {
      $this->session->set_flashdata('msg_error', 'Debe seleccionar al menos una cuota válida para registrar el pago');
      redirect('admin/payments/edit');
    }

    $loan = $this->payments_m->get_loan_details($loan_id);
    if (!$loan) {
      $this->session->set_flashdata('msg_error', 'El préstamo seleccionado no existe');
      redirect('admin/payments/edit');
    }

    $clean_quota_ids = array_values(array_filter(array_map('intval', $quota_ids), function ($id) {
      return $id > 0;
    }));

    if (empty($clean_quota_ids)) {
      $this->session->set_flashdata('msg_error', 'Cuotas seleccionadas no válidas');
      redirect('admin/payments/edit');
    }

    if (!$this->payments_m->pay_quotas($loan_id, $loan->customer_id, $clean_quota_ids)) {
      $this->session->set_flashdata('msg_error', 'Ocurrió un error al registrar el pago');
      redirect('admin/payments/edit');
    }

    $data['name_cst'] = $loan->name_cst;
    $data['coin'] = $loan->coin_name;
    $data['loan_id'] = $loan_id;
    $data['quotasPaid'] = $this->payments_m->get_quotasPaid($clean_quota_ids, $loan_id);

    $this->load->view('admin/payments/ticket', $data);
  }

}

/* End of file Payments.php */
/* Location: ./application/controllers/cobrador/Payments.php */