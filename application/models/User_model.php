<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    public function get_all() {
        return $this->db->select('u.*, r.role_name')
            ->from('users u')
            ->join('roles r', 'u.role_id = r.id', 'left')
            ->order_by('u.id', 'DESC')
            ->get()->result_array();
    }

    /** @param int|string $id */
    public function get_by_id($id) {
        return $this->db->select('u.*, r.role_name')
            ->from('users u')
            ->join('roles r', 'u.role_id = r.id', 'left')
            ->where('u.id', $id)
            ->get()->row_array();
    }

    /** @param array $data */
    public function insert($data) {
        return $this->db->insert('users', $data);
    }

    /** @param int|string $id @param array $data */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update('users', $data);
    }

    /** @param int|string $id */
    public function delete($id) {
        return $this->db->delete('users', ['id' => $id]);
    }
}
