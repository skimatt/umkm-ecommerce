<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Ambil data user login
    public function get_user_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row_array();
    }

    // Register User Baru
    public function register_user($data) {
        return $this->db->insert('users', $data);
    }

    // Cek apakah email sudah ada (Untuk validasi manual jika diperlukan)
    public function check_email_exists($email) {
        $query = $this->db->get_where('users', ['email' => $email]);
        return $query->num_rows() > 0;
    }

    // Update Profil
    public function update_profile($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }
}