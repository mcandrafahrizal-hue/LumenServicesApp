<?php include __DIR__ . '/../layout/header.php'; ?>
<h1>Register</h1>
<form method="post" action="/register">
  <input type="hidden" name="_token" value="<?= e($_SESSION['csrf']) ?>">
  <div class="form-group"><label>Nama</label>
    <input name="name" class="form-control" value="<?= e($old['name'] ?? '') ?>" required></div>
  <div class="form-group"><label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= e($old['email'] ?? '') ?>" required></div>
  <div class="form-group"><label>Password</label>
    <input type="password" name="password" class="form-control" required></div>
  <div class="form-group"><label>Ulangi Password</label>
    <input type="password" name="password_confirmation" class="form-control" required></div>
  <button class="btn btn-primary">Daftar</button>
</form>
<?php include __DIR__ . '/../layout/footer.php'; ?>
