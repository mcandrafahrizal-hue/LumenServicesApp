<?php include __DIR__ . '/../layout/header.php'; ?>
<h1>List Post</h1>
<div class="table-responsive">
<table class="table table-striped">
  <thead class="thead-dark">
    <tr><th>ID</th><th>User ID</th><th>Title</th><th>Status</th><th>Content</th><th>Created At</th><th>Updated At</th></tr>
  </thead>
  <tbody>
    <?php foreach ($results as $result): ?>
      <tr>
        <?php foreach (['id', 'user_id', 'title', 'status', 'content', 'created_at', 'updated_at'] as $k): ?>
          <td><?= e($result[$k] ?? '') ?></td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php if ($page > 1): ?><a class="btn btn-secondary" href="?page=<?= $page - 1 ?>">Sebelumnya</a><?php endif; ?>
<?php if ($hasNext): ?><a class="btn btn-secondary" href="?page=<?= $page + 1 ?>">Berikutnya</a><?php endif; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>
