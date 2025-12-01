<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Role Admin (Security Layer - Wajib)
        if ($this->session->userdata('role') != 'admin' && $this->session->userdata('role') != 'staff') {
            redirect('auth/login');
        }
        $this->load->model('Product_model'); 
        $this->load->library('form_validation'); 
    }
    
    /**
     * Helper untuk memuat konten ke dalam template Admin.
     */
    private function _load_template($view_name, $data) {
        // Load konten utama ke dalam variabel $main_content
        $data['main_content'] = $this->load->view('admin/categories/' . $view_name, $data, TRUE);
        // Load template utama
        $this->load->view('admin/layout/template', $data);
    }

    // --- INDEX (LIST KATEGORI + FORM TAMBAH INLINE) ---
    public function index() {
        $data['title'] = 'Manajemen Kategori - Admin';
        $data['categories'] = $this->Product_model->get_all_categories();

        // VALIDASI UNTUK FORM TAMBAH (yang ada di index.php)
        $this->form_validation->set_rules('name', 'Nama Kategori', 'required|trim|is_unique[categories.name]', [
            'is_unique' => 'Nama kategori sudah ada!'
        ]);
        
        if ($this->form_validation->run() == FALSE) {
            // Tampilkan halaman index jika validasi gagal atau baru dibuka
            $this->_load_template('index', $data);
        } else {
            // Jika validasi sukses, simpan data
            $this->_store_category(); 
        }
    }
    
    // Fungsi Store dipanggil internal dari index()
    private function _store_category() {
        $name = $this->input->post('name');
        $slug = url_title($name, 'dash', TRUE);

        $data = ['name' => $name, 'slug' => $slug];
        $this->db->insert('categories', $data);
        
        $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Kategori <b>' . $name . '</b> berhasil ditambahkan!</div>');
        redirect('categories');
    }

    // --- EDIT (UBAH KATEGORI) ---
    public function edit($id) {
        $data['title'] = 'Edit Kategori - Admin';
        $data['category'] = $this->db->get_where('categories', ['id' => $id])->row();

        if (!$data['category']) {
            show_404();
        }
        
        // Cek apakah nama diubah dari nilai original
        $original_name = $data['category']->name;
        $name_rule = ($this->input->post('name') != $original_name) ? '|is_unique[categories.name]' : '';

        $this->form_validation->set_rules('name', 'Nama Kategori', 'required|trim' . $name_rule, [
            'is_unique' => 'Nama kategori sudah ada!'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->_load_template('edit', $data);
        } else {
            $name = $this->input->post('name');
            $slug = url_title($name, 'dash', TRUE);

            $data_update = ['name' => $name, 'slug' => $slug];
            
            $this->db->where('id', $id)->update('categories', $data_update);
            
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Kategori <b>' . $name . '</b> berhasil diupdate!</div>');
            redirect('categories');
        }
    }

    // --- DELETE ---
    public function delete($id) {
        // Cek apakah ada produk yang masih menggunakan kategori ini
        $this->db->where('category_id', $id);
        $product_count = $this->db->count_all_results('products');

        if ($product_count > 0) {
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal! Ada ' . $product_count . ' produk yang masih menggunakan kategori ini. Harap ubah kategori produk tersebut terlebih dahulu.</div>');
        } else {
            $this->db->where('id', $id);
            $this->db->delete('categories');
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Kategori berhasil dihapus!</div>');
        }
        
        redirect('categories');
    }
}