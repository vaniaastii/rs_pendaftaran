<?php $this->load->view('template/header'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0">Data Dokter</h4>
    <a href="<?= base_url('admin/tambah_dokter') ?>" class="btn btn-primary shadow-sm"><i class="fas fa-plus"></i> Tambah Dokter</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped m-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Nama Dokter</th>
                        <th>Spesialisasi</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($dokter)): ?>
                        <?php $no = 1; foreach($dokter as $d): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="fw-bold"><?= $d->nama ?></td>
                            <td><?= $d->spesialisasi ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/edit_dokter/'.$d->id) ?>" class="btn btn-info btn-sm text-white"><i class="fas fa-edit"></i> Edit</a>
                                
                                <a href="<?= base_url('admin/hapus_dokter/'.$d->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data dokter ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4">Belum ada data dokter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>