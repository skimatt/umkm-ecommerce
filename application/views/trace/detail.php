<main
  class="flex-grow bg-[#FFFCF8] font-sans text-neutral-800 selection:bg-primary-100 selection:text-primary-900 overflow-x-hidden">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 min-h-[80vh]">

    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div class="relative">
        <a href="<?= base_url('trace') ?>"
          class="inline-flex items-center text-[10px] font-black uppercase tracking-[0.2em] text-neutral-400 hover:text-primary-600 transition-colors mb-4 group">
          <i data-lucide="chevron-left" class="w-4 h-4 mr-1 transition-transform group-hover:-translate-x-1"></i>
          Cek Pesanan Lain
        </a>
        <h1 class="text-3xl md:text-5xl font-black text-neutral-900 tracking-tight leading-none">
          Status <span class="text-primary-600 italic">Pesanan</span>
        </h1>
        <div class="mt-2 flex items-center gap-3">
          <span
            class="bg-neutral-900 text-white font-mono text-sm px-4 py-1.5 rounded-xl shadow-lg border border-neutral-700">
            #<?= $order->order_number ?>
          </span>
        </div>
      </div>

      <div class="flex gap-3">
        <button onclick="window.print()"
          class="flex-1 md:flex-none inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-neutral-100 rounded-2xl text-[11px] font-black uppercase tracking-widest text-neutral-600 hover:border-primary-400 hover:text-primary-600 transition-all shadow-sm">
          <i data-lucide="printer" class="w-4 h-4 mr-2"></i> Cetak Struk
        </button>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

      <div class="lg:col-span-8 space-y-8">

        <div
          class="bg-white rounded-[2.5rem] shadow-card border border-neutral-100 p-8 md:p-10 relative overflow-hidden">
          <div class="absolute top-0 right-0 w-48 h-48 bg-primary-50 rounded-bl-[100px] -mr-16 -mt-16 opacity-50"></div>

          <?php 
            $status_data = [
                'pending'    => ['color' => 'bg-amber-50 text-amber-700 border-amber-100', 'icon' => 'clock', 'label' => 'Menunggu Pembayaran'],
                'confirmed'  => ['color' => 'bg-blue-50 text-blue-700 border-blue-100', 'icon' => 'verified', 'label' => 'Pembayaran Diterima'],
                'processing' => ['color' => 'bg-primary-50 text-primary-700 border-primary-100', 'icon' => 'flame', 'label' => 'Sedang Digoreng'],
                'shipped'    => ['color' => 'bg-purple-50 text-purple-700 border-purple-100', 'icon' => 'truck', 'label' => 'Dalam Perjalanan'],
                'completed'  => ['color' => 'bg-leaf-50 text-leaf-700 border-leaf-100', 'icon' => 'package-check', 'label' => 'Sampai Tujuan'],
                'cancelled'  => ['color' => 'bg-spicy-50 text-spicy-700 border-spicy-100', 'icon' => 'x-circle', 'label' => 'Dibatalkan'],
            ];
            $current_status = strtolower($order->status);
            $style = $status_data[$current_status] ?? $status_data['pending'];
          ?>

          <div class="flex flex-col sm:flex-row sm:items-center gap-8 relative z-10">
            <div
              class="flex-shrink-0 w-24 h-24 rounded-[2rem] flex items-center justify-center border-4 border-white shadow-xl <?= $style['color'] ?>">
              <i data-lucide="<?= $style['icon'] ?>" class="w-10 h-10 stroke-[2.5px]"></i>
            </div>
            <div>
              <p class="text-[10px] font-black uppercase tracking-[0.3em] text-neutral-400 mb-1">Status Saat Ini</p>
              <h2 class="text-3xl font-black text-neutral-900 tracking-tight uppercase"><?= $style['label'] ?></h2>
              <p class="text-sm font-medium text-neutral-500 mt-2 flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                Update: <?= date('d F Y, H:i', strtotime($order->updated_at ?? $order->order_date)) ?> WIB
              </p>
            </div>
          </div>
        </div>

        <div
          class="bg-white rounded-[2.5rem] shadow-card border border-neutral-100 p-8 md:p-12 relative overflow-hidden">
          <h2 class="font-display text-xl font-black text-neutral-900 mb-10 flex items-center gap-3">
            <i data-lucide="milestone" class="w-6 h-6 text-primary-500"></i> Log Perjalanan
          </h2>

          <div class="relative ml-4">
            <div class="absolute left-[15px] top-2 bottom-4 w-[3px] bg-neutral-100"></div>

            <div class="relative flex gap-8 pb-10 group">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 bg-leaf-500 rounded-full ring-8 ring-white shrink-0 shadow-lg">
                <i data-lucide="check" class="w-4 h-4 text-white stroke-[3]"></i>
              </div>
              <div>
                <h3 class="text-sm font-black text-neutral-900 uppercase tracking-widest">Pesanan Dibuat</h3>
                <p class="text-xs font-medium text-neutral-400 mt-1">Kami telah menerima data pesananmu.</p>
                <span
                  class="inline-block mt-2 font-mono text-[10px] font-bold text-neutral-400 bg-neutral-50 px-2 py-1 rounded"><?= date('d M Y, H:i', strtotime($order->order_date)) ?></span>
              </div>
            </div>

            <div class="relative flex gap-8 pb-10 group">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full ring-8 ring-white shrink-0 shadow-lg <?= ($current_status != 'pending' && $current_status != 'cancelled') ? 'bg-leaf-500' : 'bg-neutral-200 shadow-none' ?>">
                <i data-lucide="<?= ($current_status != 'pending' && $current_status != 'cancelled') ? 'check' : 'shield-ellipsis' ?>"
                  class="w-4 h-4 text-white stroke-[3]"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-black <?= ($current_status != 'pending') ? 'text-neutral-900' : 'text-neutral-300' ?> uppercase tracking-widest">
                  Verifikasi Pembayaran</h3>
                <p class="text-xs font-medium text-neutral-400 mt-1">Dana kamu sedang/telah kami cek di sistem.</p>
              </div>
            </div>

            <div class="relative flex gap-8 pb-10 group">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full ring-8 ring-white shrink-0 shadow-lg <?= (in_array($current_status, ['processing', 'shipped', 'completed'])) ? 'bg-primary-500' : 'bg-neutral-200 shadow-none' ?>">
                <i data-lucide="flame" class="w-4 h-4 text-white stroke-[2.5]"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-black <?= (in_array($current_status, ['processing', 'shipped', 'completed'])) ? 'text-neutral-900' : 'text-neutral-300' ?> uppercase tracking-widest">
                  Sedang Disiapkan</h3>
                <p class="text-xs font-medium text-neutral-400 mt-1">Keripikmu sedang dalam proses pengemasan premium.
                </p>
              </div>
            </div>

            <div class="relative flex gap-8 pb-10 group">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full ring-8 ring-white shrink-0 shadow-lg <?= (in_array($current_status, ['shipped', 'completed'])) ? 'bg-primary-500' : 'bg-neutral-200 shadow-none' ?>">
                <i data-lucide="truck" class="w-4 h-4 text-white"></i>
              </div>
              <div class="flex-grow">
                <h3
                  class="text-sm font-black <?= (in_array($current_status, ['shipped', 'completed'])) ? 'text-neutral-900' : 'text-neutral-300' ?> uppercase tracking-widest">
                  Dalam Pengiriman</h3>
                <p class="text-xs font-medium text-neutral-400 mt-1">Paket sudah diserahkan ke kurir logistik.</p>
                <?php if(($current_status == 'shipped' || $current_status == 'completed') && !empty($order->tracking_number)): ?>
                <div
                  class="mt-4 inline-flex flex-wrap items-center gap-3 p-3 bg-primary-50 border border-primary-100 rounded-2xl">
                  <span class="text-[10px] font-black text-primary-400 uppercase tracking-widest">No. Resi:</span>
                  <span class="text-sm font-mono font-black text-primary-700 select-all tracking-wider"
                    id="tracking_no"><?= $order->tracking_number ?></span>
                  <button onclick="copyToClipboard('tracking_no')"
                    class="p-1.5 bg-white rounded-lg text-primary-500 hover:text-primary-700 transition-all border border-primary-100 shadow-sm">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                  </button>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="relative flex gap-8 group">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full ring-8 ring-white shrink-0 shadow-lg <?= ($current_status == 'completed') ? 'bg-leaf-500' : 'bg-neutral-200 shadow-none' ?>">
                <i data-lucide="package-check" class="w-4 h-4 text-white"></i>
              </div>
              <div>
                <h3
                  class="text-sm font-black <?= ($current_status == 'completed') ? 'text-neutral-900' : 'text-neutral-300' ?> uppercase tracking-widest">
                  Selesai</h3>
                <p class="text-xs font-medium text-neutral-400 mt-1">Semoga keripiknya nikmat sampai gigitan terakhir!
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-4 space-y-6">

        <div class="bg-white rounded-[2rem] shadow-card border border-neutral-100 p-8 relative overflow-hidden">
          <div class="absolute -right-6 -bottom-6 text-neutral-50 transform -rotate-12 pointer-events-none">
            <i data-lucide="map-pin" class="w-32 h-32"></i>
          </div>
          <h2 class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.3em] mb-6 flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-primary-500"></i> Tujuan Kirim
          </h2>
          <div class="relative z-10 space-y-4">
            <div>
              <p class="font-black text-neutral-900 text-lg tracking-tight"><?= $order->customer_name ?></p>
              <p class="text-xs font-bold text-neutral-400 mt-1"><?= $order->customer_phone ?></p>
            </div>
            <div class="bg-neutral-50 p-4 rounded-2xl border border-neutral-100">
              <p class="text-xs text-neutral-600 leading-relaxed italic font-medium">
                <?= nl2br($order->customer_address) ?>
              </p>
            </div>
          </div>
        </div>

        <div class="bg-neutral-900 text-white rounded-[2rem] shadow-2xl p-8 relative overflow-hidden">
          <div class="absolute -top-12 -left-12 w-24 h-24 bg-primary-600/20 rounded-full blur-2xl"></div>

          <h2
            class="text-[10px] font-black text-primary-400 uppercase tracking-[0.3em] mb-8 border-b border-white/10 pb-4">
            Ringkasan Biaya</h2>

          <div class="space-y-4 text-xs mb-8">
            <?php foreach($items as $item): ?>
            <div class="flex justify-between gap-4">
              <span class="text-neutral-400 flex-grow font-medium"><?= $item->quantity ?>x
                <?= $item->product_name ?></span>
              <span class="font-bold text-white whitespace-nowrap">Rp
                <?= number_format($item->subtotal, 0, ',', '.') ?></span>
            </div>
            <?php endforeach; ?>

            <div class="flex justify-between pt-4 border-t border-white/5">
              <span class="text-neutral-400 font-medium">Ongkos Kirim</span>
              <span
                class="font-bold text-leaf-400"><?= $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'GRATIS' ?></span>
            </div>
            <div class="flex justify-between">
              <span class="text-neutral-400 font-medium">Metode Bayar</span>
              <span class="font-black uppercase tracking-widest text-primary-400"><?= $order->payment_method ?></span>
            </div>
          </div>

          <div class="bg-white/5 p-5 rounded-2xl border border-white/10">
            <span class="block text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-1">Total
              Tagihan</span>
            <span class="text-2xl font-display font-black text-primary-400 tracking-tighter">Rp
              <?= number_format($order->total_amount, 0, ',', '.') ?></span>
          </div>
        </div>

        <div class="text-center p-6 bg-primary-50 rounded-3xl border border-primary-100">
          <p class="text-[10px] font-black text-primary-600 uppercase tracking-widest mb-3">Ada Kendala?</p>
          <a href="https://wa.me/<?= $settings->contact_phone ?? '628123456789' ?>" target="_blank"
            class="flex items-center justify-center gap-2 text-sm font-black text-neutral-900 hover:text-primary-600 transition-colors">
            <i data-lucide="message-square" class="w-5 h-5 fill-primary-600/10"></i> Hubungi Tim Support
          </a>
        </div>

      </div>
    </div>
  </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});

function copyToClipboard(id) {
  const text = document.getElementById(id).innerText;
  navigator.clipboard.writeText(text).then(() => {
    alert("Nomor Resi disalin! ✨");
  });
}
</script>