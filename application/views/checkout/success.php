<div class="bg-slate-50 min-h-screen flex flex-col justify-center py-12 font-sans sm:px-6 lg:px-8">

  <div class="max-w-3xl mx-auto w-full">

    <!-- SUCCESS CARD -->
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">

      <!-- 1. HEADER SUCCESS -->
      <div class="pt-12 pb-8 text-center px-6 bg-white relative overflow-hidden">
        <!-- Confetti/Decor (Optional CSS only) -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full opacity-50 pointer-events-none">
          <div class="absolute top-10 left-10 w-4 h-4 bg-yellow-400 rounded-full opacity-60 animate-bounce"></div>
          <div class="absolute top-20 right-20 w-3 h-3 bg-indigo-400 rounded-full opacity-60 animate-pulse"></div>
        </div>

        <div
          class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-emerald-100 mb-6 animate-[bounce_2s_infinite]">
          <i data-lucide="check" class="h-12 w-12 text-emerald-600 stroke-[3px]"></i>
        </div>

        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Pesanan Berhasil!</h1>
        <p class="text-slate-500 text-lg">Terima kasih telah berbelanja di <?= $settings->store_name ?? 'Toko Kami' ?>.
        </p>

        <div
          class="mt-6 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-sm font-mono">
          <span>Order ID:</span>
          <span class="font-bold text-slate-900 tracking-wider">#<?= $order->order_number ?></span>
        </div>
      </div>

      <!-- 2. DETAIL GRID -->
      <div class="bg-slate-50/50 border-t border-b border-slate-100">
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-200">

          <!-- Kolom Kiri: Ringkasan Biaya -->
          <div class="p-8">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
              <i data-lucide="receipt" class="w-4 h-4 text-indigo-500"></i> Rincian Tagihan
            </h3>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between text-slate-600">
                <span>Subtotal Produk</span>
                <span class="font-medium">Rp
                  <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
              </div>
              <div class="flex justify-between text-slate-600">
                <span>Biaya Pengiriman</span>
                <span class="font-medium">Rp <?= number_format($order->shipping_cost, 0, ',', '.') ?></span>
              </div>
              <div class="pt-3 mt-3 border-t border-dashed border-slate-300 flex justify-between items-end">
                <span class="font-bold text-slate-800 text-base">Total Bayar</span>
                <span class="font-extrabold text-indigo-600 text-xl">Rp
                  <?= number_format($order->total_amount, 0, ',', '.') ?></span>
              </div>
            </div>
          </div>

          <!-- Kolom Kanan: Info Pengiriman -->
          <div class="p-8">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
              <i data-lucide="map-pin" class="w-4 h-4 text-indigo-500"></i> Dikirim Kepada
            </h3>
            <div class="text-sm text-slate-600 space-y-1">
              <p class="font-bold text-slate-800 text-base"><?= $order->customer_name ?></p>
              <p
                class="font-mono text-xs text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded inline-block mb-2">
                <?= $order->customer_phone ?>
              </p>
              <p class="leading-relaxed"><?= nl2br($order->customer_address) ?></p>
            </div>
          </div>

        </div>
      </div>

      <!-- 3. PAYMENT INSTRUCTIONS (Dynamic) -->
      <div class="p-8 bg-white">

        <?php if ($order->payment_method == 'transfer'): ?>
        <!-- TRANSFER BANK UI -->
        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-6 md:p-8 relative overflow-hidden">
          <div
            class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-amber-100 rounded-full opacity-50 blur-xl pointer-events-none">
          </div>

          <div class="relative z-10">
            <h2 class="text-xl font-bold text-amber-900 mb-2 flex items-center gap-2">
              <i data-lucide="alert-circle" class="w-5 h-5"></i> Menunggu Pembayaran
            </h2>
            <p class="text-amber-700/80 text-sm mb-6 max-w-lg">
              Mohon transfer tepat hingga 3 digit terakhir agar verifikasi berjalan otomatis.
            </p>

            <!-- Bank Card Look -->
            <div
              class="bg-white rounded-xl p-5 shadow-sm border border-amber-100 flex flex-col sm:flex-row items-center justify-between gap-4">
              <div class="text-center sm:text-left">
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                  <?= $settings->bank_name ?? 'BANK TRANSFER' ?></p>
                <div class="flex items-center justify-center sm:justify-start gap-2">
                  <p class="text-2xl font-mono font-bold text-slate-800" id="rek_number">
                    <?= $settings->bank_account ?? '1234567890' ?></p>
                  <button onclick="copyToClipboard('rek_number')"
                    class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                    title="Salin No Rek">
                    <i data-lucide="copy" class="w-4 h-4"></i>
                  </button>
                </div>
                <p class="text-sm text-slate-500 mt-1">A.n. <?= $settings->bank_owner ?? 'Admin Toko' ?></p>
              </div>

              <div class="text-right hidden sm:block">
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Nominal</p>
                <p class="text-xl font-bold text-indigo-600">Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
                </p>
              </div>
            </div>

            <!-- WA Confirmation Button -->
            <div class="mt-6">
              <a href="https://wa.me/<?= $wa_phone ?>?text=Halo%20Admin%2C%20saya%20ingin%20konfirmasi%20pembayaran%20pesanan%20%23<?= $order->order_number ?>%20sebesar%20Rp<?= number_format($order->total_amount,0,'','') ?>"
                target="_blank"
                class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700">
                Konfirmasi via WhatsApp
              </a>

            </div>
          </div>
        </div>

        <?php elseif ($order->payment_method == 'cod'): ?>
        <!-- COD UI -->
        <div
          class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6 md:p-8 text-center md:text-left relative overflow-hidden">
          <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
            <div
              class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm text-indigo-600 flex-shrink-0">
              <i data-lucide="truck" class="w-8 h-8"></i>
            </div>
            <div>
              <h2 class="text-xl font-bold text-indigo-900 mb-1">Siapkan Uang Tunai (COD)</h2>
              <p class="text-indigo-700/80 text-sm leading-relaxed max-w-lg">
                Pesanan Anda sedang diproses. Mohon siapkan uang tunai sebesar <strong class="text-indigo-900">Rp
                  <?= number_format($order->total_amount, 0, ',', '.') ?></strong> saat kurir tiba di lokasi Anda.
              </p>
              <p class="text-xs text-indigo-400 mt-3 flex items-center justify-center md:justify-start gap-1">
                <i data-lucide="info" class="w-3 h-3"></i> Admin akan menghubungi Anda untuk verifikasi.
              </p>
            </div>
          </div>
        </div>
        <?php endif; ?>

      </div>

      <!-- 4. FOOTER ACTION -->
      <div class="bg-slate-50 px-8 py-6 border-t border-slate-200 text-center">
        <a href="<?= base_url() ?>"
          class="inline-flex items-center text-slate-500 hover:text-slate-800 font-medium text-sm group transition">
          <i data-lucide="arrow-left" class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-1"></i>
          Kembali ke Halaman Utama
        </a>
      </div>

    </div>

    <!-- Additional Help Text -->
    <p class="text-center text-slate-400 text-xs mt-8">
      Butuh bantuan? <a href="#" class="text-indigo-500 hover:underline">Hubungi CS Kami</a>
    </p>

  </div>
</div>

<script>
// 1. Init Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}

// 2. Copy to Clipboard Function (UX Feature)
function copyToClipboard(elementId) {
  const text = document.getElementById(elementId).innerText;
  navigator.clipboard.writeText(text).then(() => {
    // Visual Feedback (Optional simple alert or toast)
    alert("Nomor rekening berhasil disalin!");
  }).catch(err => {
    console.error('Gagal menyalin: ', err);
  });
}
</script>