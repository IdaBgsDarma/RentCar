<?php
class MY_Controller extends CI_Controller {
  protected function require_login($role = null) {
    $user = $this->session->userdata('user');
    if (!$user) redirect('login');
    if ($role && $user['role'] !== $role) show_error('Forbidden', 403);
    return (object)$user;
  }
}
