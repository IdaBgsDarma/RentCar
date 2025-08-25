<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Mobil</h3>
  <?php $u=$this->session->userdata('user'); if($u && $u['role']==='admin'): ?>
    <a class="btn btn-primary" href="<?= base_url('cars/create') ?>">+ Tambah Mobil</a>
  <?php endif; ?>
</div>

<div class="row">
<?php foreach($cars as $c): ?>
  <div class="col-md-4 mb-3">
    <div class="card h-100">
      <?php if($c->image): ?>
        <img src="<?= base_url('assets/uploads/cars/'.$c->image) ?>" class="card-img-top" alt="">
      <?php endif; ?>
      <div class="card-body">
        <h5 class="card-title"><?= html_escape($c->title) ?></h5>
        <p class="mb-1">Tipe: <?= html_escape($c->type_name) ?></p>
        <p class="mb-1">Plat: <?= html_escape($c->plate_no) ?></p>
        <p class="mb-1">Harga/Hari: <?= number_format($c->price_per_day) ?></p>
        <p class="small text-muted"><?= $c->is_available?'Tersedia':'Tidak tersedia' ?></p>
      </div>
      <?php if($u && $u['role']==='admin'): ?>
      <div class="card-footer d-flex gap-2">
        <a class="btn btn-sm btn-warning" href="<?= base_url('cars/edit/'.$c->id) ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="<?= base_url('cars/delete/'.$c->id) ?>" onclick="return confirm('Hapus mobil ini?')">Hapus</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>
