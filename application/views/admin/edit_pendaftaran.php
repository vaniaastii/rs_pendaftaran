<?php $this->load->view('template/header'); ?>

<h4 class="mb-4">Edit Data Pendaftaran</h4>

<div class="card">
  <div class="card-header bg-primary text-white">Form Edit Pendaftaran</div>
  <div class="card-body">
    
    <form action="<?= base_url('admin/edit_pendaftaran_proses') ?>" method="POST">
      
      <input type="hidden" name="id" value="<?= $pendaftaran->id ?>">

      <div class="mb-3">
        <label for="nama_pasien" class="form-label">Nama Pasien</label>
        <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" value="<?= $pendaftaran->nama_pasien ?>" required>
      </div>

      <div class="mb-3">
        <label for="dokter_id" class="form-label">Dokter Tujuan</label>
        <select class="form-select form-control" id="dokter_id" name="dokter_id" required>
          <option value="">-- Pilih Dokter --</option>
          <?php foreach($dokter as $d): ?>
            <option value="<?= $d->id ?>" <?= ($d->id == $pendaftaran->dokter_id) ? 'selected' : '' ?>>
              <?= $d->nama ?> (Spesialis <?= $d->spesialisasi ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="tgl_kunjungan" class="form-label">Tanggal Kunjungan</label>
          <input type="date" class="form-control" id="tgl_kunjungan" name="tgl_kunjungan" value="<?= $pendaftaran->tgl_kunjungan ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="jam_kunjungan" class="form-label">Jam Kunjungan</label>
          <input type="time" class="form-control" id="jam_kunjungan" name="jam_kunjungan" value="<?= $pendaftaran->jam_kunjungan ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="keluhan" class="form-label">Keluhan</label>
        <textarea class="form-control" id="keluhan" name="keluhan" rows="3" required><?= $pendaftaran->keluhan ?></textarea>
      </div>

      <div class="mb-4">
        <label for="status" class="form-label">Status Pendaftaran</label>
        <select class="form-select form-control" id="status" name="status" required>
          <option value="pending" <?= ($pendaftaran->status === 'pending') ? 'selected' : '' ?>>Pending (Menunggu)</option>
          <option value="disetujui" <?= ($pendaftaran->status === 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
          <option value="ditolak" <?= ($pendaftaran->status === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
      <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">Batal</a>
    </form>

  </div>
</div>

<?php $this->load->view('template/footer'); ?>