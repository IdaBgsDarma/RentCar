<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cars extends MY_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Car_model');
    $this->load->library('form_validation');
  }

  public function index() {
    // semua user bisa lihat daftar mobil
    $data['cars'] = $this->Car_model->all();
    $this->load->view('layouts/header');
    $this->load->view('cars/index', $data);
    $this->load->view('layouts/footer');
  }

  public function create() {
    $this->require_login('admin');
    $data['types'] = $this->Car_model->types();
    $this->load->view('layouts/header');
    $this->load->view('cars/form', $data);
    $this->load->view('layouts/footer');
  }

  public function store() {
    $this->require_login('admin');
    $this->form_validation->set_rules('title','Nama Mobil','required');
    $this->form_validation->set_rules('type_id','Tipe','required|integer');
    $this->form_validation->set_rules('plate_no','Plat','required');
    $this->form_validation->set_rules('price_per_day','Harga/Hari','required|integer');

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
      $config = [
        'upload_path' => './assets/uploads/cars/',
        'allowed_types' => 'jpg|jpeg|png',
        'max_size' => 2048,
        'encrypt_name' => TRUE
      ];
      $this->upload->initialize($config);
      if ($this->upload->do_upload('image')) {
        $imageName = $this->upload->data('file_name');
      } else {
        $this->session->set_flashdata('error',$this->upload->display_errors('', ''));
        return redirect('cars/create');
      }
    }

    if ($this->form_validation->run()) {
      $this->Car_model->create([
        'title' => $this->input->post('title', TRUE),
        'type_id' => (int)$this->input->post('type_id'),
        'plate_no' => $this->input->post('plate_no', TRUE),
        'price_per_day' => (int)$this->input->post('price_per_day'),
        'image' => $imageName,
        'description' => $this->input->post('description', TRUE),
        'is_available' => (int)$this->input->post('is_available') ? 1 : 0,
      ]);
      $this->session->set_flashdata('success','Mobil berhasil ditambahkan');
      return redirect('cars');
    }
    $this->create();
  }

  public function edit($id) {
    $this->require_login('admin');
    $data['car'] = $this->Car_model->find($id);
    if (!$data['car']) show_404();
    $data['types'] = $this->Car_model->types();
    $this->load->view('layouts/header');
    $this->load->view('cars/form', $data);
    $this->load->view('layouts/footer');
  }

  public function update($id) {
    $this->require_login('admin');
    $car = $this->Car_model->find($id);
    if (!$car) show_404();

    $this->form_validation->set_rules('title','Nama Mobil','required');
    $this->form_validation->set_rules('type_id','Tipe','required|integer');
    $this->form_validation->set_rules('plate_no','Plat','required');
    $this->form_validation->set_rules('price_per_day','Harga/Hari','required|integer');

    $imageName = $car->image;
    if (!empty($_FILES['image']['name'])) {
    $config = [
      'upload_path'      => './assets/uploads/cars/',
      'allowed_types'    => 'jpg|jpeg|png|webp|JPG|JPEG|PNG|WEBP',
      'max_size'         => 4096,
      'encrypt_name'     => TRUE,
      'file_ext_tolower' => TRUE,
      'detect_mime'      => TRUE,   // biar cek MIME pakai fileinfo
    ];

      $this->upload->initialize($config);
      if ($this->upload->do_upload('image')) {
        $imageName = $this->upload->data('file_name');
      } else {
        $this->session->set_flashdata('error',$this->upload->display_errors('', ''));
        return redirect('cars/edit/'.$id);
      }
    }

    if ($this->form_validation->run()) {
      $this->Car_model->update($id, [
        'title' => $this->input->post('title', TRUE),
        'type_id' => (int)$this->input->post('type_id'),
        'plate_no' => $this->input->post('plate_no', TRUE),
        'price_per_day' => (int)$this->input->post('price_per_day'),
        'image' => $imageName,
        'description' => $this->input->post('description', TRUE),
        'is_available' => (int)$this->input->post('is_available') ? 1 : 0,
      ]);
      $this->session->set_flashdata('success','Mobil berhasil diupdate');
      return redirect('cars');
    }
    $this->edit($id);
  }

  public function delete($id) {
    $this->require_login('admin');
    $this->Car_model->delete($id);
    $this->session->set_flashdata('success','Mobil dihapus');
    redirect('cars');
  }
}
