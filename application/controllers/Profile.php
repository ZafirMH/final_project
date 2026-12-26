<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Session $session
 * @property User_model $User_model
 */
class Profile extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model('User_model');
    }

    public function index() {
        $data['title'] = 'Profil Saya';
        $data['menus'] = get_user_menus();
        $data['user']  = $this->User_model->get_by_id($this->session->userdata('user_id'));

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }

    public function change_password() {
        $this->form_validation->set_rules('old_password', 'Password Lama', 'required');
        $this->form_validation->set_rules('new_password', 'Password Baru', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[new_password]');

        if ($this->form_validation->run() == FALSE) {
            return $this->index();
        }

        $user_id = $this->session->userdata('user_id');
        $user    = $this->User_model->get_by_id($user_id);

        if (!password_verify($this->input->post('old_password'), $user['password'])) {
            $this->session->set_flashdata('error', 'Password lama tidak sesuai.');
            redirect('profile');
        }

        $this->User_model->update($user_id, [
            'password' => password_hash($this->input->post('new_password'), PASSWORD_BCRYPT)
        ]);
        $this->session->set_flashdata('success', 'Kata sandi berhasil diperbarui.');
        redirect('profile');
    }
}
