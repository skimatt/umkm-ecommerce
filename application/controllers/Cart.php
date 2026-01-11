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

        foreach ($cart_contents as $item) {
            // Ambil gambar utama
            $product_detail = $this->db->select('filename')
                                     ->where('product_id', $item['id'])
                                     ->where('is_main', 1)
                                     ->limit(1)
                                     ->get('product_galleries')
                                     ->row();
            
            $item['image'] = $product_detail ? $product_detail->filename : 'default.jpg';
            $final_items[] = $item;
        }

        $data['cart_items'] = $final_items;
        $data['settings'] = $this->db->get_where('web_settings', ['id' => 1])->row();
        
        $this->load->view('layout/header', $data);
        $this->load->view('cart/index', $data);
        $this->load->view('layout/footer', $data);
    }

    // --- LOGIC TAMBAH KERANJANG (SUPPPORT AJAX) ---
    public function add() {
        $data = array(
            'id'      => $this->input->post('id'),
            'qty'     => $this->input->post('qty'),
            'price'   => $this->input->post('price'),
            'name'    => $this->input->post('name'),
        );
        $redirect_to = $this->input->post('redirect_to');

        // Masukkan ke keranjang
        $this->cart->insert($data);
        
        // 1. JIKA REQUEST DARI AJAX (Agar Mulus/Tanpa Reload)
        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'status' => true,
                'message' => 'Produk berhasil masuk keranjang!',
                'total_items' => $this->cart->total_items() // Untuk update badge cart di header
            ]);
            return; // Stop eksekusi agar tidak redirect
        }

        // 2. JIKA REQUEST BIASA (Fallback / Jika JS mati)
        if ($redirect_to == 'checkout') {
            redirect('checkout');
        } else {
            $this->session->set_flashdata('message', '<div class="fixed top-20 right-5 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-bounce"><i data-lucide="check-circle" class="w-5 h-5"></i> Produk ditambahkan!</div>');
            
            // Redirect ke halaman sebelumnya (HTTP_REFERER)
            // Jika tidak ada referer (langsung akses url), kembalikan ke home
            $referer = $this->input->server('HTTP_REFERER');
            if ($referer) {
                redirect($referer);
            } else {
                redirect('home');
            }
        }
    }

    // Update jumlah item (tombol + atau -)
    public function update() {
        $data = array(
            'rowid' => $this->input->post('rowid'),
            'qty'   => $this->input->post('qty')
        );

        $this->cart->update($data);
        
        // Support AJAX Update juga (opsional, agar halaman cart tidak reload saat + / -)
        if ($this->input->is_ajax_request()) {
            echo json_encode(['status' => true, 'total' => $this->cart->format_number($this->cart->total())]);
            return;
        }

        redirect('cart');
    }

    public function remove($rowid) {
        $this->cart->remove($rowid);
        redirect('cart');
    }

    public function clear() {
        $this->cart->destroy();
        redirect('cart');
    }
}