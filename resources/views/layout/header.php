<?php $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16)); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lumen Client App</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
  <span class="navbar-brand">Lumen Client App</span>
  <div class="d-flex align-items-center">
    <a class="btn btn-link text-light" href="/posts/create">Tambah Post</a>
    <a class="btn btn-link text-light" href="/posts/get-request-json">List Post</a>
    <?php if (empty($_SESSION['token'])): ?>
      <a class="btn btn-link text-light" href="/login">Login</a>
      <a class="btn btn-link text-light" href="/register">Register</a>
    <?php else: ?>
      <form method="post" action="/logout" class="m-0">
        <input type="hidden" name="_token" value="<?= e($_SESSION['csrf']) ?>">
        <button class="btn btn-outline-light btn-sm">Logout</button>
      </form>
    <?php endif; ?>
  </div>
</nav>
<div class="container">
<?php foreach ($errors ?? [] as $error): ?>
  <div class="alert alert-danger"><?= e($error) ?></div>
<?php endforeach; ?>
