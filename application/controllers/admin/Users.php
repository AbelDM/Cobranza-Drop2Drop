<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends Admin_Controller {

  private $_editing_id = NULL;

  public function __construct()
  {
    parent::__construct();
    $this->require_roles(['super_admin']);
    $this->load->model('users_m');
    $this->load->library('form_validation');
  }

  public function index()
  {
    $data['users'] = $this->users_m->get();
    $data['subview'] = 'admin/users/index';
    $this->load->view('admin/_main_layout', $data);
  }

  public function edit($id = NULL)
  {
    if ($id !== NULL) {
      $id = (int) $id;
      $user = $this->users_m->get($id);
      if (!$user) {
        show_404();
      }
      $this->_editing_id = $id;
      $data['user'] = $user;
    } else {
      $data['user'] = $this->users_m->get_new();
    }

    $data['is_new'] = ($id === NULL);
    $this->form_validation->set_rules($this->users_m->get_rules($id === NULL));

    if ($this->form_validation->run() == TRUE) {
      $user_data = [
        'first_name' => $this->input->post('first_name'),
        'last_name' => $this->input->post('last_name'),
        'email' => $this->input->post('email'),
        'rol' => $this->input->post('rol'),
        'status' => (int) $this->input->post('status')
      ];

      // Impedir que el Super Admin actual se quite su propio rol o se desactive
      if ($id !== NULL && $id === $this->current_user_id()) {
        $user_data['rol'] = 'super_admin';
        $user_data['status'] = 1;
      }

      $password = trim((string) $this->input->post('password'));
      if ($password !== '') {
        $user_data['password'] = $this->users_m->hash($password);
      }

      $this->users_m->save($user_data, $id);

      $this->session->set_flashdata('msg', $id ? 'Usuario editado correctamente' : 'Usuario creado correctamente');
      redirect('admin/users');
    }

    $data['subview'] = 'admin/users/edit';
    $this->load->view('admin/_main_layout', $data);
  }

  public function toggle_status($id)
  {
    $id = (int) $id;
    if ($id === $this->current_user_id()) {
      $this->session->set_flashdata('msg_error', 'No puedes desactivar tu propia cuenta.');
      redirect('admin/users');
    }

    $user = $this->users_m->get($id);
    if (!$user) {
      show_404();
    }

    $new_status = ((int) $user->status === 1) ? 0 : 1;
    $this->users_m->save(['status' => $new_status], $id);

    $this->session->set_flashdata('msg', $new_status ? 'Usuario activado correctamente' : 'Usuario desactivado correctamente');
    redirect('admin/users');
  }

  public function _unique_email($email)
  {
    if ($this->users_m->email_exists($email, $this->_editing_id)) {
      $this->form_validation->set_message('_unique_email', 'El correo electrónico ya está registrado por otro usuario.');
      return FALSE;
    }
    return TRUE;
  }
}

/* End of file Users.php */
/* Location: ./application/controllers/admin/Users.php */
