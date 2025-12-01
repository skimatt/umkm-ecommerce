<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Role Admin (Security Layer - Wajib)
        if ($this->session->userdata('role') != 'admin' && $this->session->userdata('role') != 'staff') {
            redirect('auth/login');
        }
        $this->load->model('Product_model');
        $this->load->library(['form_validation', 'upload']);
    }

    /**
     * Helper untuk memuat konten ke dalam template Admin.
     */
    private function _load_template($view_name, $data) {
        $data['main_content'] = $this->load->view('admin/products/' . $view_name, $data, TRUE);
        $this->load->view('admin/layout/template', $data);
    }

    // --- INDEX (LIST PRODUCTS) ---
    public function index() {
        $data['title'] = 'Produk - Admin Panel';
        // Mengambil produk dengan gambar utamanya
        $data['products'] = $this->Product_model->get_products_with_main_image();
        
        $this->_load_template('index', $data);
    }

    // --- ADD (TAMBAH PRODUK) ---
    public function add() {
        $data['title'] = 'Tambah Produk - Admin Panel';
        $data['categories'] = $this->Product_model->get_all_categories();

        $this->form_validation->set_rules('name', 'Nama Produk', 'required|trim|is_unique[products.name]');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stock', 'Stok', 'required|integer');
        $this->form_validation->set_rules('category_id', 'Kategori', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->_load_template('add', $data); 
        } else {
            // Cek apakah minimal ada satu file gambar
            if (empty($_FILES['images']['name'][0])) {
                $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal: Minimal harus ada satu gambar produk!</div>');
                $this->_load_template('add', $data);
                return;
            }
            
            // 1. Simpan Data Produk Utama
            $product_name = $this->input->post('name');
            $data_insert = [
                'category_id' => $this->input->post('category_id'),
                'name'        => $product_name,
                'slug'        => url_title($product_name, 'dash', TRUE),
                'description' => $this->input->post('description'),
                'price'       => $this->input->post('price'),
                'stock'       => $this->input->post('stock'),
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->db->insert('products', $data_insert);
            $product_id = $this->db->insert_id();
            
            // 2. Proses Multi File Upload
            $upload_success = $this->_upload_gallery($product_id);
            
            if (!$upload_success) {
                // Rollback: Hapus produk jika upload gagal
                $this->db->delete('products', ['id' => $product_id]); 
                $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal mengunggah gambar. Produk dibatalkan.</div>');
                redirect('products');
            } else {
                $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Produk <b>' . $product_name . '</b> berhasil ditambahkan!</div>');
                redirect('products');
            }
        }
    }

    // --- EDIT (UBAH PRODUK) ---
    public function edit($id) {
        $data['title'] = 'Edit Produk - Admin Panel';
        $data['product'] = $this->db->get_where('products', ['id' => $id])->row();
        $data['categories'] = $this->Product_model->get_all_categories();
        $data['galleries'] = $this->db->get_where('product_galleries', ['product_id' => $id])->result(); // Ambil Galeri Gambar

        if (!$data['product']) { show_404(); }

        $original_name = $data['product']->name;
        $name_rule = ($this->input->post('name') != $original_name) ? '|is_unique[products.name]' : '';
        
        $this->form_validation->set_rules('name', 'Nama Produk', 'required|trim' . $name_rule);
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stock', 'Stok', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->_load_template('edit', $data); 
        } else {
            // 1. Update Produk Utama
            $product_name = $this->input->post('name');
            $data_update = [
                'category_id' => $this->input->post('category_id'),
                'name'        => $product_name,
                'slug'        => url_title($product_name, 'dash', TRUE),
                'description' => $this->input->post('description'),
                'price'       => $this->input->post('price'),
                'stock'       => $this->input->post('stock'),
                'updated_at'  => date('Y-m-d H:i:s')
            ];

            $this->db->where('id', $id)->update('products', $data_update);
            
            // 2. Handle Multi File Upload (Jika ada file baru)
            if (!empty($_FILES['images']['name'][0])) {
                $this->_upload_gallery($id);
            }
            
            // 3. Handle Set Main Image
            $main_image_id = $this->input->post('main_image_id');
            if ($main_image_id) {
                 $this->_set_main_image($id, $main_image_id);
            }

            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Produk <b>' . $product_name . '</b> berhasil diupdate!</div>');
            redirect('products');
        }
    }

    // --- DELETE (HAPUS PRODUK) ---
    public function delete($id) {
        $product = $this->db->get_where('products', ['id' => $id])->row();

        if ($product) {
            // Hapus semua file gambar yang terkait dari folder
            $galleries = $this->db->get_where('product_galleries', ['product_id' => $id])->result();
            foreach ($galleries as $g) {
                $file_path = './uploads/products/' . $g->filename;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            // Database akan menghapus entri gallery secara CASCADE
            $this->db->delete('products', ['id' => $id]);
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Produk berhasil dihapus!</div>');
        }
        redirect('products');
    }

    // --- AKSI GALLERY: Hapus Gambar Satuan ---
    public function delete_image($gallery_id) {
        $gallery = $this->db->get_where('product_galleries', ['id' => $gallery_id])->row();
        
        if ($gallery) {
            $product_id = $gallery->product_id;
            
            // Hapus file fisik
            $file_path = './uploads/products/' . $gallery->filename;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Hapus dari database
            $this->db->delete('product_galleries', ['id' => $gallery_id]);
            
            // Jika gambar utama dihapus, set gambar lain sebagai utama (jika ada)
            if ($gallery->is_main) {
                $this->_auto_set_main_image($product_id);
            }
            
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gambar berhasil dihapus.</div>');
            redirect('products/edit/' . $product_id);
        }
        redirect('products');
    }
    
    // --- AKSI GALLERY: Set Gambar Utama ---
    public function set_main_image($gallery_id) {
        $gallery = $this->db->get_where('product_galleries', ['id' => $gallery_id])->row();
        
        if ($gallery) {
            $this->_set_main_image($gallery->product_id, $gallery_id);
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Gambar utama berhasil diubah.</div>');
            redirect('products/edit/' . $gallery->product_id);
        }
        redirect('products');
    }

    // --- FUNGSI UTILITY GALLERY ---
    
    private function _set_main_image($product_id, $gallery_id) {
        // 1. Unset semua is_main untuk produk ini
        $this->db->where('product_id', $product_id)->update('product_galleries', ['is_main' => 0]);
        // 2. Set yang baru sebagai utama
        $this->db->where('id', $gallery_id)->update('product_galleries', ['is_main' => 1]);
    }
    
    private function _auto_set_main_image($product_id) {
        // Cek apakah ada gambar tersisa
        $remaining = $this->db->get_where('product_galleries', ['product_id' => $product_id])->row();
        if ($remaining) {
            // Set gambar pertama yang tersisa sebagai utama
            $this->db->where('id', $remaining->id)->update('product_galleries', ['is_main' => 1]);
        }
    }
    
    private function _upload_gallery($product_id) {
        $count = count($_FILES['images']['name']);
        $uploaded_count = 0;
        
        // Konfigurasi Upload
        $config['upload_path']   = './uploads/products/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048; // 2MB
        $config['overwrite']     = FALSE;

        // Pastikan folder ada
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->upload->initialize($config);
        
        // Loop setiap file yang diupload
        for($i = 0; $i < $count; $i++) {
            if(!empty($_FILES['images']['name'][$i])) {
                // Atur array FILES sementara untuk satu file
                $_FILES['file']['name'] = $_FILES['images']['name'][$i];
                $_FILES['file']['type'] = $_FILES['images']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['images']['tmp_name'][$i];
                $_FILES['file']['error'] = $_FILES['images']['error'][$i];
                $_FILES['file']['size'] = $_FILES['images']['size'][$i];
                
                // Set nama file unik
                $config['file_name'] = 'prod_' . $product_id . '_' . time() . '_' . $i;

                $this->upload->initialize($config);
                
                if($this->upload->do_upload('file')) {
                    $upload_data = $this->upload->data();
                    
                    // Cek apakah ini gambar pertama yang diupload untuk produk ini
                    $is_main = ($this->db->get_where('product_galleries', ['product_id' => $product_id])->num_rows() == 0);
                    if($i == 0 && !$is_main) { $is_main = true; }

                    // Simpan data ke tabel gallery
                    $this->db->insert('product_galleries', [
                        'product_id' => $product_id,
                        'filename'   => $upload_data['file_name'],
                        'is_main'    => $is_main ? 1 : 0
                    ]);
                    $uploaded_count++;
                } else {
                    // Jika ada satu file yang gagal, kita bisa memilih untuk rollback atau melanjutkannya.
                    // Untuk keamanan, kita kembalikan false.
                    $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal Upload: ' . $this->upload->display_errors() . '</div>');
                    return FALSE; 
                }
            }
        }
        
        // Jika ada gambar yang berhasil diupload, pastikan ada yang menjadi utama
        if ($uploaded_count > 0 && $this->db->where('product_id', $product_id)->where('is_main', 1)->count_all_results('product_galleries') == 0) {
            $this->_auto_set_main_image($product_id);
        }
        
        return TRUE;
    }
}