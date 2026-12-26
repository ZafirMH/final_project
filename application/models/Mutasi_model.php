<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mutasi_model extends CI_Model {
    public function get_all() {
        return $this->db->select('m.*, b.kode_bahan, b.nama_bahan, b.satuan, u.name AS nama_petugas')
            ->from('mutasi_stok m')
            ->join('bahan_baku b', 'm.bahan_id = b.id', 'left')
            ->join('users u', 'm.user_id = u.id', 'left')
            ->order_by('m.tanggal', 'DESC')
            ->order_by('m.id', 'DESC')
            ->get()->result_array();
    }

    /** @param string $tanggal_awal @param string $tanggal_akhir @param string $jenis */
    public function get_filtered($tanggal_awal, $tanggal_akhir, $jenis = 'semua') {
        $this->db->select('m.*, b.kode_bahan, b.nama_bahan, b.satuan, u.name AS nama_petugas')
            ->from('mutasi_stok m')
            ->join('bahan_baku b', 'm.bahan_id = b.id', 'left')
            ->join('users u', 'm.user_id = u.id', 'left');

        if (!empty($tanggal_awal)) {
            $this->db->where('m.tanggal >=', $tanggal_awal);
        }
        if (!empty($tanggal_akhir)) {
            $this->db->where('m.tanggal <=', $tanggal_akhir);
        }
        if ($jenis === 'masuk' || $jenis === 'keluar') {
            $this->db->where('m.jenis', $jenis);
        }

        return $this->db->order_by('m.tanggal', 'DESC')
            ->order_by('m.id', 'DESC')
            ->get()->result_array();
    }

    /** @param string $jenis */
    public function count_today_by_jenis($jenis) {
        return $this->db->where('jenis', $jenis)
            ->where('tanggal', date('Y-m-d'))
            ->count_all_results('mutasi_stok');
    }

    /** @param array $data */
    public function insert($data) {
        return $this->db->insert('mutasi_stok', $data);
    }
}
