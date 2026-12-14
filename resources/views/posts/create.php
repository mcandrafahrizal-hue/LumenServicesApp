<?php include __DIR__ . '/../layout/header.php'; ?>
<h1>Tambah Post</h1>
<form method="post" action="/posts/store">
  <input type="hidden" name="_token" value="<?= e($_SESSION['csrf']) ?>">
  <div class="form-group"><label>Title (min. 5 karakter)</label>
    <input name="title" class="form-control" value="<?= e($old['title'] ?? '') ?>" required></div>
  <div class="form-group"><label>Content (min. 10 karakter)</label>
    <textarea name="content" rows="4" class="form-control" required><?= e($old['content'] ?? '') ?></textarea></div>
  <div class="form-group"><label>Status</label>
    <select name="status" class="form-control">
      <?php foreach (['published', 'draft'] as $s): ?>
        <option <?= ($old['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select></div>
  <button class="btn btn-primary">Kirim ke API</button>
</form>
<?php include __DIR__ . '/../layout/footer.php'; ?>
