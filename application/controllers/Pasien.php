<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek login & role
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'pasien') {
            redirect('auth');
        }
        $this->load->model(['Pendaftaran_model', 'Dokter_model']);
    }

    public function dashboard() {
        $data['pendaftaran'] = $this->Pendaftaran_model->get_by_user(
            $this->session->userdata('user_id')
        );
        $this->load->view('pasien/dashboard', $data);
    }

    public function daftar() {
        $data['dokter'] = $this->Dokter_model->get_all();
        $this->load->view('pasien/daftar', $data);
    }

    public function daftar_proses() {
        // Validasi form
        $this->form_validation->set_rules('nama_pasien',   'Nama',          'required');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat',        'Alamat',        'required');
        $this->form_validation->set_rules('no_telepon',    'No. Telepon',   'required|numeric|min_length[10]');
        $this->form_validation->set_rules('keluhan',       'Keluhan',       'required|min_length[10]');
        $this->form_validation->set_rules('dokter_id',     'Dokter',        'required');
        $this->form_validation->set_rules('tgl_kunjungan', 'Tgl Kunjungan', 'required');
        $this->form_validation->set_rules('jam_kunjungan', 'Jam Kunjungan', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['dokter'] = $this->Dokter_model->get_all();
            $this->load->view('pasien/daftar', $data);
            return;
        }

        $this->Pendaftaran_model->tambah([
            'user_id'       => $this->session->userdata('user_id'),
            'nama_pasien'   => $this->input->post('nama_pasien'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat'        => $this->input->post('alamat'),
            'no_telepon'    => $this->input->post('no_telepon'),
            'keluhan'       => $this->input->post('keluhan'),
            'dokter_id'     => $this->input->post('dokter_id'),
            'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
            'jam_kunjungan' => $this->input->post('jam_kunjungan'),
            'status'        => 'pending',
        ]);

        $this->session->set_flashdata('success', 'Pendaftaran berhasil! Menunggu konfirmasi admin.');
        redirect('pasien/dashboard');
    }

    // ==========================================
    // FUNGSI RIWAYAT KUNJUNGAN
    // ==========================================
    public function riwayat() {
        // Ambil ID pasien yang sedang login saat ini
        $user_id = $this->session->userdata('id');

        // Tarik data pendaftaran khusus untuk pasien ini saja, gabungkan (join) dengan tabel dokter
        $this->db->select('pendaftaran.*, dokter.nama as nama_dokter');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id = pendaftaran.dokter_id', 'left');
        $this->db->where('pendaftaran.user_id', $user_id);
        $this->db->order_by('pendaftaran.tgl_kunjungan', 'DESC'); // Urutkan dari yang terbaru
        
        $data['riwayat'] = $this->db->get()->result();

        // Tampilkan ke halaman riwayat
        $this->load->view('pasien/riwayat', $data);
    }
}