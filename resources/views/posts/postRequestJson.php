<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="alert alert-success">Data berhasil dikirim ke API.</div>
<table class="table table-striped">
  <?php foreach (['id' => 'ID', 'user_id' => 'User ID', 'title' => 'Title', 'content' => 'Content', 'status' => 'Status', 'created_at' => 'Created At', 'updated_at' => 'Updated At'] as $k => $label): ?>
    <tr><td><?= $label ?></td><td><?= e($result[$k] ?? '') ?></td></tr>
  <?php endforeach; ?>
</table>
<a class="btn btn-primary" href="/posts/create">Tambah lagi</a>
<a class="btn btn-secondary" href="/posts/get-request-json">Lihat List Post</a>
<?php include __DIR__ . '/../layout/footer.php'; ?>
