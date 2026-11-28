<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payments_m extends CI_Model {

  public function get_payments($allowed_route_ids = NULL)
  {
    $this->db->select("li.id, c.dni, concat(c.first_name,' ',c.last_name) AS name_cst, l.id AS loan_id, li.pay_date, li.num_quota, li.fee_amount, r.name AS route_name, concat(u.first_name, ' ', u.last_name) AS collector_name");
    $this->db->from('loan_items li');
    $this->db->join('loans l', 'l.id = li.loan_id', 'left');
    $this->db->join('customers c', 'c.id = l.customer_id', 'left');
    $this->db->join('routes r', 'r.id = l.route_id', 'left');
    $this->db->join('users u', 'u.id = li.collected_by', 'left');
    $this->db->where('li.status', 0);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('l.route_id', $allowed_route_ids);
    }
    $this->db->order_by('li.pay_date', 'desc');

    return $this->db->get()->result(); 
  }

  public function get_searchCst($dni, $allowed_route_ids = NULL)
  {
    $this->db->select("l.id as loan_id, l.customer_id, l.route_id, c.dni, concat(c.first_name, ' ', c.last_name) AS cst_name, l.credit_amount, l.payment_m, co.name as coin_name");
    $this->db->from('customers c');
    $this->db->join('loans l', 'l.customer_id = c.id', 'inner');
    $this->db->join('coins co', 'co.id = l.coin_id', 'left');
    $this->db->where(['c.loan_status' => 1, 'l.status' => 1, 'c.dni' => $dni]);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('l.route_id', $allowed_route_ids);
    }
    $this->db->order_by('l.id', 'desc');

    return $this->db->get()->row(); 
  }

  public function get_loan_details($loan_id)
  {
    $this->db->select("l.id as loan_id, l.customer_id, l.route_id, concat(c.first_name, ' ', c.last_name) AS name_cst, co.name as coin_name");
    $this->db->from('loans l');
    $this->db->join('customers c', 'c.id = l.customer_id', 'left');
    $this->db->join('coins co', 'co.id = l.coin_id', 'left');
    $this->db->where('l.id', (int) $loan_id);

    return $this->db->get()->row();
  }

  public function get_quotasCst($loan_id)
  {
    $this->db->where('loan_id', (int) $loan_id);

    $query = $this->db->get('loan_items');
    $data = [];

    foreach ($query->result() as $row) {
      $is_pending = ((int) $row->status === 1 || $row->status === "\x01");
      $data[] = [
        '<input type="checkbox" class="quota-checkbox" name="quota_id[]" '. ($is_pending ? '' : 'disabled checked') . ' data-fee="'.html_escape($row->fee_amount).'" value="'.(int) $row->id.'">', 
        (int) $row->num_quota, 
        html_escape($row->date), 
        html_escape($row->fee_amount), 
        '<button type="button" class="btn btn-sm ' . ($is_pending ? 'btn-outline-danger' : 'btn-outline-success') . '">'. ($is_pending ? 'Pendiente': 'Pagado') .'</button>',
        ];
    }

    return $data;
  }

  public function update_quota($data, $id, $loan_id = NULL)
  {
    $this->db->where('id', (int) $id);
    if ($loan_id !== NULL) {
      $this->db->where('loan_id', (int) $loan_id);
    }
    $this->db->update('loan_items', $data); 
  }

  public function check_cstLoan($loan_id)
  {
    $this->db->where('loan_id', (int) $loan_id);
    $this->db->where('status', 1);

    return $this->db->count_all_results('loan_items') > 0;
  }

  public function update_cstLoan($loan_id, $customer_id)
  {
    $this->db->where('id', (int) $loan_id);
    $this->db->update('loans', ['status' => 0]);

    $this->db->where('id', (int) $customer_id);
    $this->db->update('customers', ['loan_status' => 0]); 
  }

  public function pay_quotas($loan_id, $customer_id, array $quota_ids, $collected_by = NULL)
  {
    $this->db->trans_start();

    $update_data = ['status' => 0];
    if ($collected_by !== NULL) {
      $update_data['collected_by'] = (int) $collected_by;
    }

    foreach ($quota_ids as $q) {
      $this->update_quota($update_data, (int) $q, (int) $loan_id);
    }

    if (!$this->check_cstLoan($loan_id)) {
      $this->update_cstLoan($loan_id, $customer_id);
    }

    $this->db->trans_complete();

    return $this->db->trans_status();
  }

  public function get_quotasPaid($data, $loan_id = NULL)
  {
    if (empty($data) || !is_array($data)) {
      return [];
    }

    $ids = array_map('intval', $data);
    $this->db->where_in('id', $ids);
    if ($loan_id !== NULL) {
      $this->db->where('loan_id', (int) $loan_id);
    }
    return $this->db->get('loan_items')->result();
  }

}

/* End of file Payments_m.php */
/* Location: ./application/models/Payments_m.php */