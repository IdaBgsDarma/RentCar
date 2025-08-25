<?php
// $package akan ada saat edit; saat create tidak ada.
$is_edit = isset($package);
$action  = $is_edit ? 'packages/update/'.$package->id : 'packages/store';
?>

<h3 class="mb-3"><?= $is_edit ? 'Edit Paket Tour' : 'Tambah Paket Tour' ?></h3>

<?= form_open($action); ?>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Judul Paket</label>
      <input type="text" name="title" class="form-control" required
             value="<?= $is_edit ? html_escape($package->title) : set_value('title'); ?>">
      <?= form_error('title','<small class="text-danger">','</small>'); ?>
    </div>

    <div class="col-md-3 mb-3">
      <label class="form-label">Harga (Rp)</label>
      <input type="number" name="price" class="form-control" required min="0"
             value="<?= $is_edit ? (int)$package->price : set_value('price'); ?>">
      <?= form_error('price','<small class="text-danger">','</small>'); ?>
    </div>

    <div class="col-md-3 mb-3">
      <label class="form-label">Durasi</label>
      <input type="text" name="duration" class="form-control" placeholder="mis: 8 jam" required
             value="<?= $is_edit ? html_escape($package->duration) : set_value('duration'); ?>">
      <?= form_error('duration','<small class="text-danger">','</small>'); ?>
    </div>

    <div class="col-12 mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control" rows="4"
        placeholder="Rincian rute, include/exclude, catatan lain..."><?= $is_edit ? html_escape($package->description) : set_value('description'); ?></textarea>
    </div>
  </div>

  <button class="btn btn-primary"><?= $is_edit ? 'Update' : 'Simpan' ?></button>
  <a href="<?= base_url('packages') ?>" class="btn btn-secondary">Batal</a>

<?= form_close(); ?>
