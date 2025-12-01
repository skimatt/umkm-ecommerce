<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-800">Daftar Pesanan Masuk</h1>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-600">
      <thead class="bg-gray-50 text-gray-900 font-semibold uppercase text-xs">
        <tr>
          <th class="px-6 py-4">ID Pesanan</th>
          <th class="px-6 py-4">Pelanggan</th>
          <th class="px-6 py-4">Total Belanja</th>
          <th class="px-6 py-4">Resi/UserID</th> <!-- Kolom Baru -->
          <th class="px-6 py-4 text-center">Status</th>
          <th class="px-6 py-4 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if (!empty($orders)): ?>
        <?php foreach($orders as $order): ?>
        <tr class="hover:bg-gray-50 transition">
          <td class="px-6 py-4 font-medium text-gray-900">
            #<?= $order->order_number ?>
            <div class="text-xs text-gray-400 mt-1"><?= date('d M Y H:i', strtotime($order->order_date)) ?></div>
          </td>
          <td class="px-6 py-4">
            <div class="font-medium text-gray-900"><?= $order->customer_name ?></div>
            <div class="text-xs text-gray-400"><?= $order->customer_email ?></div>
          </td>
          <td class="px-6 py-4 font-bold text-gray-900">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></td>

          <!-- Kolom Detail Tambahan (Resi/User ID) -->
          <td class="px-6 py-4 text-xs">
            <?php if ($order->tracking_number): ?>
            <div class="font-medium text-green-600">Resi: <?= $order->tracking_number ?></div>
            <?php else: ?>
            <div class="text-gray-500">Resi: N/A</div>
            <?php endif; ?>
            <?php if ($order->user_id): ?>
            <div class="text-gray-400 mt-1">User ID: <?= $order->user_id ?></div>
            <?php endif; ?>
          </td>

          <td class="px-6 py-4 text-center">
            <?php 
                            $status_color = [
                                'pending'    => 'bg-yellow-100 text-yellow-700',
                                'confirmed'  => 'bg-blue-100 text-blue-700',
                                'processing' => 'bg-indigo-100 text-indigo-700',
                                'shipped'    => 'bg-green-100 text-green-700',
                                'completed'  => 'bg-teal-100 text-teal-700',
                                'cancelled'  => 'bg-red-100 text-red-700',
                            ];
                            $cls = isset($status_color[$order->status]) ? $status_color[$order->status] : 'bg-gray-100 text-gray-700';
                            ?>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?= $cls ?>">
              <?= $order->status ?>
            </span>
          </td>
          <td class="px-6 py-4 text-right">
            <a href="<?= base_url('orders/detail/'.$order->order_number) ?>"
              class="text-brand-600 hover:text-brand-800 p-2 rounded-lg bg-brand-50/50 hover:bg-brand-100 transition"
              title="Lihat Detail">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="p-8 text-center text-gray-400">Belum ada pesanan yang masuk.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>