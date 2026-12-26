<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Supplier_model $Supplier_model
 */
class Suppliers extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model('Supplier_model');
    }

    public function index() {
        $data['title']     = 'Data Supplier';
        $data['menus']     = get_user_menus();
        $data['suppliers'] = $this->Supplier_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('suppliers/index', $data);
        $this->load->view('templates/footer');
    }

    public function create() {
        $data['title']    = 'Tambah Supplier';
        $data['menus']    = get_user_menus();
        $data['supplier'] = NULL;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('suppliers/form', $data);
        $this->load->view('templates/footer');
    }

    public function store() {
        $this->form_validation->set_rules('nama_supplier', 'Nama Supplier', 'required');

        if ($this->form_validation->run() == FALSE) {
            return $this->create();
        }

        $this->Supplier_model->insert([
            'nama_supplier' => $this->input->post('nama_supplier', TRUE),
            'telepon'       => $this->input->post('telepon', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Data supplier berhasil ditambahkan.');
        redirect('suppliers');
    }

    /** @param int|string $id */
    public function edit($id) {
        $supplier = $this->Supplier_model->get_by_id($id);
        if (!$supplier) {
            redirect('suppliers');
        }

        $data['title']    = 'Edit Supplier';
        $data['menus']    = get_user_menus();
        $data['supplier'] = $supplier;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('suppliers/form', $data);
        $this->load->view('templates/footer');
    }

    /** @param int|string $id */
    public function update($id) {
        $this->form_validation->set_rules('nama_supplier', 'Nama Supplier', 'required');

        if ($this->form_validation->run() == FALSE) {
            return $this->edit($id);
        }

        $this->Supplier_model->update($id, [
            'nama_supplier' => $this->input->post('nama_supplier', TRUE),
            'telepon'       => $this->input->post('telepon', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Data supplier berhasil diperbarui.');
        redirect('suppliers');
    }

    /** @param int|string $id */
    public function delete($id) {
        $this->Supplier_model->delete($id);
        $this->session->set_flashdata('success', 'Data supplier berhasil dihapus.');
        redirect('suppliers');
    }
}
