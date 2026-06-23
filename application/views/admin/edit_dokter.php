<?php $this->load->view('template/header'); ?>

<h4 class="mb-4">Edit Data Dokter</h4>

<div class="card shadow-sm border-0">
  <div class="card-header bg-info text-white border-0 fw-bold">
    Form Edit Dokter
  </div>
  <div class="card-body">
    
    <form action="<?= base_url('admin/edit_dokter_proses') ?>" method="POST">
      <input type="hidden" name="id" value="<?= $dokter->id ?>">
      
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap Dokter</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= $dokter->nama ?>" required>
      </div>

      <div class="mb-4">
        <label for="spesialisasi" class="form-label">Spesialisasi</label>
        <input type="text" class="form-control" id="spesialisasi" name="spesialisasi" value="<?= $dokter->spesialisasi ?>" required>
      </div>

      <button type="submit" class="btn btn-info text-white shadow-sm"><i class="fas fa-save"></i> Update Dokter</button>
      <a href="<?= base_url('admin/data_dokter') ?>" class="btn btn-secondary shadow-sm">Batal</a>
      
    </form>

  </div>
</div>

<?php $this->load->view('template/footer'); ?>