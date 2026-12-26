<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property Mutasi_model $Mutasi_model
 * @property Bahan_model $Bahan_model
 */
class Mutasi extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model(['Mutasi_model', 'Bahan_model']);
    }

    public function index() {
        $data['title']  = 'Transaksi Mutasi Stok';
        $data['menus']  = get_user_menus();
        $data['bahan']  = $this->Bahan_model->get_all();
        $data['mutasi'] = $this->Mutasi_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('mutasi/index', $data);
        $this->load->view('templates/footer');
    }

    public function store() {
        $this->form_validation->set_rules('bahan_id', 'Bahan Baku', 'required|integer');
        $this->form_validation->set_rules('jenis', 'Jenis Transaksi', 'required|in_list[masuk,keluar]');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            redirect('mutasi');
        }

        $bahan_id   = (int) $this->input->post('bahan_id', TRUE);
        $jenis      = $this->input->post('jenis', TRUE);
        $jumlah     = (int) $this->input->post('jumlah', TRUE);
        $tanggal    = $this->input->post('tanggal', TRUE);
        $keterangan = trim($this->input->post('keterangan', TRUE));

        $bahan = $this->Bahan_model->get_by_id($bahan_id);
        if (!$bahan) {
            $this->session->set_flashdata('error', 'Bahan baku tidak ditemukan.');
            redirect('mutasi');
        }

        $stok_saat_ini = (int) $bahan['stok'];

        if ($jenis === 'keluar') {
            if ($jumlah > $stok_saat_ini) {
                $this->session->set_flashdata(
                    'error',
                    'Gagal! Jumlah keluar (' . number_format($jumlah) . ' ' . $bahan['satuan'] . ') melebihi stok tersedia (' . number_format($stok_saat_ini) . ' ' . $bahan['satuan'] . ').'
                );
                redirect('mutasi');
            }
            $stok_baru = $stok_saat_ini - $jumlah;
        } else {
            $stok_baru = $stok_saat_ini + $jumlah;
        }

        $this->db->trans_start();
        $this->Mutasi_model->insert([
            'bahan_id'   => $bahan_id,
            'user_id'    => $this->session->userdata('user_id'),
            'jenis'      => $jenis,
            'jumlah'     => $jumlah,
            'tanggal'    => $tanggal,
            'keterangan' => $keterangan
        ]);
        $this->Bahan_model->update_stok($bahan_id, $stok_baru);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan transaksi.');
        } else {
            $label = ($jenis === 'masuk') ? 'Stok masuk' : 'Stok keluar';
            $this->session->set_flashdata('success', $label . ' berhasil dicatat. Stok terbaru ' . $bahan['nama_bahan'] . ': ' . number_format($stok_baru) . ' ' . $bahan['satuan'] . '.');
        }

        redirect('mutasi');
    }
}
