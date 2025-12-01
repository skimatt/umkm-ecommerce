<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[70vh]">

    <!-- 1. HEADER & NAVIGATION -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <a href="<?= base_url('trace') ?>"
          class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors mb-2 group">
          <div
            class="mr-2 p-1 rounded-md bg-white border border-slate-200 group-hover:border-indigo-200 group-hover:bg-indigo-50 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
          </div>
          Cari Pesanan Lain
        </a>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
          Lacak Pesanan <span class="font-mono text-indigo-600 ml-1">#<?= $order->order_number ?></span>
        </h1>
      </div>

      <!-- Action Button (Optional: Print/Help) -->
      <button onclick="window.print()"
        class="hidden sm:inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition shadow-sm">
        <i data-lucide="printer" class="w-4 h-4 mr-2"></i> Cetak Bukti
      </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- KOLOM KIRI: STATUS & TIMELINE (Utama) -->
      <div class="lg:col-span-2 space-y-8">

        <!-- CARD 1: STATUS SAAT INI -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 relative overflow-hidden">
          <!-- Dekorasi Background -->
          <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-full -mr-8 -mt-8 z-0 pointer-events-none">
          </div>

          <h2 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4 relative z-10">Status Terkini</h2>

          <?php 
                        $status_data = [
                            'pending'    => ['color' => 'bg-amber-50 text-amber-700 border-amber-100', 'icon' => 'clock', 'label' => 'Menunggu Pembayaran'],
                            'confirmed'  => ['color' => 'bg-blue-50 text-blue-700 border-blue-100', 'icon' => 'check-circle-2', 'label' => 'Dikonfirmasi'],
                            'processing' => ['color' => 'bg-indigo-50 text-indigo-700 border-indigo-100', 'icon' => 'package', 'label' => 'Sedang Diproses'],
                            'shipped'    => ['color' => 'bg-purple-50 text-purple-700 border-purple-100', 'icon' => 'truck', 'label' => 'Dalam Pengiriman'],
                            'completed'  => ['color' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'icon' => 'check-circle', 'label' => 'Selesai'],
                            'cancelled'  => ['color' => 'bg-red-50 text-red-700 border-red-100', 'icon' => 'x-circle', 'label' => 'Dibatalkan'],
                        ];
                        $current_status = strtolower($order->status);
                        $style = $status_data[$current_status] ?? $status_data['pending'];
                    ?>

          <div class="flex flex-col sm:flex-row sm:items-center gap-4 relative z-10">
            <div class="inline-flex items-center px-4 py-3 rounded-xl border <?= $style['color'] ?>">
              <i data-lucide="<?= $style['icon'] ?>" class="w-6 h-6 mr-3"></i>
              <span class="text-lg font-bold uppercase tracking-wide"><?= $style['label'] ?></span>
            </div>
            <div class="text-sm text-slate-500">
              <p>Terakhir diperbarui:</p>
              <p class="font-medium text-slate-800">
                <?= date('d F Y, H:i', strtotime($order->updated_at ?? $order->order_date)) ?> WIB</p>
            </div>
          </div>
        </div>

        <!-- CARD 2: TIMELINE PERJALANAN -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
          <h2 class="text-lg font-bold text-slate-900 mb-6 pb-2 border-b border-slate-100 flex items-center gap-2">
            <i data-lucide="git-commit" class="w-5 h-5 text-indigo-500"></i> Perjalanan Paket
          </h2>

          <div class="relative pl-2">
            <!-- Garis Vertikal -->
            <div class="absolute left-[11px] top-2 bottom-4 w-0.5 bg-slate-200"></div>

            <!-- 1. Pesanan Dibuat -->
            <div class="relative flex gap-6 pb-8 group">
              <div
                class="relative z-10 flex items-center justify-center w-6 h-6 bg-indigo-600 rounded-full ring-4 ring-white shrink-0">
                <i data-lucide="check" class="w-3 h-3 text-white"></i>
              </div>
              <div>
                <h3 class="text-sm font-bold text-slate-900">Pesanan Dibuat</h3>
                <p class="text-xs text-slate-500 mt-1">Pesanan berhasil masuk ke sistem kami.</p>
                <time
                  class="text-xs font-mono text-slate-400 mt-1 block"><?= date('d M Y, H:i', strtotime($order->order_date)) ?></time>
              </div>
            </div>

            <!-- 2. Konfirmasi -->
            <div class="relative flex gap-6 pb-8 group">
              <div
                class="relative z-10 flex items-center justify-center w-6 h-6 rounded-full ring-4 ring-white shrink-0 
                                <?= ($current_status != 'pending' && $current_status != 'cancelled') ? 'bg-indigo-600' : 'bg-slate-200' ?>">
                <i data-lucide="<?= ($current_status != 'pending' && $current_status != 'cancelled') ? 'check' : 'circle' ?>"
                  class="w-3 h-3 text-white"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-bold <?= ($current_status != 'pending') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Verifikasi Pembayaran</h3>
                <p class="text-xs text-slate-500 mt-1">Pembayaran sedang/telah diverifikasi oleh admin.</p>
              </div>
            </div>

            <!-- 3. Diproses -->
            <div class="relative flex gap-6 pb-8 group">
              <div
                class="relative z-10 flex items-center justify-center w-6 h-6 rounded-full ring-4 ring-white shrink-0 
                                <?= ($current_status == 'processing' || $current_status == 'shipped' || $current_status == 'completed') ? 'bg-indigo-600' : 'bg-slate-200' ?>">
                <i data-lucide="package" class="w-3 h-3 text-white"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-bold <?= ($current_status == 'processing' || $current_status == 'shipped' || $current_status == 'completed') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Diproses & Dikemas</h3>
                <p class="text-xs text-slate-500 mt-1">Tim gudang menyiapkan barang Anda.</p>
              </div>
            </div>

            <!-- 4. Dikirim -->
            <div class="relative flex gap-6 pb-8 group">
              <div
                class="relative z-10 flex items-center justify-center w-6 h-6 rounded-full ring-4 ring-white shrink-0 
                                <?= ($current_status == 'shipped' || $current_status == 'completed') ? 'bg-indigo-600' : 'bg-slate-200' ?>">
                <i data-lucide="truck" class="w-3 h-3 text-white"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-bold <?= ($current_status == 'shipped' || $current_status == 'completed') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Dalam Pengiriman</h3>
                <p class="text-xs text-slate-500 mt-1">Paket diserahkan ke kurir logistik.</p>
                <?php if(($current_status == 'shipped' || $current_status == 'completed') && !empty($order->tracking_number)): ?>
                <div class="mt-2 inline-flex items-center px-3 py-1.5 bg-indigo-50 border border-indigo-100 rounded-lg">
                  <span class="text-xs text-slate-500 mr-2">No. Resi:</span>
                  <span
                    class="text-sm font-mono font-bold text-indigo-700 select-all"><?= $order->tracking_number ?></span>
                  <i data-lucide="copy" class="w-3 h-3 ml-2 text-indigo-400 cursor-pointer hover:text-indigo-600"></i>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- 5. Selesai -->
            <div class="relative flex gap-6 group">
              <div class="relative z-10 flex items-center justify-center w-6 h-6 rounded-full ring-4 ring-white shrink-0 
                                <?= ($current_status == 'completed') ? 'bg-emerald-500' : 'bg-slate-200' ?>">
                <i data-lucide="home" class="w-3 h-3 text-white"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-bold <?= ($current_status == 'completed') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Pesanan Selesai</h3>
                <p class="text-xs text-slate-500 mt-1">Paket telah diterima dengan baik.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- CARD 3: DETAIL ITEM -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="font-bold text-slate-800 flex items-center gap-2">
              <i data-lucide="shopping-bag" class="w-4 h-4 text-indigo-500"></i> Barang yang Dibeli
            </h2>
          </div>
          <div class="divide-y divide-slate-100">
            <?php foreach($items as $item): ?>
            <div class="p-6 flex items-start gap-4">
              <div
                class="w-16 h-16 bg-slate-100 rounded-lg border border-slate-200 flex-shrink-0 flex items-center justify-center text-slate-400 overflow-hidden">
                <!-- Placeholder jika tidak ada gambar di array items, bisa disesuaikan -->
                <i data-lucide="image" class="w-6 h-6"></i>
              </div>
              <div class="flex-1">
                <div class="flex justify-between items-start">
                  <div>
                    <h4 class="text-sm font-bold text-slate-900"><?= $item->product_name ?></h4>
                    <p class="text-xs text-slate-500 mt-1">Jumlah: <?= $item->quantity ?> pcs</p>
                  </div>
                  <p class="text-sm font-bold text-slate-900 font-mono">
                    Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                  </p>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

      </div>

      <!-- KOLOM KANAN: INFO PENGIRIMAN & BIAYA -->
      <div class="lg:col-span-1 space-y-6">

        <!-- CARD: ALAMAT -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
          <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-indigo-500"></i> Info Pengiriman
          </h2>

          <div class="space-y-4">
            <div>
              <p class="text-xs text-slate-400 font-bold uppercase">Penerima</p>
              <p class="text-sm font-bold text-slate-800"><?= $order->customer_name ?></p>
              <p class="text-xs text-slate-500"><?= $order->customer_email ?></p>
              <p class="text-xs text-slate-500"><?= $order->customer_phone ?></p>
            </div>
            <div>
              <p class="text-xs text-slate-400 font-bold uppercase">Alamat Tujuan</p>
              <p class="text-sm text-slate-600 leading-relaxed mt-1 bg-slate-50 p-3 rounded-lg border border-slate-100">
                <?= nl2br($order->customer_address) ?>
              </p>
            </div>
          </div>
        </div>

        <!-- CARD: RINGKASAN BIAYA -->
        <div class="bg-indigo-50 rounded-2xl shadow-sm border border-indigo-100 p-6">
          <h2 class="text-sm font-bold text-indigo-900 uppercase tracking-wider mb-4 border-b border-indigo-200 pb-2">
            Ringkasan Biaya
          </h2>

          <div class="space-y-3 text-sm mb-4">
            <div class="flex justify-between text-indigo-800/70">
              <span>Total Harga Produk</span>
              <!-- Hitung manual subtotal jika tidak ada di variabel order -->
              <span>Rp <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-indigo-800/70">
              <span>Ongkos Kirim</span>
              <span>Rp <?= number_format($order->shipping_cost, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-indigo-800/70">
              <span>Metode Bayar</span>
              <span class="font-bold uppercase"><?= $order->payment_method ?></span>
            </div>
          </div>

          <div class="pt-4 border-t border-dashed border-indigo-200 flex justify-between items-end">
            <span class="text-sm font-bold text-indigo-900">Total Tagihan</span>
            <span class="text-xl font-extrabold text-indigo-700">Rp
              <?= number_format($order->total_amount, 0, ',', '.') ?></span>
          </div>
        </div>

        <!-- BANTUAN -->
        <div class="text-center">
          <p class="text-xs text-slate-400 mb-2">Ada masalah dengan pesanan ini?</p>
          <a href="https://wa.me/628123456789" target="_blank"
            class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
            <i data-lucide="message-circle" class="w-4 h-4 mr-1"></i> Hubungi Admin
          </a>
        </div>

      </div>

    </div>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>