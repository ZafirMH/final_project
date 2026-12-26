<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function check_access() {
    /** @var Auth $ci */
    $ci = get_instance();
    if (!$ci->session->userdata('email')) {
        redirect('auth');
    }

    $role_id = $ci->session->userdata('role_id');
    $url     = strtolower($ci->uri->segment(1));
    $menu    = $ci->db->get_where('menus', ['url' => $url])->row_array();

    if ($menu) {
        $access = $ci->db->get_where('role_access_menu', [
            'role_id' => $role_id,
            'menu_id' => $menu['id']
        ]);
        if ($access->num_rows() < 1) {
            redirect('auth/blocked');
        }
    }
}

function get_user_menus() {
    /** @var Auth $ci */
    $ci = get_instance();
    $role_id = $ci->session->userdata('role_id');
    return $ci->db->select('m.*')
        ->from('menus m')
        ->join('role_access_menu ram', 'm.id = ram.menu_id')
        ->where(['ram.role_id' => $role_id, 'm.is_active' => 1])
        ->order_by('m.id', 'ASC')
        ->get()->result_array();
}

/** @param int|string $role_id @param int|string $menu_id */
function has_access($role_id, $menu_id) {
    /** @var Auth $ci */
    $ci = get_instance();
    return $ci->db->get_where('role_access_menu', [
        'role_id' => $role_id,
        'menu_id' => $menu_id
    ])->num_rows() > 0;
}
