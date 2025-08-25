<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
  public function __construct() {
    parent::__construct();
  }
  public function index() {
    // tampilkan beberapa mobil terbaru & paket tour
    $this->load->model('Car_model');
    $this->load->model('Package_model');
    $data['cars'] = $this->Car_model->latest(6);
    $data['packages'] = $this->Package_model->all();
    $this->load->view('layouts/header');
    $this->load->view('dashboard/index', $data);
    $this->load->view('layouts/footer');
  }
}
