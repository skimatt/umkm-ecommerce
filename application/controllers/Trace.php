<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Trace extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Order_model');
        $this->load->library('form_validation');
        // --- FIX: Tambahkan Cart library agar header tidak error ---
        $this->load->library('cart'); 
    }
    
    // Helper untuk memuat template Front-end
    private function _load_template($view_name, $data) {
        $data['settings'] = $this->db->get_where('web_settings', ['id' => 1])->row();
        
        $this->load->view('layout/header', $data);
        $this->load->view($view_name, $data);
        $this->load->view('layout/footer', $data);
    }

    // --- INDEX (Form Input Tracking) ---
    public function index() {
        $data['title'] = 'Lacak Pesanan - TokoMVP';
        $data['order'] = null; // Default null
        
        $this->form_validation->set_rules('order_number', 'Nomor Pesanan', 'required|trim');
        $this->form_validation->set_rules('customer_email', 'Email Pelanggan', 'required|trim|valid_email');

        if ($this->form_validation->run() == FALSE) {
            // Tampilkan form jika baru dibuka atau validasi gagal
            $this->_load_template('trace/index', $data);
        } else {
            $order_number = $this->input->post('order_number');
            $email = $this->input->post('customer_email');
            
            // Cek Order di database
            $order = $this->db->get_where('orders', ['order_number' => $order_number, 'customer_email' => $email])->row();

            if ($order) {
                // Jika order ditemukan, tampilkan detail tracking
                $data['order'] = $order;
                $data['items'] = $this->Order_model->get_order_items($order->id);
                $this->_load_template('trace/detail', $data);
            } else {
                // Jika tidak ditemukan
                $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Pesanan tidak ditemukan. Pastikan Nomor Pesanan dan Email sudah benar.</div>');
                redirect('trace');
            }
        }
    }
}