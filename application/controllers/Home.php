<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->library('cart'); 
    }

    // Helper untuk memuat template Front-end
    private function _load_template($view_name, $data) {
        // Ambil Pengaturan Web Global (hanya 1 baris ID 1)
        $data['settings'] = $this->db->get_where('web_settings', ['id' => 1])->row();
        $data['categories'] = $this->Product_model->get_all_categories(); // Load kategori global
        
        $this->load->view('layout/header', $data);
        $this->load->view($view_name, $data);
        $this->load->view('layout/footer', $data);
    }

    public function index() {
        $settings = $this->db->get_where('web_settings', ['id' => 1])->row();
        
        $data['title'] = $settings->store_name . ' - ' . $settings->tagline;
        
        $data['products'] = $this->Product_model->get_all_products(10); // Tampilkan 8 produk terbaru

        $this->_load_template('home/index', $data);
    }
    
    // --- HALAMAN TENTANG KAMI ---
    public function about() {
        $settings = $this->db->get_where('web_settings', ['id' => 1])->row();
        $data['title'] = 'Tentang Kami - ' . $settings->store_name;
        
        $this->_load_template('about/index', $data);
    }

    // --- HALAMAN KATALOG/SEARCH UTAMA ---
    public function search() {
        $keyword = $this->input->get('q');
        $category = $this->input->get('cat');
        
        $products = $this->Product_model->get_products_filtered($keyword, $category);
        
        $data['title'] = ($keyword ? 'Hasil Pencarian: ' . $keyword : ($category ? 'Katalog Kategori: ' . $category : 'Katalog Produk'));
        $data['products'] = $products;
        $data['keyword'] = $keyword;
        $data['current_category'] = $category;

        $this->_load_template('search/index', $data);
    }
    
    // Redirect /catalog ke /search
    public function catalog($category_slug = null) {
        if ($category_slug) {
            redirect('search?cat=' . $category_slug);
        } else {
            redirect('search');
        }
    }
    
    // --- DETAIL PRODUK ---
    public function detail($slug) {
        $product = $this->Product_model->get_product_by_slug($slug);

        if (!$product) {
            show_404();
        }
        
        $data['product'] = $product;
        $data['title'] = $product->name . ' - ' . ($this->db->get_where('web_settings', ['id' => 1])->row()->store_name ?? 'TokoMVP');
        
        // --- FIX: Ambil Produk Serupa ---
        $data['related_products'] = $this->Product_model->get_related_products($product->category_id, $product->id, 4);

        $this->_load_template('product/detail', $data);
    }
}