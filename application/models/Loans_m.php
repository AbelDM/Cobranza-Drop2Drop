<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Loans_m extends MY_Model {

  protected $_table_name = 'loans';

  public $loan_rules = array(
    array(
      'field' => 'customer_id',
      'label' => 'cliente',
      'rules' => 'trim|required|integer',
      'errors' => array(
        'required' => 'buscar persona para realizar prestamo',
      ),
    ),
    array(
      'field' => 'credit_amount',
      'label' => 'monto prestamo',
      'rules' => 'trim|required|numeric|greater_than[0]'
    ),
    array(
      'field' => 'interest_amount',
      'label' => 'interés %',
      'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
    ),
    array(
      'field' => 'num_fee',
      'label' => 'número de cuotas',
      'rules' => 'trim|required|integer|greater_than[0]'
    ),
    array(
      'field' => 'payment_m',
      'label' => 'forma de pago',
      'rules' => 'trim|required|in_list[diario_lv,diario_ls,diario_ld,diario,semanal,quincenal,mensual]'
    ),
    array(
      'field' => 'coin_id',
      'label' => 'tipo de moneda',
      'rules' => 'trim|required|integer'
    ),
    array(
      'field' => 'date',
      'label' => 'fecha de emisión',
      'rules' => 'trim|required'
    )
  );

  public function get_loans($allowed_route_ids = NULL)
  {
    $this->db->select("l.id, CONCAT(c.first_name, ' ', c.last_name) AS customer, l.credit_amount, l.interest_amount, co.short_name, l.status, r.name AS route_name");
    $this->db->from('loans l');
    $this->db->join('customers c', 'c.id = l.customer_id', 'left');
    $this->db->join('coins co', 'co.id = l.coin_id', 'left');
    $this->db->join('routes r', 'r.id = l.route_id', 'left');
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('l.route_id', $allowed_route_ids);
    }
    $this->db->order_by('l.id', 'desc');

    return $this->db->get()->result(); 
  }

  public function get_coins()
  {
    return $this->db->get('coins')->result(); 
  }

  public function get_searchCst($dni, $allowed_route_ids = NULL)
  {
    $this->db->where('dni', $dni);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('route_id', $allowed_route_ids);
    }
    return $this->db->get('customers')->row();
  }

  public function get_customer_by_id($customer_id)
  {
    $this->db->where('id', (int) $customer_id);
    return $this->db->get('customers')->row();
  }

  public function add_loan($data, $items) {
    $this->db->trans_start();

    if ($this->db->insert('loans', $data)) {
      $loan_id = $this->db->insert_id();

      $this->db->where('id', $data['customer_id']);
      $this->db->update('customers', ['loan_status' => 1]);

      foreach ($items as $item) {
        $item['loan_id'] = $loan_id;
        $this->db->insert('loan_items', $item);
      }
    }

    $this->db->trans_complete();

    return $this->db->trans_status();
  }

  public function get_loan($loan_id)
  {
    $this->db->select("l.*, CONCAT(c.first_name, ' ', c.last_name) AS customer_name, co.short_name, r.name AS route_name, CONCAT(u.first_name, ' ', u.last_name) AS cobrador_name");
    $this->db->from('loans l');
    $this->db->join('customers c', 'c.id = l.customer_id', 'left');
    $this->db->join('coins co', 'co.id = l.coin_id', 'left');
    $this->db->join('routes r', 'r.id = l.route_id', 'left');
    $this->db->join('users u', 'u.id = r.cobrador_id', 'left');
    $this->db->where('l.id', (int) $loan_id);

    return $this->db->get()->row(); 
  }

  public function get_loanItems($loan_id)
  {
    $this->db->where('loan_id', (int) $loan_id);

    return $this->db->get('loan_items')->result(); 
  }

}

/* End of file Loans_m.php */
/* Location: ./application/models/Loans_m.php */