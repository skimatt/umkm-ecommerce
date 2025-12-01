<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[70vh]">

    <!-- BREADCRUMB & HEADER -->
    <div class="mb-8">
      <a href="<?= base_url('profile/orders') ?>"
        class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors mb-4 group">
        <div
          class="mr-2 p-1 rounded-md bg-white border border-slate-200 group-hover:border-indigo-200 group-hover:bg-indigo-50 transition-all">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </div>
        Kembali ke Riwayat
      </a>
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
            Pesanan <span class="font-mono text-indigo-600">#<?= $order->order_number ?></span>
          </h1>
          <p class="text-sm text-slate-500 mt-1">
            Dibuat pada <?= date('d F Y, H:i', strtotime($order->order_date)) ?> WIB
          </p>
        </div>

        <!-- Status Badge Besar -->
        <?php 
                    $statusRaw = strtolower($order->status ?? 'pending');
                    $badges = [
                        'pending'    => ['bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'icon' => 'clock', 'label' => 'Menunggu Pembayaran'],
                        'confirmed'  => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => 'check-circle-2', 'label' => 'Dikonfirmasi'],
                        'processing' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 'icon' => 'package', 'label' => 'Sedang Diproses'],
                        'shipped'    => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'icon' => 'truck', 'label' => 'Dalam Pengiriman'],
                        'completed'  => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'icon' => 'check-circle', 'label' => 'Selesai'],
                        'cancelled'  => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => 'x-circle', 'label' => 'Dibatalkan'],
                    ];
                    $badge = $badges[$statusRaw] ?? $badges['pending'];
                ?>
        <div
          class="inline-flex items-center px-4 py-2 rounded-full <?= $badge['bg'] ?> <?= $badge['text'] ?> border border-white shadow-sm">
          <i data-lucide="<?= $badge['icon'] ?>" class="w-5 h-5 mr-2"></i>
          <span class="font-bold text-sm uppercase tracking-wide"><?= $badge['label'] ?></span>
        </div>
      </div>
    </div>

    <!-- GRID LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- KOLOM KIRI (Progress & Items) -->
      <div class="lg:col-span-2 space-y-8">

        <!-- 1. ORDER PROGRESS TIMELINE -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
          <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
            <i data-lucide="activity" class="w-5 h-5 text-indigo-500"></i> Lacak Status
          </h2>

          <!-- Simple Logic Timeline -->
          <div class="relative">
            <div class="absolute left-3 top-0 bottom-0 w-0.5 bg-slate-100"></div>

            <!-- Step 1: Created -->
            <div class="relative flex items-start mb-6 group">
              <div class="flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 ring-4 ring-white z-10">
                <i data-lucide="check" class="w-3 h-3 text-white"></i>
              </div>
              <div class="ml-4">
                <h3 class="text-sm font-bold text-slate-900">Pesanan Dibuat</h3>
                <p class="text-xs text-slate-500 mt-0.5"><?= date('d M Y, H:i', strtotime($order->order_date)) ?></p>
              </div>
            </div>

            <!-- Step 2: Payment/Confirm -->
            <div class="relative flex items-start mb-6 group">
              <div
                class="flex items-center justify-center w-6 h-6 rounded-full <?= ($statusRaw != 'pending' && $statusRaw != 'cancelled') ? 'bg-indigo-600' : 'bg-slate-200' ?> ring-4 ring-white z-10">
                <i data-lucide="<?= ($statusRaw != 'pending' && $statusRaw != 'cancelled') ? 'check' : 'circle' ?>"
                  class="w-3 h-3 text-white"></i>
              </div>
              <div class="ml-4">
                <h3
                  class="text-sm font-bold <?= ($statusRaw != 'pending' && $statusRaw != 'cancelled') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Pembayaran Dikonfirmasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Menunggu verifikasi admin.</p>
              </div>
            </div>

            <!-- Step 3: Shipping/Process -->
            <div class="relative flex items-start mb-6 group">
              <div
                class="flex items-center justify-center w-6 h-6 rounded-full <?= ($statusRaw == 'shipped' || $statusRaw == 'completed') ? 'bg-indigo-600' : 'bg-slate-200' ?> ring-4 ring-white z-10">
                <i data-lucide="truck" class="w-3 h-3 text-white"></i>
              </div>
              <div class="ml-4">
                <h3
                  class="text-sm font-bold <?= ($statusRaw == 'shipped' || $statusRaw == 'completed') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Dalam Pengiriman</h3>
                <?php if($statusRaw == 'shipped' || $statusRaw == 'completed'): ?>
                <p class="text-xs text-indigo-600 font-mono mt-0.5 bg-indigo-50 px-2 py-0.5 rounded inline-block">Resi:
                  JP1234567890 (Contoh)</p>
                <?php endif; ?>
              </div>
            </div>

            <!-- Step 4: Completed -->
            <div class="relative flex items-start group">
              <div
                class="flex items-center justify-center w-6 h-6 rounded-full <?= ($statusRaw == 'completed') ? 'bg-emerald-500' : 'bg-slate-200' ?> ring-4 ring-white z-10">
                <i data-lucide="package-check" class="w-3 h-3 text-white"></i>
              </div>
              <div class="ml-4">
                <h3 class="text-sm font-bold <?= ($statusRaw == 'completed') ? 'text-slate-900' : 'text-slate-400' ?>">
                  Pesanan Selesai</h3>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. ORDER ITEMS -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="font-bold text-slate-800 flex items-center gap-2">
              <i data-lucide="shopping-bag" class="w-4 h-4 text-indigo-500"></i> Daftar Produk
            </h2>
          </div>
          <div class="divide-y divide-slate-100">
            <?php foreach($items as $item): ?>
            <div class="p-6 flex items-start gap-4">
              <!-- Product Image Placeholder -->
              <div
                class="w-16 h-16 bg-slate-100 rounded-lg border border-slate-200 flex-shrink-0 flex items-center justify-center text-slate-400">
                <i data-lucide="image" class="w-6 h-6"></i>
              </div>

              <div class="flex-1">
                <div class="flex justify-between items-start">
                  <div>
                    <h4 class="text-sm font-bold text-slate-900"><?= $item->product_name ?></h4>
                    <p class="text-xs text-slate-500 mt-1">Qty: <?= $item->quantity ?></p>
                  </div>
                  <p class="text-sm font-bold text-slate-900">
                    Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                  </p>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 3. SHIPPING INFO -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
          <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i data-lucide="map-pin" class="w-5 h-5 text-indigo-500"></i> Info Pengiriman
          </h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Penerima</p>
              <p class="text-sm font-bold text-slate-800"><?= $order->customer_name ?></p>
              <p class="text-sm text-slate-600 mt-0.5"><?= $order->customer_phone ?></p>
            </div>
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat Tujuan</p>
              <p class="text-sm text-slate-600 leading-relaxed"><?= nl2br($order->customer_address) ?></p>
            </div>
          </div>
          <?php if($order->note): ?>
          <div class="mt-6 pt-4 border-t border-slate-100">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Catatan</p>
            <p class="text-sm text-slate-600 italic bg-slate-50 p-3 rounded-lg border border-slate-100">
              "<?= $order->note ?>"
            </p>
          </div>
          <?php endif; ?>
        </div>

      </div>

      <!-- KOLOM KANAN (Payment & Summary) -->
      <div class="lg:col-span-1 space-y-6">

        <!-- PAYMENT SUMMARY CARD -->
        <div class="bg-white rounded-2xl shadow-lg shadow-slate-100 border border-slate-200 p-6 sticky top-8">
          <h2 class="text-lg font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100">Rincian Pembayaran</h2>

          <div class="space-y-3 text-sm mb-6">
            <div class="flex justify-between text-slate-600">
              <span>Subtotal Produk</span>
              <span>Rp <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-slate-600">
              <span>Biaya Pengiriman</span>
              <span>Rp <?= number_format($order->shipping_cost, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-dashed border-slate-200">
              <span class="font-bold text-slate-900">Total Tagihan</span>
              <span class="font-extrabold text-xl text-indigo-600">Rp
                <?= number_format($order->total_amount, 0, ',', '.') ?></span>
            </div>
          </div>

          <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">Metode Pembayaran</p>
            <div class="flex items-center gap-2">
              <?php if($order->payment_method == 'transfer'): ?>
              <i data-lucide="landmark" class="w-4 h-4 text-indigo-500"></i>
              <span class="text-sm font-bold text-slate-800">Transfer Bank</span>
              <?php else: ?>
              <i data-lucide="banknote" class="w-4 h-4 text-emerald-500"></i>
              <span class="text-sm font-bold text-slate-800">Cash on Delivery (COD)</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- ACTION IF PENDING & TRANSFER -->
          <?php if($statusRaw == 'pending' && $order->payment_method == 'transfer'): ?>
          <div class="mt-6">
            <div class="bg-amber-50 border border-amber-100 rounded-xl p-4 mb-4">
              <p class="text-xs text-amber-700 font-medium mb-2">Silakan transfer ke:</p>
              <p class="text-sm font-bold text-slate-800 font-mono"><?= $settings->bank_name ?? 'BANK ABC' ?></p>
              <p class="text-lg font-extrabold text-indigo-600 font-mono tracking-wide">
                <?= $settings->bank_account ?? '123-456-789' ?></p>
              <p class="text-xs text-slate-500 mt-1">a.n. <?= $settings->bank_owner ?? 'Admin' ?></p>
            </div>

            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings->contact_phone ?? '628123456789') ?>?text=Konfirmasi%20Pesanan%20%23<?= $order->order_number ?>"
              target="_blank"
              class="block w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold text-center rounded-xl transition shadow-lg shadow-emerald-500/20">
              <i data-lucide="message-circle" class="w-4 h-4 inline mr-1"></i> Konfirmasi via WA
            </a>
          </div>
          <?php endif; ?>

          <!-- ACTION IF SHIPPED -->
          <?php if($statusRaw == 'shipped'): ?>
          <div class="mt-6">
            <button
              class="block w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold text-center rounded-xl transition shadow-lg shadow-indigo-500/20">
              <i data-lucide="package-check" class="w-4 h-4 inline mr-1"></i> Pesanan Diterima
            </button>
          </div>
          <?php endif; ?>

        </div>

        <!-- HELP -->
        <div class="text-center">
          <p class="text-xs text-slate-400">
            Butuh bantuan? <a href="#" class="text-indigo-500 hover:underline">Hubungi Admin</a>
          </p>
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