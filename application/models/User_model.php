<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($username, $password) {
        $this->db->where('username', $username);
        $this->db->where('password', MD5($password));
        $query = $this->db->get('users');
        return $query->row();
    }

    public function register($data) {
        $data['password'] = MD5($data['password']);
        return $this->db->insert('users', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }
}