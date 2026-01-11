<div
  class="bg-[#FFFBF7] min-h-screen flex flex-col justify-center py-12 font-sans sm:px-6 lg:px-8 selection:bg-primary-100 selection:text-primary-900">

  <div class="max-w-4xl mx-auto w-full px-4 sm:px-0">

    <div
      class="bg-white rounded-[3rem] shadow-2xl shadow-primary-900/5 border border-neutral-100 overflow-hidden relative">

      <div class="pt-14 pb-10 text-center px-8 bg-white relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full opacity-40 pointer-events-none">
          <div class="absolute top-[-40px] left-[-40px] w-64 h-64 bg-leaf-100 rounded-full blur-3xl"></div>
          <div class="absolute bottom-[-20px] right-[-20px] w-48 h-48 bg-primary-100 rounded-full blur-2xl"></div>
        </div>

        <div class="relative z-10">
          <div
            class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-leaf-50 mb-6 animate-bounce shadow-sm border border-leaf-100">
            <i data-lucide="check-check" class="h-10 w-10 text-leaf-500 stroke-[3px]"></i>
          </div>

          <h1 class="font-display text-4xl md:text-5xl font-black text-neutral-900 tracking-tight mb-3">
            Siap Dikirim!
          </h1>
          <p class="text-neutral-500 text-lg font-medium italic">Terima kasih sudah jajan keripik di <span
              class="text-primary-600 font-black"><?= $settings->store_name ?? 'Store Kami' ?></span>.</p>

          <div
            class="mt-8 inline-flex items-center gap-4 px-6 py-3 rounded-2xl bg-neutral-900 text-white shadow-xl shadow-neutral-200">
            <span class="uppercase tracking-[0.2em] text-[10px] font-black text-neutral-400">Order ID</span>
            <span class="w-px h-4 bg-neutral-700"></span>
            <span
              class="font-black text-primary-400 font-mono tracking-wider text-lg">#<?= $order->order_number ?></span>
          </div>
        </div>
      </div>

      <div class="border-t-4 border-double border-neutral-100 bg-neutral-50/50">
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-neutral-200">

          <div class="p-10">
            <h3 class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
              <i data-lucide="receipt" class="w-4 h-4 text-primary-500"></i> Ringkasan Biaya
            </h3>
            <div class="space-y-4 text-sm font-bold">
              <div class="flex justify-between text-neutral-500">
                <span class="font-medium">Total Produk</span>
                <span class="text-neutral-900 font-black">Rp
                  <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
              </div>
              <div class="flex justify-between text-neutral-500">
                <span class="font-medium">Ongkos Kirim</span>
                <span
                  class="text-leaf-600 font-black"><?= $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'GRATIS' ?></span>
              </div>
              <div class="pt-5 mt-5 border-t-2 border-dashed border-neutral-200 flex justify-between items-end">
                <span class="font-black text-neutral-900 uppercase text-xs tracking-widest">Total Bayar</span>
                <span class="font-display font-black text-primary-600 text-2xl tracking-tighter">Rp
                  <?= number_format($order->total_amount, 0, ',', '.') ?></span>
              </div>
            </div>
          </div>

          <div class="p-10">
            <h3 class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
              <i data-lucide="map-pin" class="w-4 h-4 text-primary-500"></i> Tujuan Pengiriman
            </h3>
            <div class="text-sm text-neutral-800 space-y-3">
              <p class="font-black text-xl tracking-tight"><?= $order->customer_name ?></p>
              <div class="flex items-center gap-2">
                <span
                  class="font-black text-[10px] text-neutral-500 bg-white px-3 py-1 rounded-full border border-neutral-200 shadow-sm uppercase tracking-widest"><?= $order->customer_phone ?></span>
              </div>
              <p
                class="leading-relaxed text-neutral-500 font-medium bg-white p-4 rounded-2xl border border-neutral-100 shadow-sm mt-3 italic text-xs">
                <?= nl2br($order->customer_address) ?>
              </p>
            </div>
          </div>

        </div>
      </div>

      <div class="p-8 md:p-12 bg-white relative">

        <?php if ($order->payment_method == 'transfer'): ?>
        <div
          class="bg-gradient-to-br from-primary-50 to-white border-2 border-primary-100 rounded-[2.5rem] p-8 md:p-10 relative overflow-hidden shadow-inner">
          <div class="relative z-10">
            <h2 class="font-display text-2xl font-black text-neutral-900 mb-3 flex items-center gap-3">
              <i data-lucide="clock" class="w-6 h-6 text-primary-500"></i> Instruksi Pembayaran
            </h2>
            <p class="text-neutral-500 text-sm mb-8 font-medium max-w-lg">
              Segera selesaikan pembayaran agar pesananmu masuk antrean penggorengan hari ini!
            </p>

            <div
              class="bg-white rounded-[2rem] p-6 md:p-8 shadow-card border border-primary-100 flex flex-col md:flex-row items-center justify-between gap-8">
              <div class="text-center md:text-left w-full md:w-auto">
                <div class="flex items-center justify-center md:justify-start gap-2 mb-2">
                  <span
                    class="text-[10px] bg-neutral-900 text-white px-3 py-1 rounded-lg font-black uppercase tracking-widest shadow-sm"><?= $settings->bank_name ?? 'BANK' ?></span>
                </div>

                <div class="flex items-center justify-center md:justify-start gap-4 my-3">
                  <p class="text-3xl font-black text-neutral-900 tracking-tighter" id="rek_number">
                    <?= $settings->bank_account ?? '1234567890' ?>
                  </p>
                  <button onclick="copyToClipboard('rek_number')"
                    class="p-2.5 text-primary-500 hover:bg-primary-50 rounded-full transition-all border border-primary-100 shadow-sm"
                    title="Salin Rekening">
                    <i data-lucide="copy" class="w-5 h-5"></i>
                  </button>
                </div>
                <p class="text-xs text-neutral-400 font-black uppercase tracking-widest">A.n.
                  <?= $settings->bank_owner ?? 'Admin Keripik' ?></p>
              </div>

              <div
                class="text-center md:text-right w-full md:w-auto border-t md:border-t-0 border-neutral-100 pt-6 md:pt-0">
                <p class="text-[10px] text-neutral-400 font-black uppercase tracking-widest mb-2">Harus Transfer Sebesar
                </p>
                <p
                  class="text-3xl font-black text-primary-600 bg-primary-50 px-5 py-3 rounded-2xl border border-primary-100">
                  Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
                </p>
              </div>
            </div>

            <div class="mt-10">
              <a href="https://wa.me/<?= $wa_phone ?>?text=Halo%20Admin%20Keripik%2C%20saya%20mau%20konfirmasi%20pembayaran%20Order%20%23<?= $order->order_number ?>%20sebesar%20Rp<?= number_format($order->total_amount,0,'','') ?>"
                target="_blank"
                class="w-full flex items-center justify-center gap-4 py-5 px-8 bg-leaf-500 text-white font-black rounded-[1.5rem] hover:bg-leaf-600 transition-all shadow-xl shadow-leaf-100 hover:-translate-y-1 uppercase tracking-widest text-xs">
                <i data-lucide="message-square" class="w-5 h-5 fill-white/20"></i>
                Kirim Bukti Transfer ke WhatsApp
              </a>
            </div>
          </div>
        </div>

        <?php elseif ($order->payment_method == 'cod'): ?>
        <div
          class="bg-neutral-900 rounded-[2.5rem] p-10 text-center md:text-left relative overflow-hidden group shadow-2xl">
          <div
            class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/food.png')] group-hover:scale-110 transition-transform duration-[10s]">
          </div>
          <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
            <div
              class="w-20 h-20 bg-white/10 rounded-3xl flex items-center justify-center shadow-xl text-primary-400 flex-shrink-0 border border-white/10 rotate-6 group-hover:rotate-0 transition-transform">
              <i data-lucide="truck" class="w-10 h-10"></i>
            </div>
            <div>
              <h2 class="font-display text-2xl font-black text-white mb-2">Pesanan Segera Dikirim!</h2>
              <p class="text-neutral-400 text-base font-medium leading-relaxed max-w-md mb-4">
                Tim kami sedang membungkus pesananmu. Siapkan dana tunai sebesar <span
                  class="text-primary-400 font-black underline decoration-primary-500/30">Rp
                  <?= number_format($order->total_amount, 0, ',', '.') ?></span> saat kurir tiba di alamatmu.
              </p>
              <div
                class="inline-flex items-center gap-3 px-4 py-2 bg-white/5 rounded-full border border-white/10 text-[10px] text-primary-300 font-black uppercase tracking-widest">
                <i data-lucide="shield-check" class="w-4 h-4"></i> Konfirmasi WA Mungkin Diperlukan
              </div>
            </div>
          </div>
        </div>
        <?php endif; ?>

      </div>

      <div class="bg-white px-8 pb-12 text-center">
        <a href="<?= base_url() ?>"
          class="inline-flex items-center text-neutral-400 hover:text-primary-600 font-black text-[10px] uppercase tracking-[0.2em] group transition-all px-8 py-4 rounded-full border border-neutral-100 hover:border-primary-100 hover:bg-primary-50">
          <i data-lucide="chevron-left" class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-2"></i>
          Kembali Berbelanja
        </a>
      </div>

    </div>

    <p class="text-center text-neutral-400 text-[10px] mt-10 font-black uppercase tracking-[0.3em]">
      Butuh Bantuan? <a href="#" class="text-primary-500 hover:text-primary-600 transition-colors">Customer Service</a>
    </p>

  </div>
</div>

<script>
// UX Feature: Copy to Clipboard
function copyToClipboard(elementId) {
  const text = document.getElementById(elementId).innerText.trim();
  navigator.clipboard.writeText(text).then(() => {
    // Elegant mini alert using simple toast logic
    alert("Nomor rekening disalin ke papan klip! 👌");
  });
}
</script>