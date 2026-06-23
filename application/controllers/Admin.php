<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
        $this->load->model(['Pendaftaran_model', 'Dokter_model', 'User_model']);
    }

    public function dashboard() {
        $data['statistik']   = $this->Pendaftaran_model->statistik();
        $data['pendaftaran'] = $this->Pendaftaran_model->get_all();
        $this->load->view('admin/dashboard', $data);
    }

    public function setujui($id) {
        $this->Pendaftaran_model->update_status($id, 'disetujui');
        $this->session->set_flashdata('success', 'Pendaftaran disetujui.');
        redirect('admin/dashboard');
    }

    public function tolak($id) {
        $this->Pendaftaran_model->update_status($id, 'ditolak');
        $this->session->set_flashdata('success', 'Pendaftaran ditolak.');
        redirect('admin/dashboard');
    }

    public function hapus($id) {
        $this->Pendaftaran_model->hapus($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('admin/dashboard');
    }

    // --- FITUR TAMBAH PENDAFTARAN (ADMIN) ---
    public function tambah_pendaftaran() {
        // Ambil data dokter dan user (pasien) untuk ditampilkan di dropdown form
        $data['dokter'] = $this->db->get('dokter')->result();
        $data['pasien'] = $this->db->get_where('users', ['role' => 'pasien'])->result();
        
        $this->load->view('admin/tambah_pendaftaran', $data);
    }

    public function tambah_pendaftaran_proses() {
        $data = [
            'user_id'       => $this->input->post('user_id'),
            'nama_pasien'   => $this->input->post('nama_pasien'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat'        => $this->input->post('alamat'),
            'no_telepon'    => $this->input->post('no_telepon'),
            'keluhan'       => $this->input->post('keluhan'),
            'dokter_id'     => $this->input->post('dokter_id'),
            'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
            'jam_kunjungan' => $this->input->post('jam_kunjungan'),
            'status'        => 'pending' // Default status
        ];
        
        $this->Pendaftaran_model->insert_pendaftaran($data);
        $this->session->set_flashdata('success', 'Data pendaftaran berhasil ditambahkan!');
        redirect('admin/dashboard');
    }

    // --- FITUR EDIT PENDAFTARAN ---
    public function edit_pendaftaran($id) {
        $data['pendaftaran'] = $this->Pendaftaran_model->get_pendaftaran_by_id($id);
        $data['dokter'] = $this->db->get('dokter')->result();
        
        $this->load->view('admin/edit_pendaftaran', $data);
    }

    public function edit_pendaftaran_proses() {
        $id = $this->input->post('id');
        
        $data = [
            'nama_pasien'   => $this->input->post('nama_pasien'),
            'keluhan'       => $this->input->post('keluhan'),
            'dokter_id'     => $this->input->post('dokter_id'),
            'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
            'jam_kunjungan' => $this->input->post('jam_kunjungan'),
            'status'        => $this->input->post('status')
        ];
        
        $this->Pendaftaran_model->update_pendaftaran($id, $data);
        $this->session->set_flashdata('success', 'Data pendaftaran berhasil diperbarui!');
        redirect('admin/dashboard');
    }

    // ==========================================
    // BAGIAN DATA MASTER
    // ==========================================

    // Menampilkan form tambah dokter
    public function tambah_dokter() {
        $this->load->view('admin/tambah_dokter');
    }

    // Memproses data inputan form ke database
    public function tambah_dokter_proses() {
        $data = [
            'nama'         => $this->input->post('nama'),
            'spesialisasi' => $this->input->post('spesialisasi')
        ];
        
        // Simpan ke tabel dokter
        $this->db->insert('dokter', $data);
        
        // Kembali ke halaman data dokter
        redirect('admin/data_dokter');
    }

    // ==========================================
    // FUNGSI HAPUS DATA MASTER
    // ==========================================

    public function hapus_dokter($id) {
        $this->db->where('id', $id);
        $this->db->delete('dokter');
        redirect('admin/data_dokter');
    }

    public function hapus_pasien($id) {
        // 1. Hapus dulu semua data pendaftaran yang terkait dengan pasien ini
        $this->db->where('user_id', $id);
        $this->db->delete('pendaftaran');

        // 2. Setelah riwayatnya bersih, baru hapus akun pasiennya dari tabel users
        $this->db->where('id', $id);
        $this->db->delete('users');

        // 3. Beri notifikasi (opsional) dan kembali ke halaman
        $this->session->set_flashdata('success', 'Akun pasien beserta riwayatnya berhasil dihapus.');
        redirect('admin/data_pasien');
    }
    // ==========================================
    // FUNGSI EDIT DATA MASTER
    // ==========================================

    // --- Edit Dokter ---
    public function edit_dokter($id) {
        $data['dokter'] = $this->db->get_where('dokter', ['id' => $id])->row();
        $this->load->view('admin/edit_dokter', $data);
    }

    public function edit_dokter_proses() {
        $id = $this->input->post('id');
        $data = [
            'nama'         => $this->input->post('nama'),
            'spesialisasi' => $this->input->post('spesialisasi')
        ];
        
        $this->db->where('id', $id);
        $this->db->update('dokter', $data);
        redirect('admin/data_dokter');
    }

    // --- Edit Pasien ---
    public function edit_pasien($id) {
        $data['pasien'] = $this->db->get_where('users', ['id' => $id])->row();
        $this->load->view('admin/edit_pasien', $data);
    }

    public function edit_pasien_proses() {
        $id = $this->input->post('id');
        $data = [
            'nama'     => $this->input->post('nama'),
            'username' => $this->input->post('username')
        ];
        
        $this->db->where('id', $id);
        $this->db->update('users', $data);
        redirect('admin/data_pasien');
    }

    public function data_dokter() {
        // Tarik data dari Dokter_model
        $data['dokter'] = $this->Dokter_model->get_all();
        
        // Tampilkan ke halaman data_dokter
        $this->load->view('admin/data_dokter', $data);
    }

    public function data_pasien() {
        // Ambil data pasien
        $data['pasien'] = $this->db->get_where('users', ['role' => 'pasien'])->result();
        
        // Tampilkan ke halaman view
        $this->load->view('admin/data_pasien', $data);
    }

    // --- FITUR CETAK MENGGUNAKAN WINDOW.PRINT() ---
    public function cetak_laporan() {
        // Ambil data dari database
        $data['pendaftaran'] = $this->Pendaftaran_model->get_all();
        
        // Load view khusus cetak (tanpa template header/sidebar bawaan)
        $this->load->view('admin/cetak_pendaftaran', $data);
    }

    // Export CSV
    public function export_csv() {
        $data = $this->Pendaftaran_model->get_all();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_pendaftaran.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['No', 'Nama Pasien', 'Dokter', 'Tgl Kunjungan', 'Keluhan', 'Status']);

        $no = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $no++,
                $row->nama_pasien,
                $row->nama_dokter,
                $row->tgl_kunjungan,
                $row->keluhan,
                $row->status,
            ]);
        }
        fclose($output);
        exit;
    }

    // ==========================================
    // FUNGSI SELESAI KUNJUNGAN & WHATSAPP API
    // ==========================================

    public function selesai_kunjungan($id) {
        // 1. Tarik data pendaftaran dan gabungkan dengan nama dokter
        $this->db->select('pendaftaran.*, dokter.nama as nama_dokter');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id = pendaftaran.dokter_id', 'left');
        $this->db->where('pendaftaran.id', $id);
        
        $d = $this->db->get()->row();

        // Jika data tidak ditemukan
        if(!$d){
            show_404();
        }

        // 2. Ubah status pendaftaran menjadi 'selesai' di database
        $this->db->where('id', $id);
        $this->db->update('pendaftaran', ['status' => 'selesai']);

        // 3. Siapkan isi pesan WhatsApp
        $pesan = "🏥 *Halo, Bpk/Ibu ".$d->nama_pasien."*\n\n";
        $pesan .= "Kunjungan medis Anda di *RS Harapan Sehat* hari ini bersama *".$d->nama_dokter."* telah selesai.\n\n";
        $pesan .= "Kami harap kondisi Anda segera membaik! 🌟\n";
        $pesan .= "Jangan lupa untuk beristirahat yang cukup dan meminum obat sesuai dengan resep yang diberikan.\n\n";
        $pesan .= "Salam sehat,\n*RS Harapan Sehat*";

        // 4. Kirim pesan WA menggunakan nomor dari pendaftaran
        // Pastikan format nomor yang diinput pasien valid (misal: 0812... atau 62812...)
        $this->kirim_wa($d->no_telepon, $pesan);

        // 5. Beri notifikasi sukses dan kembalikan ke dashboard
        $this->session->set_flashdata('success', 'Kunjungan diselesaikan dan Notifikasi WA berhasil dikirim!');
        redirect('admin/dashboard');
    }

    // Fungsi Private (hanya bisa dipanggil dari dalam Controller Admin)
    private function kirim_wa($target, $message) {
        // Masukkan Token Fonnte kamu di sini
        $token = "GsuLRuusjyfnq7nauiau";

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => $message,
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: '.$token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }
}