<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Paket Tour</h3>
  <?php $u = $this->session->userdata('user'); if($u && $u['role']==='admin'): ?>
    <a class="btn btn-primary" href="<?= base_url('packages/create') ?>">+ Tambah Paket</a>
  <?php endif; ?>
</div>

<?php if (empty($packages)): ?>
  <div class="alert alert-info">Belum ada paket tour.</div>
<?php else: ?>
  <div class="list-group">
    <?php foreach($packages as $p): ?>
      <div class="list-group-item">
        <div class="d-flex w-100 justify-content-between align-items-center">
          <div class="me-3">
            <h5 class="mb-1"><?= html_escape($p->title) ?></h5>
            <div class="small text-muted">Durasi: <?= html_escape($p->duration) ?></div>
          </div>
          <div class="text-end">
            <div class="fw-semibold mb-2">Rp <?= number_format($p->price) ?></div>
            <?php if($u && $u['role']==='admin'): ?>
              <a href="<?= base_url('packages/edit/'.$p->id) ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="<?= base_url('packages/delete/'.$p->id) ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Hapus paket ini?')">Hapus</a>
            <?php endif; ?>
          </div>
        </div>
        <?php if(!empty($p->description)): ?>
          <p class="mb-0 mt-2"><?= nl2br(html_escape($p->description)) ?></p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
