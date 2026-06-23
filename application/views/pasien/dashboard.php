<?php $this->load->view('template/header'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Beranda Pasien</h4>
  <a href="<?= base_url('pasien/daftar') ?>" class="btn btn-primary shadow-sm"><i class="fas fa-plus"></i> Daftar Berobat</a>
</div>

<div class="alert alert-success shadow-sm border-0 mb-4" role="alert">
  <h5 class="alert-heading fw-bold">👋 Halo, <?= $this->session->userdata('nama'); ?>!</h5>
  <p class="mb-0">Selamat datang di layanan pendaftaran mandiri <strong>Rumah Sakit Suci Paramita</strong>. Kami selalu mengutamakan kesehatan dan kenyamanan Anda. Silakan gunakan sistem ini untuk mendaftarkan jadwal kunjungan Anda ke dokter tanpa perlu repot antre berlama-lama di lokasi.</p>
</div>

<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">Riwayat Pendaftaran Saya</div>
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Dokter</th>
          <th>Keluhan</th>
          <th>Tgl Kunjungan</th>
          <th>Jam</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pendaftaran)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pendaftaran</td></tr>
        <?php else: ?>
          <?php $no = 1; foreach ($pendaftaran as $p): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $p->nama_dokter ?><br><small class="text-muted"><?= $p->spesialisasi ?></small></td>
            <td style="white-space: normal; word-break: break-word; min-width: 250px;"><?= $p->keluhan ?></td>
            <td><?= date('d/m/Y', strtotime($p->tgl_kunjungan)) ?></td>
            <td><?= $p->jam_kunjungan ?></td>
            <td>
            <?php 
              // Logika untuk menentukan warna badge berdasarkan status
              if ($p->status === 'pending') {
                  $warna = 'bg-warning text-dark'; // Kuning dengan teks gelap
              } elseif ($p->status === 'disetujui') {
                  $warna = 'bg-success'; // Hijau
              } elseif ($p->status === 'ditolak') {
                  $warna = 'bg-danger'; // Merah
              } else {
                  $warna = 'bg-secondary'; // Abu-abu (jika status tidak diketahui)
              }
            ?>
            <span class="badge <?= $warna ?>"><?= ucfirst($p->status) ?></span>
          </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $this->load->view('template/footer'); ?>