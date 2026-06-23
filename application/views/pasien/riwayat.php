<?php $this->load->view('template/header'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0">Riwayat Kunjungan Medis</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped m-0">
                <thead class="table-dark">
                    <tr class="align-middle text-nowrap">
                        <th class="text-center" width="5%">No</th>
                        <th>Tanggal Berobat</th>
                        <th>Jam</th>
                        <th>Dokter Tujuan</th>
                        <th>Keluhan</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($riwayat)): ?>
                        <?php $no = 1; foreach($riwayat as $r): ?>
                        <tr>
                            <td class="text-center align-middle"><?= $no++ ?></td>
                            <td class="align-middle fw-semibold"><?= date('d/m/Y', strtotime($r->tgl_kunjungan)) ?></td>
                            <td class="align-middle"><?= $r->jam_kunjungan ?></td>
                            <td class="align-middle"><?= $r->nama_dokter ?></td>
                            
                            <td class="align-middle" style="white-space: normal; word-break: break-word; min-width: 250px;">
                                <?= $r->keluhan ?>
                            </td>
                            
                            <td class="text-center align-middle">
                                <?php if($r->status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif($r->status == 'disetujui'): ?>
                                    <span class="badge bg-success">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-notes-medical fa-3x mb-3 text-light"></i><br>
                                Anda belum memiliki riwayat kunjungan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>