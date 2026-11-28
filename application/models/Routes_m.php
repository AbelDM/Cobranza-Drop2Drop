<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Routes_m extends MY_Model {

  protected $_table_name = 'routes';

  public $route_rules = [
    [
      'field' => 'name',
      'label' => 'nombre de ruta',
      'rules' => 'trim|required|max_length[100]'
    ],
    [
      'field' => 'zone',
      'label' => 'zona',
      'rules' => 'trim|max_length[150]'
    ],
    [
      'field' => 'status',
      'label' => 'estado',
      'rules' => 'trim|required|in_list[0,1]'
    ]
  ];

  public function get_new()
  {
    $route = new stdClass();
    $route->name = '';
    $route->zone = '';
    $route->jefe_id = '';
    $route->cobrador_id = '';
    $route->status = 1;

    return $route;
  }

  public function get_routes_with_stats($allowed_route_ids = NULL)
  {
    $sql = "
      SELECT
        r.id,
        r.name,
        r.zone,
        r.jefe_id,
        r.cobrador_id,
        r.status,
        CONCAT(j.first_name, ' ', j.last_name) AS jefe_name,
        CONCAT(co.first_name, ' ', co.last_name) AS cobrador_name,
        (SELECT COUNT(*) FROM customers c WHERE c.route_id = r.id) AS total_customers,
        (SELECT COUNT(*) FROM loans l WHERE l.route_id = r.id AND l.status = 1) AS active_loans,
        (SELECT COUNT(*)
         FROM loan_items li
         INNER JOIN loans l2 ON l2.id = li.loan_id
         WHERE l2.route_id = r.id AND li.status = 1) AS pending_quotas,
        (SELECT COALESCE(SUM(li.fee_amount), 0)
         FROM loan_items li
         INNER JOIN loans l3 ON l3.id = li.loan_id
         WHERE l3.route_id = r.id AND li.status = 0 AND DATE(li.pay_date) = CURDATE()) AS collected_today,
        (SELECT COALESCE(SUM(li.fee_amount), 0)
         FROM loan_items li
         INNER JOIN loans l4 ON l4.id = li.loan_id
         WHERE l4.route_id = r.id AND li.status = 0) AS collected_total
      FROM routes r
      LEFT JOIN users j ON j.id = r.jefe_id
      LEFT JOIN users co ON co.id = r.cobrador_id
    ";

    $params = [];
    if ($allowed_route_ids !== NULL) {
      $placeholders = implode(',', array_fill(0, count($allowed_route_ids), '?'));
      $sql .= " WHERE r.id IN ($placeholders)";
      $params = array_map('intval', $allowed_route_ids);
    }

    $sql .= " ORDER BY r.id DESC";

    return $this->db->query($sql, $params)->result();
  }

  public function get_route_detail($route_id)
  {
    $this->db->select("r.*, CONCAT(j.first_name, ' ', j.last_name) AS jefe_name, j.email AS jefe_email, CONCAT(co.first_name, ' ', co.last_name) AS cobrador_name, co.email AS cobrador_email");
    $this->db->from('routes r');
    $this->db->join('users j', 'j.id = r.jefe_id', 'left');
    $this->db->join('users co', 'co.id = r.cobrador_id', 'left');
    $this->db->where('r.id', (int) $route_id);

    return $this->db->get()->row();
  }

  public function get_route_active_loans($route_id)
  {
    $sql = "
      SELECT
        l.id,
        c.dni,
        CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
        c.mobile,
        l.credit_amount,
        l.interest_amount,
        l.num_fee,
        l.fee_amount,
        l.payment_m,
        co.short_name,
        (SELECT COUNT(*) FROM loan_items li WHERE li.loan_id = l.id AND li.status = 0) AS paid_quotas,
        (SELECT COUNT(*) FROM loan_items li WHERE li.loan_id = l.id AND li.status = 1) AS pending_quotas,
        (SELECT MIN(li.date) FROM loan_items li WHERE li.loan_id = l.id AND li.status = 1) AS next_due_date
      FROM loans l
      LEFT JOIN customers c ON c.id = l.customer_id
      LEFT JOIN coins co ON co.id = l.coin_id
      WHERE l.route_id = ? AND l.status = 1
      ORDER BY next_due_date ASC, l.id DESC
    ";

    return $this->db->query($sql, [(int) $route_id])->result();
  }

  public function get_route_recent_payments($route_id, $limit = 30)
  {
    $this->db->select("li.id, li.loan_id, li.num_quota, li.fee_amount, li.pay_date, c.dni, CONCAT(c.first_name, ' ', c.last_name) AS customer_name, CONCAT(u.first_name, ' ', u.last_name) AS collector_name");
    $this->db->from('loan_items li');
    $this->db->join('loans l', 'l.id = li.loan_id', 'inner');
    $this->db->join('customers c', 'c.id = l.customer_id', 'left');
    $this->db->join('users u', 'u.id = li.collected_by', 'left');
    $this->db->where('l.route_id', (int) $route_id);
    $this->db->where('li.status', 0);
    $this->db->order_by('li.pay_date', 'desc');
    $this->db->limit((int) $limit);

    return $this->db->get()->result();
  }

  public function get_route_summary($route_id)
  {
    $sql = "
      SELECT
        (SELECT COUNT(*) FROM customers WHERE route_id = ?) AS total_customers,
        (SELECT COUNT(*) FROM loans WHERE route_id = ? AND status = 1) AS active_loans,
        (SELECT COUNT(*) FROM loan_items li INNER JOIN loans l ON l.id = li.loan_id WHERE l.route_id = ? AND li.status = 1) AS pending_quotas,
        (SELECT COALESCE(SUM(li.fee_amount), 0) FROM loan_items li INNER JOIN loans l ON l.id = li.loan_id WHERE l.route_id = ? AND li.status = 0 AND DATE(li.pay_date) = CURDATE()) AS collected_today,
        (SELECT COALESCE(SUM(li.fee_amount), 0) FROM loan_items li INNER JOIN loans l ON l.id = li.loan_id WHERE l.route_id = ? AND li.status = 0) AS collected_total
    ";

    $id = (int) $route_id;
    return $this->db->query($sql, [$id, $id, $id, $id, $id])->row();
  }

  public function get_dropdown($allowed_route_ids = NULL)
  {
    $this->db->select("r.id, r.name, r.zone, CONCAT(co.first_name, ' ', co.last_name) AS cobrador_name");
    $this->db->from('routes r');
    $this->db->join('users co', 'co.id = r.cobrador_id', 'left');
    $this->db->where('r.status', 1);
    if ($allowed_route_ids !== NULL) {
      $this->db->where_in('r.id', $allowed_route_ids);
    }
    $this->db->order_by('r.name', 'asc');

    return $this->db->get()->result();
  }
}

/* End of file Routes_m.php */
/* Location: ./application/models/Routes_m.php */
