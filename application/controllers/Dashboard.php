<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Bahan_model $Bahan_model
 * @property Mutasi_model $Mutasi_model
 */
class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        check_access();
        $this->load->model(['Bahan_model', 'Mutasi_model']);
    }

    public function index() {
        $data['title']              = 'Dashboard Operasional';
        $data['menus']              = get_user_menus();
        $data['total_bahan']        = $this->Bahan_model->count_all();
        $data['stok_menipis_count'] = $this->Bahan_model->count_stok_menipis();
        $data['masuk_hari_ini']     = $this->Mutasi_model->count_today_by_jenis('masuk');
        $data['keluar_hari_ini']    = $this->Mutasi_model->count_today_by_jenis('keluar');
        $data['bahan_menipis']      = $this->Bahan_model->get_stok_menipis();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
