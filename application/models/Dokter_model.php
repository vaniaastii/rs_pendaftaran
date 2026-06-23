<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter_model extends CI_Model {

    public function get_all() {
        return $this->db->get('dokter')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('dokter', ['id' => $id])->row();
    }
}