<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
    /** @param string $email */
    public function get_user($email) {
        return $this->db->select('u.*, r.role_name')
            ->from('users u')
            ->join('roles r', 'u.role_id = r.id', 'left')
            ->where('u.email', $email)
            ->get()->row_array();
    }

    public function get_roles() {
        return $this->db->get('roles')->result_array();
    }

    public function get_menus() {
        return $this->db->get('menus')->result_array();
    }

    /** @param int|string $role_id @param int|string $menu_id */
    public function toggle_access($role_id, $menu_id) {
        $data = ['role_id' => $role_id, 'menu_id' => $menu_id];
        $cek  = $this->db->get_where('role_access_menu', $data);
        if ($cek->num_rows() < 1) {
            $this->db->insert('role_access_menu', $data);
        } else {
            $this->db->delete('role_access_menu', $data);
        }
    }
}
