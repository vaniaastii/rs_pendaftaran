<?php $this->load->view('template/header'); ?>

<h4 class="mb-4">Edit Data Pasien</h4>

<div class="card shadow-sm border-0">
  <div class="card-header bg-info text-white border-0 fw-bold">
    Form Edit Data Pasien
  </div>
  <div class="card-body">
    
    <form action="<?= base_url('admin/edit_pasien_proses') ?>" method="POST">
      <input type="hidden" name="id" value="<?= $pasien->id ?>">
      
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap Pasien</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= $pasien->nama ?>" required>
      </div>

      <div class="mb-4">
        <label for="username" class="form-label">Username (Untuk Login)</label>
        <input type="text" class="form-control" id="username" name="username" value="<?= $pasien->username ?>" required>
      </div>

      <button type="submit" class="btn btn-info text-white shadow-sm"><i class="fas fa-save"></i> Update Pasien</button>
      <a href="<?= base_url('admin/data_pasien') ?>" class="btn btn-secondary shadow-sm">Batal</a>
      
    </form>

  </div>
</div>

<?php $this->load->view('template/footer'); ?>