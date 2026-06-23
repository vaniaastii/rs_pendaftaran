<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pendaftaran</title>
    <style>
        /* CSS Dasar untuk merapikan tabel saat dicetak */
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
        
        /* CSS Khusus Print (menyembunyikan tombol saat kertas dicetak) */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Rumah Sakit Suci Paramita</h2>
        <h3>Laporan Data Pendaftaran Pasien</h3>
        <p>Tanggal Cetak: <?= date('d/m/Y H:i') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="20%">Nama Pasien</th>
                <th width="20%">Dokter Tujuan</th>
                <th width="15%">Tgl Kunjungan</th>
                <th width="25%">Keluhan</th>
                <th class="text-center" width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($pendaftaran as $p): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $p->nama_pasien ?></td>
                <td><?= $p->nama_dokter ?></td>
                <td><?= date('d/m/Y', strtotime($p->tgl_kunjungan)) ?> <?= date('H:i', strtotime($p->jam_kunjungan)) ?></td>
                <td><?= $p->keluhan ?></td>
                <td class="text-center"><?= ucfirst($p->status) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Sekarang</button>
    </div>

    <script>
        window.print();
    </script>

</body>
</html>