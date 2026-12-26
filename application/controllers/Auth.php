<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_URI $uri
 * @property CI_DB_query_builder $db
 * @property Auth_model $Auth_model
 */
class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index() {
        if ($this->session->userdata('email')) {
            redirect('dashboard');
        }
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $this->_login();
        }
    }

    private function _login() {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password');
        $user     = $this->Auth_model->get_user($email);

        if ($user && password_verify($password, $user['password'])) {
            if ((int) $user['is_active'] === 0) {
                $this->session->set_flashdata('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
                redirect('auth');
            }

            $this->session->set_userdata([
                'user_id'   => $user['id'],
                'name'      => $user['name'],
                'email'     => $user['email'],
                'role_id'   => $user['role_id'],
                'role_name' => $user['role_name']
            ]);
            redirect('dashboard');
        }

        $this->session->set_flashdata('error', 'Email atau password salah!');
        redirect('auth');
    }

    public function seed() {
        $accounts = [
            ['name' => 'Administrator', 'email' => 'admin@mail.com', 'password' => password_hash('admin123', PASSWORD_BCRYPT), 'role_id' => 1, 'is_active' => 1],
            ['name' => 'Budi Santoso', 'email' => 'kepala@mail.com', 'password' => password_hash('kepala123', PASSWORD_BCRYPT), 'role_id' => 2, 'is_active' => 1],
            ['name' => 'Andi Barista', 'email' => 'barista@mail.com', 'password' => password_hash('barista123', PASSWORD_BCRYPT), 'role_id' => 3, 'is_active' => 1],
        ];
        $inserted = 0;
        foreach ($accounts as $acc) {
            $exists = $this->db->get_where('users', ['email' => $acc['email']])->num_rows();
            if ($exists < 1) {
                $this->db->insert('users', $acc);
                $inserted++;
            }
        }
        echo $inserted > 0 ? 'Akun demo berhasil dibuat!' : 'Akun demo sudah tersedia di database.';
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function blocked() {
        show_error('Anda tidak memiliki izin akses untuk halaman ini.', 403, '403 - Akses Ditolak');
    }
}
