<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model {

    // Pasien: daftar baru
    public function tambah($data) {
        return $this->db->insert('pendaftaran', $data);
    }

    // Pasien: lihat pendaftaran milik sendiri
    public function get_by_user($user_id) {
        $this->db->select('pendaftaran.*, dokter.nama AS nama_dokter, dokter.spesialisasi');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id = pendaftaran.dokter_id');
        $this->db->where('pendaftaran.user_id', $user_id);
        $this->db->order_by('pendaftaran.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Admin: semua pendaftaran
    public function get_all() {
        // Hapus 'users.nama AS nama_pasien' karena pendaftaran.* sudah membawa nama_pasien yang benar
        $this->db->select('pendaftaran.*, dokter.nama AS nama_dokter');
        $this->db->from('pendaftaran');
        // Hapus join ke tabel users, cukup join ke dokter saja
        $this->db->join('dokter', 'dokter.id = pendaftaran.dokter_id');
        $this->db->order_by('pendaftaran.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Admin: ubah status
    public function update_status($id, $status) {
        return $this->db->update('pendaftaran', ['status' => $status], ['id' => $id]);
    }

    // Tambahkan data baru
    public function insert_pendaftaran($data) {
        return $this->db->insert('pendaftaran', $data);
    }

    // Ambil data spesifik berdasarkan ID untuk di-edit
    public function get_pendaftaran_by_id($id) {
        return $this->db->get_where('pendaftaran', ['id' => $id])->row();
    }

    // Update data berdasarkan ID
    public function update_pendaftaran($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('pendaftaran', $data);
    }

    // Admin: hapus
    public function hapus($id) {
        return $this->db->delete('pendaftaran', ['id' => $id]);
    }

    // Statistik untuk laporan
    public function statistik() {
        return [
            'total'     => $this->db->count_all('pendaftaran'),
            'pending'   => $this->db->get_where('pendaftaran', ['status' => 'pending'])->num_rows(),
            'disetujui' => $this->db->get_where('pendaftaran', ['status' => 'disetujui'])->num_rows(),
            'ditolak'   => $this->db->get_where('pendaftaran', ['status' => 'ditolak'])->num_rows(),
        ];
    }
}