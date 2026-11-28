<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends Admin_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('customers_m');
    $this->load->model('routes_m');
    $this->load->library('form_validation');
  }

  public function index()
  {
    $allowed_routes = $this->get_allowed_route_ids();
    $data['customers'] = $this->customers_m->get_customers($allowed_routes);
    $data['subview'] = 'admin/customers/index';
    $this->load->view('admin/_main_layout', $data);
  }

  public function edit($id = NULL)
  {
    $this->require_roles(['super_admin', 'jefe']);

    $allowed_routes = $this->get_allowed_route_ids();

    if ($id) {
      $id = (int) $id;
      $data['customer'] = $this->customers_m->get($id);
      if (!$data['customer']) {
        show_404();
      }
      if (!$this->can_access_route($data['customer']->route_id)) {
        $this->session->set_flashdata('msg_error', 'No tienes permiso para editar este cliente.');
        redirect('admin/customers');
      }
      $data['provinces'] = $this->customers_m->get_editProvinces($data['customer']->department_id);
      $data['districts'] = $this->customers_m->get_editDistricts($data['customer']->province_id);
    } else {
      $data['customer'] = $this->customers_m->get_new();
      $data['provinces'] = [];
      $data['districts'] = [];
    }

    $data['departments'] = $this->customers_m->get_departments();
    $data['routes'] = $this->routes_m->get_dropdown($allowed_routes);

    $rules = $this->customers_m->customer_rules;
    $this->form_validation->set_rules($rules);

    if ($this->form_validation->run() == TRUE) {
      $route_id = (int) $this->input->post('route_id');
      if ($route_id > 0 && !$this->can_access_route($route_id)) {
        $this->session->set_flashdata('msg_error', 'La ruta seleccionada no está permitida para tu usuario.');
        redirect('admin/customers/edit' . ($id ? '/' . $id : ''));
      }
      if ($this->is_jefe() && $route_id <= 0) {
        $this->session->set_flashdata('msg_error', 'Debes asignar una de tus rutas al cliente.');
        redirect('admin/customers/edit' . ($id ? '/' . $id : ''));
      }

      $cst_data = $this->customers_m->array_from_post(['dni','first_name', 'last_name', 'gender', 'department_id', 'province_id', 'district_id', 'mobile', 'address', 'phone', 'business_name', 'ruc', 'company']);
      $cst_data['route_id'] = $route_id > 0 ? $route_id : NULL;

      $this->customers_m->save($cst_data, $id ? (int) $id : NULL);

      if ($id) {
        $this->session->set_flashdata('msg', 'Cliente editado correctamente');
      } else {
        $this->session->set_flashdata('msg', 'Cliente agregado correctamente');
      }
      
      redirect('admin/customers');
    }

    $data['subview'] = 'admin/customers/edit';
    $this->load->view('admin/_main_layout', $data);
  }

  public function ajax_getProvinces($dp_id)
  {
    $this->require_roles(['super_admin', 'jefe']);
    echo $this->customers_m->get_provinces($dp_id);
  }

  public function ajax_getDistricts($pr_id)
  {
    $this->require_roles(['super_admin', 'jefe']);
    echo $this->customers_m->get_districts($pr_id);
  }

  public function ajax_consulta_dni()
  {
    $this->require_roles(['super_admin', 'jefe']);
    $dni = trim((string) $this->input->post('dni'));

    $this->output->set_content_type('application/json');

    if (!preg_match('/^\d{8}$/', $dni)) {
      echo json_encode(['error' => 'El DNI debe contener exactamente 8 dígitos']);
      return;
    }

    $token = getenv('APIS_NET_PE_TOKEN');
    if (empty($token)) {
      echo json_encode(['error' => 'Token de API RENIEC no configurado (variable APIS_NET_PE_TOKEN)']);
      return;
    }

    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.apis.net.pe/v1/dni?numero=' . rawurlencode($dni),
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 2,
      CURLOPT_TIMEOUT => 10,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => array(
        'Referer: https://apis.net.pe/consulta-dni-api',
        'Authorization: Bearer ' . $token
      ),
    ));

    $response = curl_exec($curl);
    $curl_error = curl_error($curl);
    curl_close($curl);

    if ($response === false || $curl_error !== '') {
      echo json_encode(['error' => 'Error al consultar el servicio de DNI']);
      return;
    }

    echo $response;
  }

  function view($id) 
  {
    $customer = $this->customers_m->get_customer((int) $id);
    if (!$customer) {
      show_404();
    }
    if (!$this->can_access_route($customer->route_id)) {
      show_error('No tienes permiso para ver este cliente.', 403);
    }

    $data['customer'] = $customer;

    $this->load->view('admin/customers/view', $data);
  }

}

/* End of file Customers.php */
/* Location: ./application/controllers/cobrador/Customers.php */