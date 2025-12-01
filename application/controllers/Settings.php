<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Role Super Admin (Hanya admin yang boleh mengakses pengaturan)
        if ($this->session->userdata('role') != 'admin') {
            // FIX: Tambahkan pesan spesifik sebelum redirect
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Akses Ditolak! Fitur ini hanya boleh diakses oleh Super Admin.</div>');
            redirect('dashboard');
        }
        $this->load->library(['form_validation', 'upload']);
    }
    
    /**
     * Helper untuk memuat konten ke dalam template Admin.
     */
    private function _load_template($view_name, $data) {
        $data['main_content'] = $this->load->view('admin/settings/' . $view_name, $data, TRUE);
        $this->load->view('admin/layout/template', $data);
    }

    // --- INDEX (TAMPILKAN & PROSES FORM SETTINGS) ---
    public function index() {
        $data['title'] = 'Pengaturan Tampilan Web - Admin';
        
        // Ambil data settings (hanya 1 baris dengan ID 1)
        $data['settings'] = $this->db->get_where('web_settings', ['id' => 1])->row();

        // Atur validasi
        $this->form_validation->set_rules('store_name', 'Nama Toko', 'required|trim');
        $this->form_validation->set_rules('tagline', 'Tagline', 'required|trim');
        $this->form_validation->set_rules('contact_phone', 'Nomor HP', 'required|trim');
        $this->form_validation->set_rules('contact_email', 'Email Kontak', 'required|valid_email');
        $this->form_validation->set_rules('bank_account', 'No. Rekening', 'required|numeric');
        $this->form_validation->set_rules('bank_owner', 'Nama Pemilik Rekening', 'required|trim');
        $this->form_validation->set_rules('hero_heading_1', 'Judul Hero Baris 1', 'required|trim');
        $this->form_validation->set_rules('hero_heading_2', 'Judul Hero Baris 2', 'required|trim');
        $this->form_validation->set_rules('about_title', 'Judul Tentang Kami', 'required|trim');
        $this->form_validation->set_rules('about_content', 'Konten Tentang Kami', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->_load_template('index', $data);
        } else {
            $this->_save_settings($data['settings']);
        }
    }
    
    private function _save_settings($old_settings) {
        // Handle Image Uploads
        $new_hero_image = $this->_upload_image('hero_image', $old_settings->hero_image, 'banners');
        $new_about_image = $this->_upload_image('about_image', $old_settings->about_image, 'about');


        if ($new_hero_image === FALSE || $new_about_image === FALSE) {
            $this->index();
            return; 
        }

        $data_update = [
            // General Settings
            'store_name'       => $this->input->post('store_name'),
            'tagline'          => $this->input->post('tagline'),
            // Hero Text BARU
            'hero_heading_1'   => $this->input->post('hero_heading_1'),
            'hero_heading_2'   => $this->input->post('hero_heading_2'),
            // Contact & Payment
            'contact_phone'    => $this->input->post('contact_phone'),
            'contact_email'    => $this->input->post('contact_email'),
            'contact_address'  => $this->input->post('contact_address'),
            'bank_name'        => $this->input->post('bank_name'),
            'bank_account'     => $this->input->post('bank_account'),
            'bank_owner'       => $this->input->post('bank_owner'),
            // Hero Image
            'hero_image'       => $new_hero_image,
            // About Us
            'about_title'      => $this->input->post('about_title'),
            'about_content'    => $this->input->post('about_content'),
            'about_image'      => $new_about_image
        ];

        // Update data dengan ID 1
        $this->db->where('id', 1)->update('web_settings', $data_update);
        
        $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Pengaturan berhasil disimpan!</div>');
        redirect('settings');
    }
    
    // --- FUNGSI UTILITY UPLOAD GENERAL ---
    private function _upload_image($field_name, $old_image, $target_folder) {
        $upload_path = './uploads/' . $target_folder . '/';
        
        if (empty($_FILES[$field_name]['name'])) {
            return $old_image; // Tidak ada file baru
        }
        
        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 5000; // 5MB
        $config['file_name']     = $target_folder . '_' . time();
        $config['overwrite']     = TRUE;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->upload->initialize($config);

        if ($this->upload->do_upload($field_name)) {
            $default_name = 'default_' . str_replace('_image', '', $field_name) . '.jpg';
            
            if ($old_image && $old_image != $default_name) {
                $file_path = $upload_path . $old_image;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            return $this->upload->data('file_name');
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal Upload Gambar ' . ucwords($target_folder) . ': ' . $this->upload->display_errors() . '</div>');
            return FALSE;
        }
    }
}