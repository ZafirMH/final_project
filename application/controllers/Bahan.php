<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Bahan_model $Bahan_model
 * @property Supplier_model $Supplier_model
 */
class Bahan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model(['Bahan_model', 'Supplier_model']);
    }

    public function index() {
        $data['title'] = 'Master Bahan Baku';
        $data['menus'] = get_user_menus();
        $data['bahan'] = $this->Bahan_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('bahan/index', $data);
        $this->load->view('templates/footer');
    }

    public function create() {
        $data['title']     = 'Tambah Bahan Baku';
        $data['menus']     = get_user_menus();
        $data['suppliers'] = $this->Supplier_model->get_all();
        $data['item']      = NULL;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('bahan/form', $data);
        $this->load->view('templates/footer');
    }

    public function store() {
        $this->form_validation->set_rules('kode_bahan', 'Kode Bahan', 'required');
        $this->form_validation->set_rules('nama_bahan', 'Nama Bahan', 'required');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('stok', 'Stok Awal', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stok_minimum', 'Stok Minimum', 'required|integer|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            return $this->create();
        }

        $supplier_id = $this->input->post('supplier_id', TRUE);
        $this->Bahan_model->insert([
            'kode_bahan'   => $this->input->post('kode_bahan', TRUE),
            'nama_bahan'   => $this->input->post('nama_bahan', TRUE),
            'supplier_id'  => $supplier_id ? $supplier_id : NULL,
            'satuan'       => $this->input->post('satuan', TRUE),
            'stok'         => (int) $this->input->post('stok', TRUE),
            'stok_minimum' => (int) $this->input->post('stok_minimum', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Data bahan baku berhasil ditambahkan.');
        redirect('bahan');
    }

    /** @param int|string $id */
    public function edit($id) {
        $item = $this->Bahan_model->get_by_id($id);
        if (!$item) {
            redirect('bahan');
        }

        $data['title']     = 'Edit Bahan Baku';
        $data['menus']     = get_user_menus();
        $data['suppliers'] = $this->Supplier_model->get_all();
        $data['item']      = $item;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('bahan/form', $data);
        $this->load->view('templates/footer');
    }

    /** @param int|string $id */
    public function update($id) {
        $this->form_validation->set_rules('kode_bahan', 'Kode Bahan', 'required');
        $this->form_validation->set_rules('nama_bahan', 'Nama Bahan', 'required');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stok_minimum', 'Stok Minimum', 'required|integer|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            return $this->edit($id);
        }

        $supplier_id = $this->input->post('supplier_id', TRUE);
        $this->Bahan_model->update($id, [
            'kode_bahan'   => $this->input->post('kode_bahan', TRUE),
            'nama_bahan'   => $this->input->post('nama_bahan', TRUE),
            'supplier_id'  => $supplier_id ? $supplier_id : NULL,
            'satuan'       => $this->input->post('satuan', TRUE),
            'stok'         => (int) $this->input->post('stok', TRUE),
            'stok_minimum' => (int) $this->input->post('stok_minimum', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Data bahan baku berhasil diperbarui.');
        redirect('bahan');
    }

    /** @param int|string $id */
    public function delete($id) {
        $this->Bahan_model->delete($id);
        $this->session->set_flashdata('success', 'Data bahan baku berhasil dihapus.');
        redirect('bahan');
    }
}
