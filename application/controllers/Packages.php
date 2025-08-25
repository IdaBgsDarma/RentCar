<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Packages extends MY_Controller {
  public function __construct(){
    parent::__construct();
    $this->load->model('Package_model');
    $this->load->library('form_validation');
  }

  public function index(){
    $data['packages'] = $this->Package_model->all();
    $this->load->view('layouts/header');
    $this->load->view('packages/index', $data);
    $this->load->view('layouts/footer'); 
  }

  public function create(){
    $this->require_login('admin');
    $this->load->view('layouts/header');
    $this->load->view('packages/form');
    $this->load->view('layouts/footer');
  }

  public function store(){
    $this->require_login('admin');
    $this->form_validation->set_rules('title','Judul','required');
    $this->form_validation->set_rules('price','Harga','required|integer');
    $this->form_validation->set_rules('duration','Durasi','required');
    if($this->form_validation->run()){
      $this->Package_model->create([
        'title'=>$this->input->post('title',TRUE),
        'price'=>(int)$this->input->post('price'),
        'duration'=>$this->input->post('duration',TRUE),
        'description'=>$this->input->post('description',TRUE),
      ]);
      $this->session->set_flashdata('success','Paket ditambahkan');
      return redirect('packages');
    }
    $this->create();
  }

  public function edit($id){
    $this->require_login('admin');
    $data['package'] = $this->Package_model->find($id);
    $this->load->view('layouts/header');
    $this->load->view('packages/form',$data);
    $this->load->view('layouts/footer');
  }

  public function update($id){
    $this->require_login('admin');
    if($this->form_validation->run()){
      // sama seperti store; ringkas:
    }
    $this->Package_model->update($id, [
      'title'=>$this->input->post('title',TRUE),
      'price'=>(int)$this->input->post('price'),
      'duration'=>$this->input->post('duration',TRUE),
      'description'=>$this->input->post('description',TRUE),
    ]);
    $this->session->set_flashdata('success','Paket diupdate');
    redirect('packages');
  }

  public function delete($id){
    $this->require_login('admin');
    $this->Package_model->delete($id);
    $this->session->set_flashdata('success','Paket dihapus');
    redirect('packages');
  }
}
