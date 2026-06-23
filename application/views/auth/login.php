<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - RS. Suci Paramita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Mengatur Background Layar Penuh dengan Efek Gelap */
        body {
            /* Ganti URL di bawah dengan letak gambar aslimu jika ada, misal: url('<?= base_url('assets/rs_background.jpg') ?>') */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://www.tetra.co.id/assets/images/project/add/rumah_sakit_suci_paramita__balaraja__banten_f24.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Desain Kotak Login agar terlihat Premium */
        .login-card {
            background-color: rgba(255, 255, 255, 0.95); /* Putih dengan sedikit transparansi */
            border: none !important;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5) !important;
        }
    </style>
</head>
<body class="d-flex align-items-center" style="min-height:100vh">

<div class="container" style="max-width:420px">
  <div class="card p-4 login-card">
    <h4 class="text-center fw-bold mt-2 mb-3">🏥 RS. Suci Paramita</h4>
    <h6 class="text-center text-muted mb-4">Silakan login untuk melanjutkan</h6>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger shadow-sm border-0"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success shadow-sm border-0"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <?= form_open('auth/login_proses') ?>
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" name="username" class="form-control" value="<?= set_value('username') ?>" placeholder="Masukkan username">
        <small class="text-danger"><?= form_error('username') ?></small>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password">
        <small class="text-danger"><?= form_error('password') ?></small>
      </div>
      <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Masuk</button>
    <?= form_close() ?>
    
    <hr class="my-4 text-muted">
    <p class="text-center mb-2">Belum punya akun? <a href="<?= base_url('auth/register') ?>" class="text-decoration-none fw-bold">Daftar di sini</a></p>
  </div>
</div>

</body>
</html>