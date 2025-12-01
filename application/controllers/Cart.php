<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('cart');
        $this->load->model('Product_model');
    }

    public function index() {
        $data['title'] = 'Keranjang Belanja - TokoMVP';
        $cart_contents = $this->cart->contents();
        $final_items = [];

        // Loop untuk mengambil detail gambar UTAMA setiap produk
        foreach ($cart_contents as $item) {
            
            // --- FIX: Ambil filename dari tabel product_galleries (is_main = 1) ---
            $product_detail = $this->db->select('filename')
                                       ->where('product_id', $item['id'])
                                       ->where('is_main', 1)
                                       ->limit(1)
                                       ->get('product_galleries')
                                       ->row();
            // --- END FIX ---
            
            // Tambahkan data gambar ke item keranjang
            $item['image'] = $product_detail ? $product_detail->filename : 'default.jpg';
            $final_items[] = $item;
        }

        $data['cart_items'] = $final_items;
        
        // Ambil settings untuk layout
        $data['settings'] = $this->db->get_where('web_settings', ['id' => 1])->row();
        
        $this->load->view('layout/header', $data);
        $this->load->view('cart/index', $data);
        $this->load->view('layout/footer', $data);
    }

    // Proses tambah ke keranjang
    public function add() {
        $data = array(
            'id'      => $this->input->post('id'),
            'qty'     => $this->input->post('qty'),
            'price'   => $this->input->post('price'),
            'name'    => $this->input->post('name'),
        );
        $redirect_to = $this->input->post('redirect_to');

        $this->cart->insert($data);
        
        // Jika user klik 'Beli Sekarang'
        if ($redirect_to == 'checkout') {
            redirect('checkout');
        } else {
            // Jika user klik 'Tambah ke Keranjang'
            $this->session->set_flashdata('message', '<div class="fixed top-20 right-5 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-bounce"><i data-lucide="check-circle" class="w-5 h-5"></i> Produk ditambahkan!</div>');
            redirect($_SERVER['HTTP_REFERER']); 
        }
    }

    // Update jumlah item (tombol + atau -)
    public function update() {
        $data = array(
            'rowid' => $this->input->post('rowid'),
            'qty'   => $this->input->post('qty')
        );

        $this->cart->update($data);
        redirect('cart');
    }

    // Hapus 1 item
    public function remove($rowid) {
        $this->cart->remove($rowid);
        redirect('cart');
    }

    // Hapus semua
    public function clear() {
        $this->cart->destroy();
        redirect('cart');
    }
}