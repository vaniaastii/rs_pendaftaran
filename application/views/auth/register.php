<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh">
<div class="container" style="max-width:420px">
  <div class="card p-4 mt-5 shadow">
    <h4 class="text-center mb-4">Buat Akun Pasien</h4>

    <?= form_open('auth/register_proses') ?>
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" value="<?= set_value('nama') ?>">
        <small class="text-danger"><?= form_error('nama') ?></small>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= set_value('username') ?>">
        <small class="text-danger"><?= form_error('username') ?></small>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
        <small class="text-danger"><?= form_error('password') ?></small>
      </div>
      <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
    <?= form_close() ?>
    <hr>
    <p class="text-center mb-0">Sudah punya akun? <a href="<?= base_url('auth') ?>">Login</a></p>
  </div>
</div>
</body>
</html>