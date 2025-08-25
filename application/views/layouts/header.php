<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>RentCar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url() ?>">RentCar</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('packages') ?>">Paket Tour</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('cars') ?>">Jenis Mobil</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php $u = $this->session->userdata('user'); ?>
        <?php if($u): ?>
          <?php if($u['role']==='admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('cars/create') ?>">+ Mobil</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('packages/create') ?>">+ Paket</a></li>
          <?php endif; ?>
          <li class="nav-item"><span class="nav-link">Hi, <?= html_escape($u['name']) ?> (<?= $u['role'] ?>)</span></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('logout') ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>
  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>
