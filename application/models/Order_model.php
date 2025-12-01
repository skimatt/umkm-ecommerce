<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    // --- LOGIKA CHECKOUT (CUSTOMER) ---

    public function create_order($data_order, $cart_contents) {
        // Mulai Transaksi (Agar aman jika ada error di tengah jalan)
        $this->db->trans_start();

        // 1. Simpan Data Utama Pesanan (Tabel orders)
        $this->db->insert('orders', $data_order);
        $order_id = $this->db->insert_id();

        // 2. Siapkan Data Detail Item (Tabel order_items)
        $data_items = [];
        foreach ($cart_contents as $item) {
            $data_items[] = [
                'order_id'     => $order_id,
                'product_id'   => $item['id'],
                'product_name' => $item['name'],
                'price'        => $item['price'],
                'quantity'     => $item['qty'],
                'subtotal'     => $item['subtotal']
            ];

            // 3. Kurangi Stok Produk Secara Otomatis
            $this->db->set('stock', 'stock - ' . $item['qty'], FALSE);
            $this->db->where('id', $item['id']);
            $this->db->update('products');
        }

        // 4. Simpan Batch ke Tabel order_items
        $this->db->insert_batch('order_items', $data_items);

        // Selesaikan Transaksi
        $this->db->trans_complete();

        // Cek status transaksi
        if ($this->db->trans_status() === FALSE) {
            return false; // Gagal
        } else {
            return $order_id; // Berhasil, kembalikan ID Order
        }
    }

    public function get_order_by_invoice($invoice) {
        return $this->db->get_where('orders', ['order_number' => $invoice])->row();
    }

    // Untuk Halaman "Pesanan Saya" (Customer)
    public function get_orders_by_email($email) {
        $this->db->order_by('order_date', 'DESC');
        return $this->db->get_where('orders', ['customer_email' => $email])->result();
    }

    // Ambil Detail Barang per Pesanan (Untuk Invoice/Detail)
    public function get_order_items($order_id) {
        return $this->db->get_where('order_items', ['order_id' => $order_id])->result();
    }

    // --- LOGIKA ADMIN (DASHBOARD) ---

    // Ambil Semua Pesanan
    public function get_all_orders($limit = null, $offset = 0) {
        $this->db->order_by('order_date', 'DESC');
        if($limit) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get('orders')->result();
    }

    // Hitung Total Pesanan (Untuk Paginasi Admin)
    public function count_all_orders() {
        return $this->db->count_all('orders');
    }

    // Update Status Pesanan (Pending -> Process -> Done)
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('orders', ['status' => $status]);
    }

    // Statistik Dashboard Admin
    public function get_dashboard_stats() {
        return [
            'total_orders'   => $this->db->count_all('orders'),
            'total_products' => $this->db->count_all('products'),
            'pending_orders' => $this->db->where('status', 'pending')->count_all_results('orders'),
            'income'         => $this->db->select_sum('total_amount')->where('status !=', 'cancelled')->get('orders')->row()->total_amount
        ];
    }
}