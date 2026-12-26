<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {
    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get('supplier')->result_array();
    }

    /** @param int|string $id */
    public function get_by_id($id) {
        return $this->db->get_where('supplier', ['id' => $id])->row_array();
    }

    /** @param array $data */
    public function insert($data) {
        return $this->db->insert('supplier', $data);
    }

    /** @param int|string $id @param array $data */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update('supplier', $data);
    }

    /** @param int|string $id */
    public function delete($id) {
        return $this->db->delete('supplier', ['id' => $id]);
    }
}
