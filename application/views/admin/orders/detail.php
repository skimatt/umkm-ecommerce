<div class="mb-6 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan #<?= $order->order_number ?></h1>
  <a href="<?= base_url('orders') ?>" class="text-sm text-gray-600 hover:text-brand-600 flex items-center gap-1">
    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Pesanan
  </a>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{ openResiModal: false }">

  <!-- Kolom Kiri (Status & Aksi Cepat) -->
  <div class="lg:col-span-1 space-y-6">

    <!-- Kartu Aksi Cepat -->
    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm sticky top-6">
      <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Aksi Pesanan</h3>

      <?php 
            $status_list = [
                'pending' => 'Menunggu Konfirmasi', 
                'confirmed' => 'Konfirmasi diterima',
                'processing' => 'Sedang Diproses/Packing', 
                'shipped' => 'Sudah Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan'
            ];
            $current_status = $order->status;
            $current_label = $status_list[$current_status] ?? 'Tidak Diketahui';

            $status_color = [
                'pending'    => 'bg-yellow-100 text-yellow-700',
                'confirmed'  => 'bg-blue-100 text-blue-700',
                'processing' => 'bg-indigo-100 text-indigo-700',
                'shipped'    => 'bg-green-100 text-green-700',
                'completed'  => 'bg-teal-100 text-teal-700',
                'cancelled'  => 'bg-red-100 text-red-700',
            ];
            $cls = $status_color[$current_status] ?? 'bg-gray-100 text-gray-700';
            ?>

      <div class="mb-4 text-center">
        <p class="text-sm text-gray-500 mb-2">Status Saat Ini:</p>
        <span class="px-4 py-2 rounded-full text-md font-bold uppercase <?= $cls ?> shadow-md">
          <?= $current_label ?>
        </span>
      </div>

      <div class="space-y-3 mt-6">

        <!-- AKSI 1: Konfirmasi Pembayaran (Hanya jika status PENDING) -->
        <?php if ($current_status == 'pending'): ?>
        <a href="<?= base_url('orders/confirm_payment/' . $order->id) ?>"
          class="w-full flex items-center justify-center gap-2 py-2 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition"
          onclick="return confirm('Tandai pesanan ini sebagai pembayaran diterima (CONFIRMED)?')">
          <i data-lucide="wallet" class="w-4 h-4"></i> Tandai Diterima
        </a>
        <?php endif; ?>

        <!-- AKSI 2: Proses/Packing (Hanya jika status CONFIRMED) -->
        <?php if ($current_status == 'confirmed'): ?>
        <a href="<?= base_url('orders/update_status/' . $order->id) ?>"
          class="w-full flex items-center justify-center gap-2 py-2 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition"
          onclick="return confirm('Ubah status menjadi Diproses/Packing?')">
          <i data-lucide="package-plus" class="w-4 h-4"></i> Proses Pesanan
        </a>
        <?php endif; ?>

        <!-- AKSI 3: Input Resi Pengiriman (Hanya jika status PROCESSING) -->
        <?php if ($current_status == 'processing'): ?>
        <button type="button" @click="openResiModal = true"
          class="w-full flex items-center justify-center gap-2 py-2 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-green-600 hover:bg-green-700 transition">
          <i data-lucide="send" class="w-4 h-4"></i> Input Resi & Kirim
        </button>
        <?php endif; ?>

        <!-- Dropdown Status Umum -->
        <h4 class="text-base font-semibold text-gray-700 pt-3 border-t mt-3 mb-3">Ubah Status Lain</h4>
        <form action="<?= base_url('orders/update_status/' . $order->id) ?>" method="POST">
          <select name="status" required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-brand-500 focus:border-brand-500 transition mb-3">
            <?php foreach($status_list as $key => $label): ?>
            <option value="<?= $key ?>" <?= $current_status == $key ? 'selected' : '' ?>>
              <?= $label ?> (<?= strtoupper($key) ?>)
            </option>
            <?php endforeach; ?>
          </select>
          <button type="submit"
            class="w-full bg-slate-900 text-white py-2 px-4 rounded-lg hover:bg-slate-800 transition flex justify-center items-center gap-2">
            <i data-lucide="refresh-ccw" class="w-4 h-4"></i> Update Status
          </button>
        </form>
      </div>
    </div>

    <!-- Kartu Info Customer -->
    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
      <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informasi Pelanggan</h3>
      <div class="space-y-3 text-sm">
        <div class="flex items-center gap-3">
          <i data-lucide="user" class="w-5 h-5 text-brand-600 flex-shrink-0"></i>
          <span class="font-medium text-gray-900"><?= $order->customer_name ?></span>
        </div>
        <div class="flex items-center gap-3">
          <i data-lucide="mail" class="w-5 h-5 text-brand-600 flex-shrink-0"></i>
          <span class="text-gray-700"><?= $order->customer_email ?></span>
        </div>
        <div class="flex items-center gap-3">
          <i data-lucide="phone" class="w-5 h-5 text-brand-600 flex-shrink-0"></i>
          <span class="text-gray-700"><?= $order->customer_phone ?></span>
        </div>
        <div class="flex items-start gap-3">
          <i data-lucide="map-pin" class="w-5 h-5 text-brand-600 flex-shrink-0 mt-1"></i>
          <span class="text-gray-700"><?= nl2br($order->customer_address) ?></span>
        </div>
        <?php if ($order->note): ?>
        <div class="pt-3 border-t">
          <p class="font-medium text-gray-700">Catatan Pelanggan:</p>
          <p class="text-xs text-gray-500 italic mt-1 bg-gray-50 p-3 rounded-lg border"><?= $order->note ?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Kolom Kanan (Item Pesanan & Ringkasan) -->
  <div class="lg:col-span-2">

    <!-- Kartu Resi (Hanya tampil jika sudah ada) -->
    <?php if ($order->tracking_number): ?>
    <div class="bg-green-50 p-4 rounded-xl border border-green-200 shadow-md mb-6">
      <h3 class="text-lg font-bold text-green-700 flex items-center gap-2">
        <i data-lucide="truck" class="w-5 h-5"></i> Nomor Resi
      </h3>
      <p class="text-2xl font-extrabold text-gray-900 mt-1"><?= $order->tracking_number ?></p>
      <p class="text-sm text-green-600">Pesanan ini sudah dikirim.</p>
    </div>
    <?php endif; ?>

    <!-- Kartu Item Pesanan -->
    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm mb-6">
      <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Daftar Produk Dipesan</h3>
      <div class="space-y-4">
        <?php foreach($items as $item): ?>
        <div class="flex justify-between items-start border-b border-gray-100 pb-3">
          <div class="flex items-start gap-4">
            <div
              class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-xs flex-shrink-0">
              <i data-lucide="package" class="w-5 h-5"></i>
            </div>
            <div>
              <p class="font-semibold text-gray-900"><?= $item->product_name ?></p>
              <p class="text-sm text-gray-500">
                <?= $item->quantity ?> x Rp <?= number_format($item->price, 0, ',', '.') ?>
              </p>
            </div>
          </div>
          <div class="text-right">
            <p class="font-bold text-gray-900">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Kartu Ringkasan Pembayaran -->
    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
      <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Ringkasan Pembayaran</h3>
      <div class="space-y-3">
        <div class="flex justify-between text-gray-600">
          <span>Subtotal Produk</span>
          <span>Rp <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
        </div>
        <div class="flex justify-between text-gray-600">
          <span>Biaya Pengiriman</span>
          <span>Rp <?= number_format($order->shipping_cost, 0, ',', '.') ?></span>
        </div>
        <div class="border-t border-dashed border-gray-200 my-3"></div>
        <div class="flex justify-between text-xl font-bold text-gray-900">
          <span>TOTAL TAGIHAN</span>
          <span class="text-brand-600">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
        </div>
        <p class="text-xs text-gray-500 text-right">Metode Pembayaran: <?= strtoupper($order->payment_method) ?></p>
      </div>
    </div>

  </div>

</div>

<!-- MODAL INPUT RESI -->
<div x-show="openResiModal" x-cloak
  class="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 z-50">
  <div @click.outside="openResiModal = false" class="bg-white rounded-xl shadow-2xl w-full max-w-md">
    <form action="<?= base_url('orders/update_resi/' . $order->id) ?>" method="POST">
      <div class="p-6 border-b">
        <h3 class="text-xl font-bold text-gray-800">Input Nomor Resi</h3>
        <p class="text-sm text-gray-500">Nomor resi diperlukan untuk mengubah status menjadi 'Shipped'.</p>
      </div>

      <div class="p-6">
        <label for="tracking_number" class="block text-sm font-medium text-gray-700 mb-2">Nomor Resi Pengiriman
          *</label>
        <input type="text" id="tracking_number" name="tracking_number" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
          placeholder="JNE123456789">
      </div>

      <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3 rounded-b-xl">
        <button type="button" @click="openResiModal = false"
          class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-100 transition">
          Batal
        </button>
        <button type="submit"
          class="py-2 px-4 border border-transparent rounded-lg text-sm font-medium text-white bg-green-600 hover:bg-green-700 transition">
          Simpan & Kirim
        </button>
      </div>
    </form>
  </div>
</div>