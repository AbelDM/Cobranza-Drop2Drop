<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Routes extends Admin_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('routes_m');
    $this->load->model('users_m');
    $this->load->library('form_validation');
  }

  public function index()
  {
    $allowed_routes = $this->get_allowed_route_ids();
    $data['routes'] = $this->routes_m->get_routes_with_stats($allowed_routes);
    $data['subview'] = 'admin/routes/index';
    $this->load->view('admin/_main_layout', $data);
  }

  public function edit($id = NULL)
  {
    $this->require_roles(['super_admin', 'jefe']);

    if ($id !== NULL) {
      $id = (int) $id;
      if (!$this->can_access_route($id)) {
        $this->session->set_flashdata('msg_error', 'No tienes permiso para editar esta ruta.');
        redirect('admin/routes');
      }
      $route = $this->routes_m->get($id);
      if (!$route) {
        show_404();
      }
      $data['route'] = $route;
    } else {
      $data['route'] = $this->routes_m->get_new();
    }

    $data['is_new'] = ($id === NULL);
    $data['jefes'] = $this->users_m->get_by_role('jefe', TRUE);
    $data['cobradores'] = $this->users_m->get_by_role('cobrador', TRUE);

    $this->form_validation->set_rules($this->routes_m->route_rules);

    if ($this->form_validation->run() == TRUE) {
      $cobrador_id = (int) $this->input->post('cobrador_id');
      $jefe_id = $this->is_super_admin()
        ? (int) $this->input->post('jefe_id')
        : $this->current_user_id();

      $route_data = [
        'name' => $this->input->post('name'),
        'zone' => $this->input->post('zone'),
        'jefe_id' => $jefe_id > 0 ? $jefe_id : NULL,
        'cobrador_id' => $cobrador_id > 0 ? $cobrador_id : NULL,
        'status' => (int) $this->input->post('status')
      ];

      $this->routes_m->save($route_data, $id);

      $this->session->set_flashdata('msg', $id ? 'Ruta actualizada correctamente' : 'Ruta creada correctamente');
      redirect('admin/routes');
    }

    $data['subview'] = 'admin/routes/edit';
    $this->load->view('admin/_main_layout', $data);
  }

  public function view($id)
  {
    $id = (int) $id;
    if (!$this->can_access_route($id)) {
      $this->session->set_flashdata('msg_error', 'No tienes permiso para supervisar esta ruta.');
      redirect('admin/routes');
    }

    $route = $this->routes_m->get_route_detail($id);
    if (!$route) {
      show_404();
    }

    $data['route'] = $route;
    $data['summary'] = $this->routes_m->get_route_summary($id);
    $data['active_loans'] = $this->routes_m->get_route_active_loans($id);
    $data['recent_payments'] = $this->routes_m->get_route_recent_payments($id, 30);
    $data['subview'] = 'admin/routes/view';
    $this->load->view('admin/_main_layout', $data);
  }
}

/* End of file Routes.php */
/* Location: ./application/controllers/admin/Routes.php */
