<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bahan_model extends CI_Model {
    public function get_all() {
        return $this->db->select('b.*, s.nama_supplier')
            ->from('bahan_baku b')
            ->join('supplier s', 'b.supplier_id = s.id', 'left')
            ->order_by('b.id', 'DESC')
            ->get()->result_array();
    }

    /** @param int|string $id */
    public function get_by_id($id) {
        return $this->db->get_where('bahan_baku', ['id' => $id])->row_array();
    }

    public function get_stok_menipis() {
        return $this->db->select('b.*, s.nama_supplier')
            ->from('bahan_baku b')
            ->join('supplier s', 'b.supplier_id = s.id', 'left')
            ->where('b.stok <= b.stok_minimum', NULL, FALSE)
            ->order_by('b.stok', 'ASC')
            ->get()->result_array();
    }

    public function count_all() {
        return $this->db->count_all('bahan_baku');
    }

    public function count_stok_menipis() {
        return $this->db->where('stok <= stok_minimum', NULL, FALSE)
            ->count_all_results('bahan_baku');
    }

    /** @param array $data */
    public function insert($data) {
        return $this->db->insert('bahan_baku', $data);
    }

    /** @param int|string $id @param array $data */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update('bahan_baku', $data);
    }

    /** @param int|string $id @param int $stok_baru */
    public function update_stok($id, $stok_baru) {
        return $this->db->where('id', $id)->update('bahan_baku', ['stok' => $stok_baru]);
    }

    /** @param int|string $id */
    public function delete($id) {
        return $this->db->delete('bahan_baku', ['id' => $id]);
    }
}
