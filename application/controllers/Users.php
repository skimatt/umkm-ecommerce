<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Role Super Admin (Hanya admin yang boleh mengelola pengguna)
        if ($this->session->userdata('role') != 'admin') {
            // FIX: Tambahkan pesan spesifik sebelum redirect
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Akses Ditolak! Fitur ini hanya boleh diakses oleh Super Admin.</div>');
            redirect('dashboard'); 
        }
        $this->load->library('form_validation');
    }
    
    /**
     * Helper untuk memuat konten ke dalam template Admin.
     */
    private function _load_template($view_name, $data) {
        // Load konten utama ke dalam variabel $main_content
        $data['main_content'] = $this->load->view('admin/users/' . $view_name, $data, TRUE);
        // Load template utama
        $this->load->view('admin/layout/template', $data);
    }

    // --- INDEX (LIST PENGGUNA) ---
    public function index() {
        $data['title'] = 'Kelola Pengguna - Admin';
        // Ambil semua pengguna, urutkan berdasarkan role (admin/staff di atas)
        $this->db->order_by('role', 'DESC'); 
        $data['users'] = $this->db->get('users')->result();
        
        $this->_load_template('index', $data);
    }
    
    // --- ADD (TAMBAH PENGGUNA) ---
    public function add() {
        $data['title'] = 'Tambah Pengguna Baru - Admin';
        
        // Atur validasi
        $this->form_validation->set_rules('username', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]', [
            'min_length' => 'Password minimal 6 karakter!'
        ]);
        $this->form_validation->set_rules('role', 'Role/Akses', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->_load_template('add', $data);
        } else {
            $data_insert = [
                'username'  => htmlspecialchars($this->input->post('username', true)),
                'email'     => htmlspecialchars($this->input->post('email', true)),
                'password'  => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role'      => $this->input->post('role'),
                'created_at'=> date('Y-m-d H:i:s')
            ];

            $this->db->insert('users', $data_insert);
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Pengguna <b>' . $data_insert['username'] . '</b> berhasil ditambahkan!</div>');
            redirect('users');
        }
    }

    // --- EDIT (UBAH PENGGUNA) ---
    public function edit($id) {
        $data['title'] = 'Edit Pengguna - Admin';
        $data['user'] = $this->db->get_where('users', ['id' => $id])->row();

        if (!$data['user']) {
            show_404();
        }
        
        // Atur validasi
        $original_email = $data['user']->email;
        $email_rule = ($this->input->post('email') != $original_email) ? '|is_unique[users.email]' : '';
        
        $this->form_validation->set_rules('username', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email' . $email_rule, [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        // Password opsional, hanya divalidasi jika diisi
        $password_input = $this->input->post('password');
        if (!empty($password_input)) {
            $this->form_validation->set_rules('password', 'Password Baru', 'trim|min_length[6]', [
                'min_length' => 'Password minimal 6 karakter!'
            ]);
        }
        $this->form_validation->set_rules('role', 'Role/Akses', 'required');


        if ($this->form_validation->run() == FALSE) {
            $this->_load_template('edit', $data);
        } else {
            $data_update = [
                'username'  => htmlspecialchars($this->input->post('username', true)),
                'email'     => htmlspecialchars($this->input->post('email', true)),
                'role'      => $this->input->post('role'),
            ];
            
            // Update password jika diisi
            if (!empty($password_input)) {
                $data_update['password'] = password_hash($password_input, PASSWORD_DEFAULT);
            }

            $this->db->where('id', $id)->update('users', $data_update);
            
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Pengguna <b>' . $data_update['username'] . '</b> berhasil diupdate!</div>');
            redirect('users');
        }
    }

    // --- DELETE (HAPUS PENGGUNA) ---
    public function delete($id) {
        $user = $this->db->get_where('users', ['id' => $id])->row();
        
        if ($user) {
            // Cek: Tidak boleh menghapus diri sendiri!
            if ($user->id == $this->session->userdata('user_id')) {
                $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal! Anda tidak dapat menghapus akun Anda sendiri.</div>');
                redirect('users');
            }
            
            $this->db->delete('users', ['id' => $id]);
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Pengguna <b>' . $user->username . '</b> berhasil dihapus.</div>');
        }
        redirect('users');
    }
}