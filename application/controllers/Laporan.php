<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property Mutasi_model $Mutasi_model
 */
class Laporan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model('Mutasi_model');
    }

    public function index() {
        $tanggal_awal  = $this->input->get('tanggal_awal', TRUE) ?: date('Y-m-01');
        $tanggal_akhir = $this->input->get('tanggal_akhir', TRUE) ?: date('Y-m-d');
        $jenis         = $this->input->get('jenis', TRUE) ?: 'semua';

        $laporan = $this->Mutasi_model->get_filtered($tanggal_awal, $tanggal_akhir, $jenis);

        $total_masuk  = 0;
        $total_keluar = 0;
        foreach ($laporan as $row) {
            if ($row['jenis'] === 'masuk') {
                $total_masuk++;
            } else {
                $total_keluar++;
            }
        }

        $data['title']         = 'Laporan Stok Operasional';
        $data['menus']         = get_user_menus();
        $data['tanggal_awal']  = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['jenis']         = $jenis;
        $data['laporan']       = $laporan;
        $data['total_masuk']   = $total_masuk;
        $data['total_keluar']  = $total_keluar;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('templates/footer');
    }
}
