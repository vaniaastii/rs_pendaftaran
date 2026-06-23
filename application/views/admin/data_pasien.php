<?php $this->load->view('template/header'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0">Data Pasien</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped m-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Nama Pasien</th>
                        <th>Username</th>
                        <th>Role Akses</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($pasien)): ?>
                        <?php $no = 1; foreach($pasien as $p): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="fw-bold"><?= $p->nama ?></td>
                            <td><?= $p->username ?></td>
                            <td><span class="badge bg-success"><?= ucfirst($p->role) ?></span></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/edit_pasien/'.$p->id) ?>" class="btn btn-info btn-sm text-white"><i class="fas fa-edit"></i> Edit</a>
                                
                                <a href="<?= base_url('admin/hapus_pasien/'.$p->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus akun pasien ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3 text-light"></i><br>
                                Belum ada akun pasien yang terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>