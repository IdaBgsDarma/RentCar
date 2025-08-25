<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

  public function login() {
    if ($this->session->userdata('user')) {
      return redirect('dashboard');
    }
    if ($this->input->method() === 'post') {
      $this->form_validation->set_rules('email','Email','required|valid_email');
      $this->form_validation->set_rules('password','Password','required');
      if ($this->form_validation->run()) {
        $this->load->model('User_model');
        $user = $this->User_model->get_by_email($this->input->post('email', TRUE));
        if ($user && password_verify($this->input->post('password'), $user->password)) {
          $this->session->set_userdata('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role
          ]);
          return redirect('dashboard');
        }
        $this->session->set_flashdata('error','Email atau password salah');
      }
    }
    $this->load->view('layouts/header');
    $this->load->view('auth/login');
    $this->load->view('layouts/footer');
  }

  public function logout() {
    $this->session->unset_userdata('user');
    redirect('login');
  }
}
