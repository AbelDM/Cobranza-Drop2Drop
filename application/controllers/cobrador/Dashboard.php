<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('config_m');
  }

  public function index()
  {
    $allowed_routes = $this->get_allowed_route_ids();

    $data['qCts'] = $this->config_m->get_countCts($allowed_routes);
    $data['qLoans'] = $this->config_m->get_countLoans($allowed_routes);
    $data['qPaids'] = $this->config_m->get_countPaids($allowed_routes);
    $data['collectedToday'] = $this->config_m->get_collectedToday($allowed_routes);

    $count_lc = $this->config_m->get_countLC($allowed_routes);
    $data_lc = ['label' => [], 'data' => []];
    foreach ($count_lc as $row) {
      $data_lc['label'][] = $row->name;
      $data_lc['data'][] = (int) $row->total;
    }
    $data['countLC'] = json_encode($data_lc);

    // Construir serie continua de los últimos 7 días
    $raw_days = $this->config_m->get_last7DaysCollections($allowed_routes);
    $map_days = [];
    foreach ($raw_days as $rd) {
      $map_days[$rd->pay_day] = (float) $rd->total;
    }

    $days_data = ['label' => [], 'data' => []];
    for ($i = 6; $i >= 0; $i--) {
      $d = date('Y-m-d', strtotime("-{$i} days"));
      $days_data['label'][] = date('d/m', strtotime($d));
      $days_data['data'][] = isset($map_days[$d]) ? round($map_days[$d], 2) : 0;
    }
    $data['last7Days'] = json_encode($days_data);

    $data['subview'] = 'admin/index';
    $this->load->view('admin/_main_layout', $data);
  }

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/cobrador/Dashboard.php */