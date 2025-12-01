<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Role Admin (Security Layer - Wajib)
        if ($this->session->userdata('role') != 'admin' && $this->session->userdata('role') != 'staff') {
            redirect('auth/login');
        }
        $this->load->model('Order_model');
    }
    
    // Helper untuk memuat konten ke dalam template Admin.
    private function _load_template($view_name, $data) {
        // Load konten utama ke dalam variabel $main_content
        $data['main_content'] = $this->load->view('admin/' . $view_name, $data, TRUE); 
        // Load template utama
        $this->load->view('admin/layout/template', $data);
    }

    public function index() {
        $data['title'] = 'Dashboard - Admin Panel';
        
        // Ambil statistik real-time dari Model
        $data['stats'] = $this->Order_model->get_dashboard_stats();
        
        // Ambil 5 Pesanan Terbaru
        $data['latest_orders'] = $this->Order_model->get_all_orders(5, 0);

        // --- DATA UNTUK CHART ---
        $data['daily_revenue'] = $this->_get_daily_revenue();
        $data['category_sales'] = $this->_get_category_sales();
        // --- END DATA CHART ---

        $this->_load_template('dashboard', $data);
    }

    // --- LOGIKA DATA CHART (MVP) ---
    
    // Ambil total pendapatan per hari selama 7 hari terakhir
    private function _get_daily_revenue() {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $day_name = date('D', strtotime($date));

            $result = $this->db->select('SUM(total_amount) as total_revenue')
                               ->where('DATE(order_date)', $date)
                               ->where('status !=', 'cancelled')
                               ->get('orders')
                               ->row();
            
            $data['labels'][] = $day_name;
            $data['revenue'][] = (int)($result->total_revenue ?? 0);
        }
        return $data;
    }
    
    // Ambil 5 kategori teratas berdasarkan kuantitas penjualan
    private function _get_category_sales() {
        $result = $this->db->select('categories.name, SUM(order_items.quantity) as total_qty')
                           ->from('order_items')
                           ->join('products', 'products.id = order_items.product_id')
                           ->join('categories', 'categories.id = products.category_id')
                           ->group_by('categories.name')
                           ->order_by('total_qty', 'DESC')
                           ->limit(5)
                           ->get()
                           ->result();
                           
        $data = ['labels' => [], 'quantities' => []];
        foreach ($result as $row) {
            $data['labels'][] = $row->name;
            $data['quantities'][] = (int)$row->total_qty;
        }
        return $data;
    }
}