<?php $this->load->view('template/header'); ?>

<h4 class="mb-4">Tambah Data Dokter</h4>

<div class="card shadow-sm border-0">
  <div class="card-header bg-primary text-white border-0 fw-bold">
    Form Tambah Dokter
  </div>
  <div class="card-body">
    
    <form action="<?= base_url('admin/tambah_dokter_proses') ?>" method="POST">
      
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap Dokter (beserta gelar)</label>
        <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: dr. Budi Santoso, Sp.A" required>
      </div>

      <div class="mb-4">
        <label for="spesialisasi" class="form-label">Spesialisasi</label>
        <input type="text" class="form-control" id="spesialisasi" name="spesialisasi" placeholder="Contoh: Anak, Umum, Penyakit Dalam, dll." required>
      </div>

      <button type="submit" class="btn btn-primary shadow-sm"><i class="fas fa-save"></i> Simpan Dokter</button>
      <a href="<?= base_url('admin/data_dokter') ?>" class="btn btn-secondary shadow-sm">Batal</a>
      
    </form>

  </div>
</div>

<?php $this->load->view('template/footer'); ?>