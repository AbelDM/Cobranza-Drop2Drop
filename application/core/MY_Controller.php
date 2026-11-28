<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
  public function __construct()
  {
    parent::__construct();
  }
}

class Admin_Controller extends MY_Controller {

  protected $allowed_route_ids = NULL;

  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');

    if ($this->session->userdata('loggedin') != TRUE) {
      redirect('user/login');
    }

    // Sincronizar rol y estado activo desde la BD para aplicar cambios de inmediato
    $user_id = (int) $this->session->userdata('user_id');
    $user = $this->db->select('id, first_name, last_name, rol, status')
                     ->where('id', $user_id)
                     ->get('users')
                     ->row();

    if (!$user || (isset($user->status) && (int) $user->status !== 1)) {
      $this->session->sess_destroy();
      redirect('user/login');
    }

    $normalized_role = normalize_role($user->rol);
    $this->session->set_userdata([
      'first_name' => $user->first_name,
      'last_name' => $user->last_name,
      'rol' => $normalized_role
    ]);
  }

  protected function current_user_id()
  {
    return (int) $this->session->userdata('user_id');
  }

  protected function current_role()
  {
    return normalize_role($this->session->userdata('rol'));
  }

  protected function is_super_admin()
  {
    return $this->current_role() === 'super_admin';
  }

  protected function is_jefe()
  {
    return $this->current_role() === 'jefe';
  }

  protected function is_cobrador()
  {
    return $this->current_role() === 'cobrador';
  }

  protected function require_roles(array $allowed_roles)
  {
    if (!in_array($this->current_role(), $allowed_roles, true)) {
      if ($this->input->is_ajax_request()) {
        $this->output->set_status_header(403)
                     ->set_content_type('application/json')
                     ->set_output(json_encode(['error' => 'No tienes permisos para realizar esta acción']));
        exit;
      }
      $this->session->set_flashdata('msg_error', 'No tienes permisos para acceder a esa sección.');
      redirect('admin/dashboard');
    }
  }

  /**
   * Devuelve NULL para super_admin (acceso global), o array de route_id permitidos
   * para jefe/cobrador ([-1] si no tiene ninguna ruta asignada).
   */
  protected function get_allowed_route_ids()
  {
    if ($this->is_super_admin()) {
      return NULL;
    }

    if ($this->allowed_route_ids !== NULL) {
      return $this->allowed_route_ids;
    }

    $this->db->select('id');
    if ($this->is_jefe()) {
      $this->db->where('jefe_id', $this->current_user_id());
    } else {
      $this->db->where('cobrador_id', $this->current_user_id());
    }

    $rows = $this->db->get('routes')->result();
    $ids = [];
    foreach ($rows as $row) {
      $ids[] = (int) $row->id;
    }

    $this->allowed_route_ids = empty($ids) ? [-1] : $ids;
    return $this->allowed_route_ids;
  }

  protected function can_access_route($route_id)
  {
    $allowed = $this->get_allowed_route_ids();
    if ($allowed === NULL) {
      return TRUE;
    }
    return in_array((int) $route_id, $allowed, true);
  }
}

/* End of file MY_Controller.php */
/* Location: ./application/core/MY_Controller.php */
