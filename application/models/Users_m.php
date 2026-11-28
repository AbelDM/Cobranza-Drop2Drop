<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_m extends MY_Model {

  protected $_table_name = 'users';

  public function get_new()
  {
    $user = new stdClass();
    $user->first_name = '';
    $user->last_name = '';
    $user->email = '';
    $user->rol = 'cobrador';
    $user->status = 1;

    return $user;
  }

  public function get_rules($is_new = TRUE)
  {
    $rules = [
      [
        'field' => 'first_name',
        'label' => 'nombre(s)',
        'rules' => 'trim|required|max_length[150]'
      ],
      [
        'field' => 'last_name',
        'label' => 'apellido(s)',
        'rules' => 'trim|required|max_length[200]'
      ],
      [
        'field' => 'email',
        'label' => 'correo electrónico',
        'rules' => 'trim|required|valid_email|max_length[150]|callback__unique_email'
      ],
      [
        'field' => 'rol',
        'label' => 'rol',
        'rules' => 'trim|required|in_list[super_admin,jefe,cobrador]'
      ],
      [
        'field' => 'status',
        'label' => 'estado',
        'rules' => 'trim|required|in_list[0,1]'
      ]
    ];

    if ($is_new) {
      $rules[] = [
        'field' => 'password',
        'label' => 'contraseña',
        'rules' => 'trim|required|min_length[6]'
      ];
      $rules[] = [
        'field' => 'confirm_password',
        'label' => 'confirmar contraseña',
        'rules' => 'trim|required|matches[password]'
      ];
    } else {
      $rules[] = [
        'field' => 'password',
        'label' => 'contraseña',
        'rules' => 'trim|min_length[6]'
      ];
      $rules[] = [
        'field' => 'confirm_password',
        'label' => 'confirmar contraseña',
        'rules' => 'trim|matches[password]'
      ];
    }

    return $rules;
  }

  public function email_exists($email, $exclude_id = NULL)
  {
    $this->db->where('email', $email);
    if ($exclude_id !== NULL) {
      $this->db->where('id !=', (int) $exclude_id);
    }
    return $this->db->count_all_results('users') > 0;
  }

  public function get_by_role($rol, $only_active = TRUE)
  {
    $this->db->where('rol', $rol);
    if ($only_active) {
      $this->db->where('status', 1);
    }
    $this->db->order_by('first_name', 'asc');
    return $this->db->get('users')->result();
  }
}

/* End of file Users_m.php */
/* Location: ./application/models/Users_m.php */
