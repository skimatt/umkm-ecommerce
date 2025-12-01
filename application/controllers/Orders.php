<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Role Admin (Security Layer - Wajib)
        if ($this->session->userdata('role') != 'admin' && $this->session->userdata('role') != 'staff') {
            redirect('auth/login');
        }
        $this->load->model('Order_model');
        $this->load->library('form_validation');
    }
    
    /**
     * Helper untuk memuat konten ke dalam template Admin.
     */
    private function _load_template($view_name, $data) {
        // Load konten utama ke dalam variabel $main_content
        $data['main_content'] = $this->load->view('admin/orders/' . $view_name, $data, TRUE);
        // Load template utama
        $this->load->view('admin/layout/template', $data);
    }

    // --- INDEX (LIST PESANAN) ---
    public function index() {
        $data['title'] = 'Manajemen Pesanan - Admin';
        $data['orders'] = $this->Order_model->get_all_orders(null); // Ambil semua pesanan
        
        $this->_load_template('index', $data);
    }
    
    // --- DETAIL PESANAN ---
    public function detail($order_number) {
        $data['title'] = 'Detail Pesanan #' . $order_number;
        $data['order'] = $this->Order_model->get_order_by_invoice($order_number);

        if (!$data['order']) {
            show_404();
        }

        $data['items'] = $this->Order_model->get_order_items($data['order']->id);
        
        $this->_load_template('detail', $data);
    }
    
    // --- UPDATE STATUS PESANAN (via dropdown) ---
    public function update_status($id) {
        $status = $this->input->post('status');

        if ($status) {
            $this->Order_model->update_status($id, $status);
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Status pesanan berhasil diupdate!</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal update status!</div>');
        }

        // Redirect kembali ke halaman detail
        $order = $this->db->get_where('orders', ['id' => $id])->row();
        redirect('orders/detail/' . $order->order_number);
    }
    
    // --- UPDATE STATUS & RESI (via modal) ---
    public function update_resi($id) {
        $order = $this->db->get_where('orders', ['id' => $id])->row();

        if (!$order) {
            show_404();
        }

        $this->form_validation->set_rules('tracking_number', 'Nomor Resi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Nomor Resi harus diisi!</div>');
        } else {
            $tracking_number = $this->input->post('tracking_number');

            $data_update = [
                'tracking_number' => $tracking_number,
                'status' => 'shipped' // Otomatis ubah status menjadi Dikirim
            ];

            $this->db->where('id', $id)->update('orders', $data_update);
            $this->session->set_flashdata('message', '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Pesanan berhasil diupdate menjadi "Shipped" dengan Resi: ' . $tracking_number . '</div>');
        }
        
        redirect('orders/detail/' . $order->order_number);
    }
    
    // --- AKSI CEPAT: TANDAI DITERIMA ---
    public function confirm_payment($id) {
        $order = $this->db->get_where('orders', ['id' => $id])->row();

        if ($order && $order->status == 'pending') {
            $this->Order_model->update_status($id, 'confirmed');
            $this->session->set_flashdata('message', '<div class="bg-blue-100 text-blue-700 p-3 rounded mb-4">Pembayaran pesanan berhasil Dikonfirmasi! Status diubah menjadi "Confirmed".</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Gagal konfirmasi: Status pesanan sudah diubah atau tidak valid.</div>');
        }
        
        redirect('orders/detail/' . $order->order_number);
    }
}