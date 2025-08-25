<h3>Mobil Tersedia</h3>
<div class="row">
<?php foreach($cars as $c): ?>
  <div class="col-md-4 mb-3">
    <div class="card h-100">
      <?php if($c->image): ?>
        <img src="<?= base_url('assets/uploads/cars/'.$c->image) ?>" class="card-img-top" alt="">
      <?php endif; ?>
      <div class="card-body">
        <h5 class="card-title"><?= html_escape($c->title) ?></h5>
        <p><?= number_format($c->price_per_day) ?>/hari</p>
        <p class="small text-muted"><?= $c->is_available?'Tersedia':'Tidak tersedia' ?></p>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<h3 class="mt-4">Paket Tour</h3>
<ul class="list-group">
<?php foreach($packages as $p): ?>
  <li class="list-group-item d-flex justify-content-between">
    <div>
      <strong><?= html_escape($p->title) ?></strong> — <?= html_escape($p->duration) ?>
    </div>
    <span><?= number_format($p->price) ?></span>
  </li>
<?php endforeach; ?>
</ul>
