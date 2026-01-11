<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {
    
    /**
     * Helper untuk memilih kolom produk dan melakukan JOIN untuk mendapatkan gambar utama (main_image).
     * Gambar utama diambil dari tabel product_galleries di mana is_main = 1.
     */
    private function _select_product_with_main_image() {
        $this->db->select('products.*, categories.name as category_name, categories.slug as category_slug, 
                           (SELECT filename FROM product_galleries WHERE product_id = products.id AND is_main = 1 LIMIT 1) as main_image');
        $this->db->from('products');
        $this->db->join('categories', 'categories.id = products.category_id', 'left');
        $this->db->where('products.is_active', 1);
    }
    
    // --- FUNGSI BARU: Mengambil Produk Serupa ---
    public function get_related_products($category_id, $current_product_id, $limit = 4) {
        $this->_select_product_with_main_image();
        $this->db->where('products.category_id', $category_id);
        $this->db->where('products.id !=', $current_product_id); // Kecualikan produk yang sedang dilihat
        $this->db->order_by('products.created_at', 'RANDOM'); // Ambil acak
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    
    // --- FUNGSI UNTUK ADMIN/INDEX LIST (Mengambil semua produk dengan gambar utama) ---
    public function get_products_with_main_image() {
        // Hanya untuk Admin Panel, termasuk produk yang tidak aktif (opsional, tergantung kebutuhan)
        $this->db->select('products.*, categories.name as category_name, 
                           (SELECT filename FROM product_galleries WHERE product_id = products.id AND is_main = 1 LIMIT 1) as main_image');
        $this->db->from('products');
        $this->db->join('categories', 'categories.id = products.category_id', 'left');
        $this->db->order_by('products.created_at', 'DESC');
        return $this->db->get()->result();
    }
    
    // Ambil semua produk yang aktif (untuk Home/Default)
    public function get_all_products($limit = null) {
        return $this->get_products_filtered(null, null, $limit);
    }
    
    // --- FUNGSI Mengambil Produk berdasarkan Pencarian/Filter (untuk Halaman Depan) ---
    public function get_products_filtered($keyword = null, $category_slug = null, $limit = null) {
        $this->_select_product_with_main_image(); // Menggunakan helper
        
        // Filter berdasarkan Keyword
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('products.name', $keyword);
            $this->db->or_like('products.description', $keyword);
            $this->db->group_end();
        }

        // Filter berdasarkan Kategori
        if ($category_slug) {
            $this->db->where('categories.slug', $category_slug);
        }
        
        $this->db->order_by('products.created_at', 'DESC');
        
        if ($limit != null) {
            $this->db->limit($limit);
        }
        
        return $this->db->get()->result();
    }

    // Ambil semua kategori
    public function get_all_categories() {
        return $this->db->get('categories')->result();
    }

    // Ambil detail produk berdasarkan slug
    public function get_product_by_slug($slug) {
        $this->_select_product_with_main_image(); // Menggunakan helper
        $this->db->where('products.slug', $slug);
        
        $product = $this->db->get()->row();
        
        if ($product) {
             // Ambil semua gambar gallery untuk halaman detail (termasuk yang utama)
            $product->gallery = $this->db->get_where('product_galleries', ['product_id' => $product->id])->result();
        }
        return $product;
    }
}