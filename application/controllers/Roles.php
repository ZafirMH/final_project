<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Role_model $Role_model
 */
class Roles extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model('Role_model');
    }

    public function index($edit_id = NULL) {
        $data['title']     = 'Manajemen Role';
        $data['menus']     = get_user_menus();
        $data['roles']     = $this->Role_model->get_all();
        $data['edit_role'] = $edit_id ? $this->Role_model->get_by_id($edit_id) : NULL;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/index', $data);
        $this->load->view('templates/footer');
    }

    public function store() {
        $name = trim($this->input->post('role_name', TRUE));
        if ($name) {
            $this->Role_model->insert(['role_name' => $name]);
            $this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
        }
        redirect('roles');
    }

    /** @param int|string $id */
    public function update($id) {
        $name = trim($this->input->post('role_name', TRUE));
        if ($name) {
            $this->Role_model->update($id, ['role_name' => $name]);
            $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        }
        redirect('roles');
    }

    /** @param int|string $id */
    public function delete($id) {
        if ((int) $id === 1) {
            $this->session->set_flashdata('error', 'Role Administrator tidak dapat dihapus.');
            redirect('roles');
        }

        if ($this->Role_model->count_users_by_role($id) > 0) {
            $this->session->set_flashdata('error', 'Role masih digunakan oleh user, tidak dapat dihapus.');
            redirect('roles');
        }

        $this->Role_model->delete($id);
        $this->session->set_flashdata('success', 'Role berhasil dihapus.');
        redirect('roles');
    }

    /** @param int|string $role_id */
    public function access($role_id) {
        $role = $this->Role_model->get_by_id($role_id);
        if (!$role) {
            redirect('roles');
        }

        $data['title']     = 'Atur Hak Akses Role';
        $data['menus']     = get_user_menus();
        $data['role']      = $role;
        $data['all_menus'] = $this->Role_model->get_menus();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/access', $data);
        $this->load->view('templates/footer');
    }

    /** @param int|string $role_id @param int|string $menu_id */
    public function toggle($role_id, $menu_id) {
        $this->Role_model->toggle_access($role_id, $menu_id);
        redirect('roles/access/' . $role_id);
    }
}
