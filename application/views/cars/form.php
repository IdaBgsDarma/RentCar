<?php $is_edit = isset($car); ?>
<h3><?= $is_edit? 'Edit Mobil' : 'Tambah Mobil' ?></h3>
<?= form_open_multipart($is_edit? 'cars/update/'.$car->id : 'cars/store'); ?>

<div class="row">
  <div class="col-md-6 mb-3">
    <label>Nama Mobil</label>
    <input type="text" name="title" class="form-control" value="<?= $is_edit? html_escape($car->title):''; ?>" required>
  </div>
  <div class="col-md-3 mb-3">
    <label>Tipe</label>
    <select name="type_id" class="form-control" required>
      <option value="">- pilih -</option>
      <?php foreach($types as $t): ?>
        <option value="<?= $t->id ?>" <?= $is_edit && $car->type_id==$t->id?'selected':''; ?>><?= html_escape($t->name) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3 mb-3">
    <label>Plat Nomor</label>
    <input type="text" name="plate_no" class="form-control" value="<?= $is_edit? html_escape($car->plate_no):''; ?>" required>
  </div>
  <div class="col-md-3 mb-3">
    <label>Harga/Hari</label>
    <input type="number" name="price_per_day" class="form-control" value="<?= $is_edit? (int)$car->price_per_day:''; ?>" required>
  </div>
  <div class="col-md-3 mb-3">
    <label>Ketersediaan</label><br>
    <input type="checkbox" name="is_available" value="1" <?= $is_edit ? ($car->is_available?'checked':'') : 'checked'; ?>> Tersedia
  </div>
  <div class="col-md-6 mb-3">
    <label>Gambar (jpg/png, max 2MB)</label>
    <input type="file" name="image" class="form-control" <?= $is_edit?'':'required'; ?>>
    <?php if($is_edit && $car->image): ?>
      <small>File sekarang: <?= html_escape($car->image) ?></small>
    <?php endif; ?>
  </div>
  <div class="col-12 mb-3">
    <label>Deskripsi</label>
    <textarea name="description" class="form-control" rows="4"><?= $is_edit? html_escape($car->description):''; ?></textarea>
  </div>
</div>
<button class="btn btn-primary"><?= $is_edit? 'Update' : 'Simpan' ?></button>
<a href="<?= base_url('cars') ?>" class="btn btn-secondary">Batal</a>
<?= form_close(); ?>
