<?php $this->load->view('template/header'); ?>

<h4 class="mb-4">Tambah Data Pendaftaran</h4>

<div class="card">
  <div class="card-header bg-primary text-white">Form Tambah Pendaftaran Admin</div>
  <div class="card-body">
    
    <form action="<?= base_url('admin/tambah_pendaftaran_proses') ?>" method="POST">
      
      <div class="mb-3">
        <label for="user_id" class="form-label">Pilih Akun Pasien</label>
        <select class="form-select form-control" id="user_id" name="user_id" required>
          <option value="">-- Pilih Akun Pasien --</option>
          <?php foreach($pasien as $p): ?>
            <option value="<?= $p->id ?>"><?= $p->nama ?> (Username: <?= $p->username ?>)</option>
          <?php endforeach; ?>
        </select>
        <small class="text-muted">*Pilih akun yang sudah terdaftar di sistem.</small>
      </div>

      <div class="mb-3">
        <label for="nama_pasien" class="form-label">Nama Lengkap Pasien</label>
        <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" placeholder="Masukkan nama lengkap sesuai KTP" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
          <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="no_telepon" class="form-label">No. Telepon / WhatsApp</label>
          <input type="number" class="form-control" id="no_telepon" name="no_telepon" placeholder="Contoh: 08123456789" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat Lengkap</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat domisili" required></textarea>
      </div>

      <div class="mb-3">
        <label for="dokter_id" class="form-label">Dokter Tujuan</label>
        <select class="form-select form-control" id="dokter_id" name="dokter_id" required>
          <option value="">-- Pilih Dokter --</option>
          <?php foreach($dokter as $d): ?>
            <option value="<?= $d->id ?>"><?= $d->nama ?> (Spesialis <?= $d->spesialisasi ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="tgl_kunjungan" class="form-label">Tanggal Kunjungan</label>
          <input type="date" class="form-control" id="tgl_kunjungan" name="tgl_kunjungan" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="jam_kunjungan" class="form-label">Jam Kunjungan</label>
          <input type="time" class="form-control" id="jam_kunjungan" name="jam_kunjungan" required>
        </div>
      </div>

      <div class="mb-4">
        <label for="keluhan" class="form-label">Keluhan Medis</label>
        <textarea class="form-control" id="keluhan" name="keluhan" rows="3" placeholder="Jelaskan keluhan yang dialami pasien" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">➕ Simpan Pendaftaran</button>
      <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">Batal</a>
    </form>

  </div>
</div>

<?php $this->load->view('template/footer'); ?>