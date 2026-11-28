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

    $data_lc = [];
 
    foreach ($count_lc as $row) {
      $data_lc['label'][] = $row->name;
      $data_lc['data'][] = (int) $row->total;
    }

    $data['countLC'] = json_encode($data_lc);

    $data['subview'] = 'admin/index';
    $this->load->view('admin/_main_layout', $data);
  }

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/cobrador/Dashboard.php */