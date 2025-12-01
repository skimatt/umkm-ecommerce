<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memastikan user sudah login
        if (!$this->session->userdata('email')) {
            redirect('auth/login');
        }
        $this->load->library(['form_validation', 'cart']);
        $this->load->helper('url');
        $this->load->model('Order_model');
    }
    
    // Helper untuk memuat template Front-end
    private function _load_template($view_name, $data) {
        $data['settings'] = $this->db->get_where('web_settings', ['id' => 1])->row();
        $this->load->view('layout/header', $data);
        $this->load->view($view_name, $data);
        $this->load->view('layout/footer', $data);
    }

    // --- INDEX (Menggunakan segment untuk routing tab: profile, address, orders) ---
    public function index($segment = 'profile') {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Akun Saya - TokoMVP';
        $data['user'] = $this->db->get_where('users', ['id' => $user_id])->row();
        $data['segment'] = $segment;

        if (!$data['user']) {
            redirect('auth/logout');
        }

        // --- Tentukan Konten Tab Mana yang Akan Dimuat ---
        $content_view = ''; 
        $content_data = [];

        if ($segment == 'profile') {
            $content_view = 'profile/content_profile';
            $content_data['user'] = $data['user'];

            $this->form_validation->set_rules('username', 'Nama Lengkap', 'required|trim');
            $original_email = $data['user']->email;
            $email_rule = ($this->input->post('email') != $original_email) ? '|is_unique[users.email]' : '';
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email' . $email_rule);
            $password_input = $this->input->post('password');
            if (!empty($password_input)) {
                $this->form_validation->set_rules('password', 'Password Baru', 'trim|min_length[6]');
            }
            
            if ($this->form_validation->run() === TRUE) {
                $this->_update_profile($user_id);
                return; 
            }

        } elseif ($segment == 'address') {
            $content_view = 'profile/content_address';
            $content_data['addresses'] = $this->db->get_where('addresses', ['user_id' => $user_id])->result();
            
        } elseif ($segment == 'orders') {
            $content_view = 'profile/content_orders';
            $this->db->order_by('order_date', 'DESC');
            $content_data['orders'] = $this->db->get_where('orders', ['user_id' => $user_id])->result();
        } else {
             redirect('profile');
        }
        
        // Memuat konten spesifik ke dalam variabel $data['tab_content']
        $data['tab_content'] = $this->load->view($content_view, $content_data, TRUE);

        // Memuat tampilan utama dashboard yang berisi navbar dan sidebar tabs
        $this->_load_template('profile/dashboard', $data);
    }

    // --- ALAMAT: TAMBAH ALAMAT BARU (MENAMPILKAN FORM) ---
    public function address_add() {
        $data['title'] = 'Tambah Alamat Baru';
        // Ambil data user untuk default value di form
        $data['user'] = $this->db->get_where('users', ['id' => $this->session->userdata('user_id')])->row();

        // Validasi dilakukan saat store(), jadi di sini hanya menampilkan form
        $this->_load_template('profile/content_address_add', $data);
    }

    // --- ALAMAT: PROSES SIMPAN (STORE) ---
    public function address_store() {
        $user_id = $this->session->userdata('user_id');
        
        $this->form_validation->set_rules('recipient', 'Nama Penerima', 'required|trim');
        $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required|trim|numeric');
        $this->form_validation->set_rules('address_line_1', 'Alamat Lengkap', 'required|trim');
        $this->form_validation->set_rules('city', 'Kota', 'required|trim');
        $this->form_validation->set_rules('postal_code', 'Kode Pos', 'required|trim|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke form add
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal menambahkan alamat. Harap isi semua field dengan benar.</div>');
            $this->address_add(); // Tampilkan ulang form dengan error
            return;
        } else {
            // Logika Store
            $is_primary_checkbox = $this->input->post('is_primary_checkbox');
            $is_first_address = $this->db->get_where('addresses', ['user_id' => $user_id])->num_rows() == 0;
            
            if ($is_first_address || $is_primary_checkbox) {
                $this->_unset_primary_address($user_id);
            }
            
            $data = [
                'user_id' => $user_id,
                'recipient' => $this->input->post('recipient'),
                'phone' => $this->input->post('phone'),
                'address_line_1' => $this->input->post('address_line_1'),
                'city' => $this->input->post('city'),
                'postal_code' => $this->input->post('postal_code'),
                'is_primary' => ($is_first_address || $is_primary_checkbox) ? 1 : 0,
            ];
            
            $this->db->insert('addresses', $data);
            $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Alamat berhasil ditambahkan!</div>');
            redirect('profile/address');
        }
    }


    // --- CRUD ALAMAT LAINNYA ---
    // Menampilkan form edit alamat
    public function address_edit($address_id) {
        $user_id = $this->session->userdata('user_id');
        $data['address'] = $this->db->get_where('addresses', ['id' => $address_id, 'user_id' => $user_id])->row();

        if (!$data['address']) {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Alamat tidak ditemukan atau Anda tidak punya akses.</div>');
            redirect('profile/address');
        }

        $data['title'] = 'Edit Alamat';
        $this->_load_template('profile/content_address_edit', $data);
    }

    // Proses update alamat
    public function address_update($address_id) {
        $user_id = $this->session->userdata('user_id');
        $address = $this->db->get_where('addresses', ['id' => $address_id, 'user_id' => $user_id])->row();

        if (!$address) {
            redirect('profile/address');
        }

        $this->form_validation->set_rules('recipient', 'Nama Penerima', 'required|trim');
        $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required|trim|numeric');
        $this->form_validation->set_rules('address_line_1', 'Alamat Lengkap', 'required|trim');
        $this->form_validation->set_rules('city', 'Kota', 'required|trim');
        $this->form_validation->set_rules('postal_code', 'Kode Pos', 'required|trim|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke form edit
            $this->address_edit($address_id);
            return;
        } else {
            $data_update = [
                'recipient' => $this->input->post('recipient'),
                'phone' => $this->input->post('phone'),
                'address_line_1' => $this->input->post('address_line_1'),
                'city' => $this->input->post('city'),
                'postal_code' => $this->input->post('postal_code'),
            ];

            $is_primary = $this->input->post('is_primary');
            if ($is_primary) {
                $this->_unset_primary_address($user_id);
                $data_update['is_primary'] = 1;
            } else {
                $data_update['is_primary'] = 0;
            }

            $this->db->where('id', $address_id)->update('addresses', $data_update);
            
            $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Alamat berhasil diupdate!</div>');
            redirect('profile/address');
        }
    }

    // Menghapus alamat
    public function address_delete($address_id) {
        $user_id = $this->session->userdata('user_id');
        $address = $this->db->get_where('addresses', ['id' => $address_id, 'user_id' => $user_id])->row();

        if ($address) {
            if ($address->is_primary == 1) {
                $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal! Alamat utama tidak bisa dihapus. Harap atur alamat lain sebagai utama terlebih dahulu.</div>');
            } else {
                $this->db->delete('addresses', ['id' => $address_id]);
                $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Alamat berhasil dihapus.</div>');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal menghapus: Alamat tidak valid.</div>');
        }
        redirect('profile/address');
    }

    // Mengatur alamat menjadi utama
    public function address_set_primary($address_id) {
        $user_id = $this->session->userdata('user_id');
        $address = $this->db->get_where('addresses', ['id' => $address_id, 'user_id' => $user_id])->row();

        if ($address) {
            $this->_unset_primary_address($user_id);
            $this->db->where('id', $address_id)->update('addresses', ['is_primary' => 1]);
            $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Alamat berhasil dijadikan utama!</div>');
        } else {
             $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal mengatur: Alamat tidak valid.</div>');
        }
        redirect('profile/address');
    }
    
    // Helper: Menghilangkan status utama dari semua alamat user
    private function _unset_primary_address($user_id) {
        $this->db->where('user_id', $user_id)->update('addresses', ['is_primary' => 0]);
    }

    // --- DETAIL PESANAN KHUSUS PELANGGAN ---
    public function view_order($order_id) {
        $user_id = $this->session->userdata('user_id');
        $order = $this->db->get_where('orders', ['id' => $order_id, 'user_id' => $user_id])->row();

        if (!$order) {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Pesanan tidak ditemukan atau Anda tidak memiliki akses.</div>');
            redirect('profile/orders');
        }

        $data['order'] = $order;
        $data['title'] = 'Detail Pesanan #' . $order->order_number;
        $data['items'] = $this->Order_model->get_order_items($order->id);
        
        $this->_load_template('profile/order_detail', $data);
    }

    // --- FIX: METODE BARU UNTUK MENGHINDARI 404 PADA SEGMENT URL ---
    public function address() { $this->index('address'); }
    public function orders() { $this->index('orders'); }
    // --- AKHIR FIX ---

    // --- PRIVATE: UPDATE PROFILE ---
    private function _update_profile($user_id) {
        $data_update = [
            'username'  => htmlspecialchars($this->input->post('username', true)),
            'email'     => htmlspecialchars($this->input->post('email', true)),
        ];
        
        $password_input = $this->input->post('password');
        if (!empty($password_input)) {
            $data_update['password'] = password_hash($password_input, PASSWORD_DEFAULT);
        }

        $this->db->where('id', $user_id)->update('users', $data_update);
        
        // Update Session
        $this->session->set_userdata(['username' => $data_update['username'], 'email' => $data_update['email']]);
        
        $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Profil berhasil diupdate!</div>');
        redirect('profile');
    }
}