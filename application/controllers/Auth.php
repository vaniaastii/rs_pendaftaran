<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        // Jika sudah login, redirect sesuai role
        if ($this->session->userdata('logged_in')) {
            $role = $this->session->userdata('role');
            redirect($role === 'admin' ? 'admin/dashboard' : 'pasien/dashboard');
        }
        $this->load->view('auth/login');
    }

    public function login_proses() {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $user = $this->User_model->login(
            $this->input->post('username'),
            $this->input->post('password')
        );

        if ($user) {
            $this->session->set_userdata([
                'logged_in' => TRUE,
                'user_id'   => $user->id,
                'nama'      => $user->nama,
                'role'      => $user->role,
            ]);
            redirect($user->role === 'admin' ? 'admin/dashboard' : 'pasien/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth');
        }
    }

    public function register() {
        $this->load->view('auth/register');
    }

    public function register_proses() {
        $this->form_validation->set_rules('nama',     'Nama',     'required|min_length[3]');
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[4]|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }

        $this->User_model->register([
            'nama'     => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'role'     => 'pasien',
        ]);

        $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
        redirect('auth');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}