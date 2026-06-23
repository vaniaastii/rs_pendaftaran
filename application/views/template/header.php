<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RS Harapan Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* KUNCI LAYOUT DIAM */
        body {
            display: flex;
            height: 100vh; 
            overflow: hidden; 
            background-color: #f4f6f9;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Desain Sidebar */
        .sidebar {
            width: 260px;
            background-color: #2c3e50; 
            color: #fff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            z-index: 10; /* Pastikan bayangannya menutupi area lain */
        }
        
        .sidebar-brand {
            padding: 20px;
            text-align: center;
            font-size: 1.3rem;
            font-weight: bold;
            background-color: #1a252f;
            letter-spacing: 1px;
        }

        .sidebar-brand i {
            color: #3498db;
            margin-right: 8px;
        }

        /* Area Menu Sidebar */
        .sidebar-menu {
            overflow-y: auto;
            flex-grow: 1;
            padding-top: 10px;
        }

        .sidebar-menu::-webkit-scrollbar { width: 5px; }
        .sidebar-menu::-webkit-scrollbar-track { background: #2c3e50; }
        .sidebar-menu::-webkit-scrollbar-thumb { background: #4a5a6a; border-radius: 10px; }

        .menu-label {
            font-size: 0.75rem;
            color: #8c98a4;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 15px 20px 5px;
        }

        .sidebar .nav-link {
            color: #c2c7d0;
            padding: 10px 20px;
            margin: 4px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #3498db;
            color: #fff;
        }

        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        /* Kanan: Pembungkus Topbar & Konten */
        .main-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background-color: #f4f6f9;
        }

        /* Desain Topbar (Header Atas) */
        .topbar {
            background-color: #ffffff;
            padding: 12px 30px;
            display: flex;
            justify-content: flex-end; /* Dorong isi ke kanan */
            align-items: center;
            flex-shrink: 0;
        }

        /* Area Konten Utama yang bisa di-scroll */
        .content-body {
            padding: 30px;
            overflow-y: auto; 
            flex-grow: 1;
        }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="sidebar-brand">
            <i class="fas fa-hospital-user"></i> Suci Paramita
        </div>

        <div class="sidebar-menu">
            <ul class="nav flex-column mb-4">
                <?php $role = $this->session->userdata('role'); ?>
                
                <?php if ($role === 'admin'): ?>
                    <div class="menu-label">Menu Utama</div>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/dashboard') ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/tambah_pendaftaran') ?>"><i class="fas fa-user-plus"></i> Tambah Pendaftaran</a>
                    </li>

                    <div class="menu-label">Data Master</div>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/data_dokter') ?>"><i class="fas fa-user-md"></i> Data Dokter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/data_pasien') ?>"><i class="fas fa-users"></i> Data Pasien</a>
                    </li>

                    <div class="menu-label">Laporan</div>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/export_csv') ?>"><i class="fas fa-file-excel"></i> Rekap Data (CSV)</a>
                    </li>

                <?php elseif ($role === 'pasien'): ?>
                    <div class="menu-label">Layanan Medis</div>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('pasien/dashboard') ?>"><i class="fas fa-home"></i> Beranda Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('pasien/daftar') ?>"><i class="fas fa-notes-medical"></i> Daftar Berobat</a>
                    </li>
                    
                    <div class="menu-label">Rekam Medis</div>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('pasien/riwayat') ?>"><i class="fas fa-history"></i> Riwayat Kunjungan</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="main-wrapper">
        
        <div class="topbar shadow-sm">
            <div class="d-flex align-items-center me-4 border-end pe-4">
                <div class="text-end me-3">
                    <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= $this->session->userdata('nama'); ?></div>
                    <div class="text-muted" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase;"><?= $role; ?></div>
                </div>
                <i class="fas fa-user-circle fa-2x text-primary"></i>
            </div>
            
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm fw-bold" onclick="return confirm('Yakin ingin keluar dari sistem?')">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
        <div class="content-body">