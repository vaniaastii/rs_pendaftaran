<?php $this->load->view('template/header'); ?>

<h4 class="mb-3">Dashboard Admin</h4>

<div class="alert alert-info shadow-sm border-0 mb-4" role="alert">
  <h5 class="alert-heading fw-bold">👋 Selamat Datang di RS. Suci Paramita!</h5>
  <p class="mb-0">Ini adalah pusat kendali operasional <strong>Rumah Sakit Suci Paramita</strong>. Melalui panel ini, Anda dapat mengelola antrean pendaftaran, meninjau persetujuan pasien, dan mencetak laporan harian dengan cepat dan efisien. Selamat bertugas!</p>
</div>

<!-- Statistik cards -->
<div class="row mb-4">
  <div class="col-md-3">
    <div class="card text-center p-3 border-primary">
      <h2 class="text-primary"><?= $statistik['total'] ?></h2>
      <small>Total Pendaftar</small>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center p-3 border-warning">
      <h2 class="text-warning"><?= $statistik['pending'] ?></h2>
      <small>Menunggu</small>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center p-3 border-success">
      <h2 class="text-success"><?= $statistik['disetujui'] ?></h2>
      <small>Disetujui</small>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center p-3 border-danger">
      <h2 class="text-danger"><?= $statistik['ditolak'] ?></h2>
      <small>Ditolak</small>
    </div>
  </div>
</div>

<!-- Tombol export -->
<div class="mb-3">
  <a href="<?= base_url('admin/tambah_pendaftaran') ?>" class="btn btn-primary btn-sm">➕ Tambah Pendaftaran</a>
  <a href="<?= base_url('admin/cetak_laporan') ?>" class="btn btn-danger btn-sm" target="_blank">📄 Cetak Laporan</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<!-- Tabel pendaftaran -->
<div class="card">
  <div class="card-header">Data Pendaftaran Pasien</div>
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-dark">
            <tr class="align-middle text-nowrap">
                <th class="text-center" width="5%">No</th>
                <th>Nama Pasien</th>
                <th>Dokter</th>
                <th>Keluhan</th>
                <th>Tgl Kunjungan</th>
                <th class="text-center">Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
      <tbody>
        <?php $no = 1; foreach ($pendaftaran as $p): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $p->nama_pasien ?></td>
          <td><?= $p->nama_dokter ?></td>
          <td style="white-space: normal; word-break: break-word; min-width: 250px;"><?= $p->keluhan ?></td>
          <td><?= date('d/m/Y', strtotime($p->tgl_kunjungan)) ?></td>
          <td>
            <?php 
              // Menentukan warna badge berdasarkan status
              if ($p->status === 'pending') {
                  $bg_color = 'bg-warning text-dark'; // Kuning (teks gelap agar terbaca)
              } elseif ($p->status === 'disetujui') {
                  $bg_color = 'bg-success'; // Hijau
              } elseif ($p->status === 'ditolak') {
                  $bg_color = 'bg-danger'; // Merah
              } else {
                  $bg_color = 'bg-secondary'; // Default abu-abu jika kosong/error
              }
            ?>
            <span class="badge <?= $bg_color ?>"><?= ucfirst($p->status) ?></span>
          </td>
          <td class="text-center text-nowrap">
            <?php if ($p->status === 'pending'): ?>
                <a href="<?= base_url('admin/setujui/'.$p->id) ?>" class="btn btn-success btn-sm">✓ Setujui</a>
                <a href="<?= base_url('admin/tolak/'.$p->id) ?>"   class="btn btn-warning btn-sm text-dark">✗ Tolak</a>
                
            <?php elseif ($p->status === 'disetujui'): ?>
                <a href="<?= base_url('admin/selesai_kunjungan/'.$p->id) ?>" class="btn btn-primary btn-sm me-1" onclick="return confirm('Selesaikan kunjungan dan kirim notifikasi WhatsApp ke pasien?')"><i class="fas fa-check-double"></i> Selesai</a>
                
                <a href="<?= base_url('admin/edit_pendaftaran/'.$p->id) ?>" class="btn btn-info btn-sm text-white me-1"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('admin/hapus/'.$p->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i></a>
                
            <?php else: ?>
                <span class="badge bg-secondary"><?= ucfirst($p->status) ?></span>
            <?php endif; ?>
        </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $this->load->view('template/footer'); ?>