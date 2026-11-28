<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Config_m extends MY_Model {

  protected $_table_name = 'users';

  public $config_rules = array(
    array(
      'field' => 'first_name',
      'label' => 'nombre(s)',
      'rules' => 'trim|required'
    ),
    array(
      'field' => 'last_name',
      'label' => 'apellido(s)',
      'rules' => 'trim|required'
    ),
    array(
      'field' => 'email',
      'label' => 'correo electronico',
      'rules' => 'trim|required'
    )
  );

  public $password_rules = array(
    array(
      'field' => 'old_password',
      'label' => 'contraseña anterior',
      'rules' => 'trim|required|callback__password_verify'
    ),
    array(
      'field' => 'new_password',
      'label' => 'nueva contraseña',
      'rules' => 'trim|matches[confirm_password]'
    ),
    array(
      'field' => 'confirm_password',
      'label' => 'confirmar contraseña',
      'rules' => 'trim|required'
    )
  );

  public function get_countCts($allowed_route_ids = NULL)
  {
    $this->db->select("count(*) as cantidad");
    $this->db->from('customers');
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('route_id', $allowed_route_ids);
    }

    return $this->db->get()->row(); 
  }

  public function get_countLoans($allowed_route_ids = NULL)
  {
    $this->db->select("count(*) as cantidad");
    $this->db->from('loans');
    $this->db->where('status', 1);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('route_id', $allowed_route_ids);
    }

    return $this->db->get()->row(); 
  }

  public function get_countPaids($allowed_route_ids = NULL)
  {
    $this->db->select("count(*) as cantidad");
    $this->db->from('loans');
    $this->db->where('status', 0);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('route_id', $allowed_route_ids);
    }

    return $this->db->get()->row(); 
  }

  public function get_collectedToday($allowed_route_ids = NULL)
  {
    $this->db->select("COALESCE(SUM(li.fee_amount), 0) AS total");
    $this->db->from('loan_items li');
    $this->db->join('loans l', 'l.id = li.loan_id', 'inner');
    $this->db->where('li.status', 0);
    $this->db->where('DATE(li.pay_date) = CURDATE()', NULL, FALSE);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('l.route_id', $allowed_route_ids);
    }

    return $this->db->get()->row();
  }

  public function get_countLC($allowed_route_ids = NULL)
  {
    $this->db->select("c.name, c.short_name, count(l.id) as total");
    $this->db->from('loans l');
    $this->db->join('coins c', 'c.id = l.coin_id', 'left');
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('l.route_id', $allowed_route_ids);
    }
    $this->db->group_by('l.coin_id, c.name, c.short_name');

    return $this->db->get()->result(); 
  }

  public function get_last7DaysCollections($allowed_route_ids = NULL)
  {
    $this->db->select("DATE(li.pay_date) AS pay_day, COALESCE(SUM(li.fee_amount), 0) AS total");
    $this->db->from('loan_items li');
    $this->db->join('loans l', 'l.id = li.loan_id', 'inner');
    $this->db->where('li.status', 0);
    $this->db->where('DATE(li.pay_date) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)', NULL, FALSE);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('l.route_id', $allowed_route_ids);
    }
    $this->db->group_by('DATE(li.pay_date)');
    $this->db->order_by('pay_day', 'asc');

    return $this->db->get()->result();
  }
}

/* End of file Config_m.php */
/* Location: ./application/models/Config_m.php */