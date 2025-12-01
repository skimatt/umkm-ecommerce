<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('cart');
        $this->load->model('Order_model');
        $this->load->library('form_validation');
    }
    
    private function _load_template($view_name, $data) {
    // Ambil semua settings
    $settings = $this->db->get_where('web_settings', ['id' => 1])->row();
    $data['settings'] = $settings;

    // --- FORMAT NOMOR WA OTOMATIS ---
    $rawPhone = $settings->contact_phone ?? '';
    $phone = preg_replace('/[^0-9]/', '', $rawPhone);

    if ($phone) {
        if (strpos($phone, '0') === 0) {
            $phone = '62' . substr($phone, 1);
        } elseif (strpos($phone, '8') === 0) {
            $phone = '62' . $phone;
        }
    } else {
        $phone = '628123456789'; // fallback aman
    }

    // Kirim ke semua view
    $data['wa_phone'] = $phone;

    // Load Template
    $this->load->view('layout/header', $data);
    $this->load->view($view_name, $data);
    $this->load->view('layout/footer', $data);
}

    // --- FUNGSI SEDERHANA: MENGHITUNG ONGKIR (LOGIKA MVP) ---
    private function _calculate_shipping($destination_city, $store_city) {
        // Logika MVP: Harga statis berdasarkan asumsi jarak.
        $destination_city = strtolower(trim($destination_city));
        $store_city = strtolower(trim($store_city));

        // Biaya dasar (handling fee)
        $cost = 5000.00;

        // Dalam Kota (Bireuen)
        if ($destination_city == $store_city) {
            $cost += 5000.00; // Total 10.000
        } 
        // Sekitar Aceh (Provinsi yang sama)
        elseif (strpos($destination_city, 'aceh') !== false) {
             $cost += 13000.00; // Total 18.000
        } 
        // Pulau Sumatera (Jauh)
        elseif (strpos($destination_city, 'sumatera') !== false || strpos($destination_city, 'medan') !== false || strpos($destination_city, 'palembang') !== false) {
             $cost += 30000.00; // Total 35.000
        } 
        // Luar Pulau/Jauh
        else {
            $cost += 45000.00; // Total 50.000
        }
        return $cost;
    }

    // --- INDEX (Form Checkout) ---
    public function index() {
        if ($this->cart->total_items() == 0) {
            redirect('home');
        }
        
        // Memastikan user sudah login untuk bisa checkout
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Anda harus login untuk melanjutkan proses Checkout.</div>');
            redirect('auth/login');
        }
        
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Checkout Pesanan - TokoMVP';
        $data['cart_items'] = $this->cart->contents();
        $data['addresses'] = [];
        $data['selected_address'] = null;
        
        $this->db->order_by('is_primary', 'DESC')->order_by('id', 'DESC');
        $data['addresses'] = $this->db->get_where('addresses', ['user_id' => $user_id])->result();
        
        $settings = $this->db->get_where('web_settings', ['id' => 1])->row();
        $data['store_city'] = $settings->store_city;
        $data['shipping_cost'] = 0.00;
        
        // Tentukan alamat yang dipilih
        $selected_address_id = $this->input->post('address_id');
        
        // Logika pemilihan alamat: Jika ada POST ID, gunakan itu. Jika tidak, gunakan alamat utama/pertama.
        if ($selected_address_id) {
            $data['selected_address'] = $this->db->get_where('addresses', ['id' => $selected_address_id, 'user_id' => $user_id])->row();
        } elseif ($data['addresses']) {
            // Default: ambil alamat utama/pertama
            $data['selected_address'] = $data['addresses'][0];
        }

        if ($data['selected_address']) {
            // Hitung ongkir jika alamat sudah ada
            $data['shipping_cost'] = $this->_calculate_shipping($data['selected_address']->city, $data['store_city']);
        }
        
        // --- VALIDASI & PROSES ORDER ---
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('address_id', 'Alamat Pengiriman', 'required|numeric');
            $this->form_validation->set_rules('payment_method', 'Metode Pembayaran', 'required');
            
            if ($this->form_validation->run() == TRUE) {
                // Pastikan alamat yang dipilih valid
                if (!$data['selected_address']) {
                    $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Harap pilih atau tambahkan alamat pengiriman terlebih dahulu.</div>');
                    redirect('checkout');
                    return;
                }
                
                // Jika validasi sukses, proses order
                $this->_process_order($data['selected_address'], $data['shipping_cost']);
                return;
            }
        }

        // Hitung total akhir
        $data['grand_total'] = $this->cart->total() + $data['shipping_cost'];
        
        $this->_load_template('checkout/index', $data);
    }
    
    // --- PROSES SIMPAN ORDER KE DB ---
    private function _process_order($address, $shipping_cost) {
        $order_number = 'INV-' . date('ymd') . '-' . rand(1000, 9999);
        $user_id = $this->session->userdata('user_id');
        $cart_total = $this->cart->total();
        
        // Data Order Header
        $data_order = [
            'order_number'      => $order_number,
            'user_id'           => $user_id,
            // Data diambil dari Alamat yang dipilih
            'customer_name'     => $address->recipient,
            'customer_email'    => $this->session->userdata('email'),
            'customer_phone'    => $address->phone,
            'customer_address'  => $address->address_line_1 . ', ' . $address->city . ', ' . $address->postal_code,
            'note'              => $this->input->post('note'),
            // Total dan Biaya Kirim
            'shipping_cost'     => $shipping_cost,
            'total_amount'      => $cart_total + $shipping_cost, // Grand Total
            'payment_method'    => $this->input->post('payment_method'), 
            'status'            => 'pending',
            'order_date'        => date('Y-m-d H:i:s')
        ];
        
        $cart_contents = $this->cart->contents();
        
        $order_id = $this->Order_model->create_order($data_order, $cart_contents);

        if ($order_id) {
            $this->cart->destroy();
            redirect('checkout/success/' . $order_number);
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal memproses pesanan! Silakan coba lagi.</div>');
            redirect('checkout');
        }
    }

    // --- ORDER SUCCESS PAGE ---
    public function success($order_number) {
        $data['order'] = $this->Order_model->get_order_by_invoice($order_number);
        
        if (!$data['order']) {
            show_404();
        }
        
        $data['title'] = 'Pesanan Berhasil - #' . $order_number;
        $data['items'] = $this->Order_model->get_order_items($data['order']->id);
        
        $this->_load_template('checkout/success', $data);
    }
}