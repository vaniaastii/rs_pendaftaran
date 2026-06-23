<?php $this->load->view('template/header'); ?>

<div class="row justify-content-center">
<div class="col-lg-8">
  <div class="card">
    <div class="card-header"><h5 class="mb-0">Formulir Pendaftaran Berobat</h5></div>
    <div class="card-body">

      <?= form_open('pasien/daftar_proses') ?>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Lengkap *</label>
          <input type="text" name="nama_pasien" class="form-control" value="<?= set_value('nama_pasien') ?>">
          <small class="text-danger"><?= form_error('nama_pasien') ?></small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Tanggal Lahir *</label>
          <input type="date" name="tanggal_lahir" class="form-control" value="<?= set_value('tanggal_lahir') ?>">
          <small class="text-danger"><?= form_error('tanggal_lahir') ?></small>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Alamat Lengkap *</label>
        <textarea name="alamat" class="form-control" rows="2"><?= set_value('alamat') ?></textarea>
        <small class="text-danger"><?= form_error('alamat') ?></small>
      </div>
      <div class="mb-3">
        <label class="form-label">No. Telepon *</label>
        <input type="text" name="no_telepon" class="form-control" value="<?= set_value('no_telepon') ?>" placeholder="contoh: 08123456789">
        <small class="text-danger"><?= form_error('no_telepon') ?></small>
      </div>
      <div class="mb-3">
        <label class="form-label">Keluhan Penyakit *</label>
        <textarea name="keluhan" class="form-control" rows="3" placeholder="Jelaskan keluhan Anda secara detail..."><?= set_value('keluhan') ?></textarea>
        <small class="text-danger"><?= form_error('keluhan') ?></small>
      </div>
      <div class="mb-3">
        <label class="form-label">Pilih Dokter Spesialis *</label>
        <select name="dokter_id" class="form-select">
          <option value="">-- Pilih Dokter --</option>
          <?php foreach ($dokter as $d): ?>
            <option value="<?= $d->id ?>" <?= set_select('dokter_id', $d->id) ?>>
              <?= $d->nama ?> - <?= $d->spesialisasi ?> (<?= $d->jadwal ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <small class="text-danger"><?= form_error('dokter_id') ?></small>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Tanggal Kunjungan *</label>
          <input type="date" name="tgl_kunjungan" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= set_value('tgl_kunjungan') ?>">
          <small class="text-danger"><?= form_error('tgl_kunjungan') ?></small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Jam Kunjungan *</label>
          <input type="time" name="jam_kunjungan" class="form-control" value="<?= set_value('jam_kunjungan') ?>">
          <small class="text-danger"><?= form_error('jam_kunjungan') ?></small>
        </div>
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
        <a href="<?= base_url('pasien/dashboard') ?>" class="btn btn-secondary">Batal</a>
      </div>
      <?= form_close() ?>

    </div>
  </div>
</div>
</div>

<?php $this->load->view('template/footer'); ?>