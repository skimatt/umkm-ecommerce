<main class="flex-grow bg-[#FFFCF8] font-sans text-neutral-800 selection:bg-primary-100 selection:text-primary-900">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 min-h-[80vh]">

    <div class="mb-10">
      <a href="<?= base_url('profile/orders') ?>"
        class="inline-flex items-center text-[10px] font-black uppercase tracking-[0.2em] text-neutral-400 hover:text-primary-600 transition-colors mb-6 group">
        <i data-lucide="chevron-left" class="w-4 h-4 mr-1 transition-transform group-hover:-translate-x-1"></i>
        Kembali ke Riwayat
      </a>

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
          <div class="flex items-center gap-3 mb-3">
            <span
              class="px-3 py-1 bg-neutral-900 text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-lg">
              Nota Digital
            </span>
            <span class="text-xs font-bold text-neutral-400">
              <?= date('d M Y • H:i', strtotime($order->order_date)) ?>
            </span>
          </div>
          <h1 class="font-display text-3xl md:text-5xl font-black text-neutral-900 tracking-tight leading-none">
            Pesanan <span class="text-primary-600 italic">#<?= $order->order_number ?></span>
          </h1>
        </div>

        <?php 
            $statusRaw = strtolower($order->status ?? 'pending');
            $badges = [
                'pending'    => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'icon' => 'clock', 'label' => 'Menunggu Bayar'],
                'confirmed'  => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'icon' => 'verified', 'label' => 'Dikonfirmasi'],
                'processing' => ['bg' => 'bg-primary-50', 'text' => 'text-primary-700', 'icon' => 'flame', 'label' => 'Sedang Digoreng'],
                'shipped'    => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'icon' => 'truck', 'label' => 'Dalam Perjalanan'],
                'completed'  => ['bg' => 'bg-leaf-50', 'text' => 'text-leaf-700', 'icon' => 'package-check', 'label' => 'Pesanan Selesai'],
                'cancelled'  => ['bg' => 'bg-spicy-50', 'text' => 'text-spicy-700', 'icon' => 'x-circle', 'label' => 'Dibatalkan'],
            ];
            $badge = $badges[$statusRaw] ?? $badges['pending'];
        ?>
        <div
          class="inline-flex items-center px-6 py-3 rounded-2xl <?= $badge['bg'] ?> <?= $badge['text'] ?> border-2 border-white shadow-xl shadow-neutral-100 transform md:rotate-2">
          <i data-lucide="<?= $badge['icon'] ?>" class="w-6 h-6 mr-3 stroke-[2.5px]"></i>
          <span class="font-black text-xs uppercase tracking-widest"><?= $badge['label'] ?></span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

      <div class="lg:col-span-8 space-y-8">

        <div
          class="bg-white rounded-[2.5rem] shadow-card border border-neutral-100 p-8 md:p-10 relative overflow-hidden group">
          <div
            class="absolute -right-6 -top-6 p-6 opacity-[0.03] group-hover:rotate-12 transition-transform duration-700">
            <i data-lucide="history" class="w-32 h-32 text-neutral-900"></i>
          </div>

          <h2
            class="text-xs font-black text-neutral-400 uppercase tracking-[0.3em] mb-10 flex items-center gap-3 relative z-10">
            <i data-lucide="activity" class="w-5 h-5 text-primary-500"></i> Jejak Pesanan
          </h2>

          <div class="relative ml-4">
            <div class="absolute left-[15px] top-2 bottom-4 w-[3px] bg-neutral-50"></div>

            <?php 
              $steps = [
                ['status' => 'any', 'title' => 'Pesanan Diterima', 'desc' => 'Sistem berhasil mencatat jajanmu.', 'icon' => 'clipboard-list'],
                ['status' => 'confirmed', 'title' => 'Pembayaran Valid', 'desc' => 'Admin telah memverifikasi pembayaran.', 'icon' => 'check-circle'],
                ['status' => 'processing', 'title' => 'Proses Penggorengan', 'desc' => 'Keripik sedang disiapkan agar fresh.', 'icon' => 'flame'],
                ['status' => 'shipped', 'title' => 'Dalam Perjalanan', 'desc' => 'Kurir sedang membawa paketmu.', 'icon' => 'truck'],
                ['status' => 'completed', 'title' => 'Sampai & Nikmat', 'desc' => 'Pesanan telah diterima. Selamat ngemil!', 'icon' => 'package-check'],
              ];

              $currentLevel = 0;
              if($statusRaw == 'confirmed') $currentLevel = 1;
              elseif($statusRaw == 'processing') $currentLevel = 2;
              elseif($statusRaw == 'shipped') $currentLevel = 3;
              elseif($statusRaw == 'completed') $currentLevel = 4;
              elseif($statusRaw == 'cancelled') $currentLevel = -1;
            ?>

            <?php foreach($steps as $index => $step): ?>
            <?php 
                 $isActive = ($index <= $currentLevel) && ($statusRaw != 'cancelled');
                 $dotClass = $isActive ? 'bg-primary-500 text-white ring-primary-100' : 'bg-neutral-100 text-neutral-300 ring-neutral-50';
                 $titleClass = $isActive ? 'text-neutral-900' : 'text-neutral-300';
              ?>
            <div class="relative flex gap-8 pb-10 last:pb-0">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full <?= $dotClass ?> ring-8 ring-white shadow-lg transition-all duration-700">
                <i data-lucide="<?= $step['icon'] ?>" class="w-4 h-4 stroke-[3]"></i>
              </div>
              <div>
                <h3 class="text-sm font-black <?= $titleClass ?> uppercase tracking-widest"><?= $step['title'] ?></h3>
                <?php if($isActive): ?>
                <p class="text-xs font-medium text-neutral-500 mt-1"><?= $step['desc'] ?></p>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>

            <?php if($statusRaw == 'cancelled'): ?>
            <div class="relative flex gap-8">
              <div
                class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full bg-spicy-600 ring-8 ring-white shadow-lg text-white">
                <i data-lucide="x" class="w-4 h-4 stroke-[4]"></i>
              </div>
              <div>
                <h3 class="text-sm font-black text-spicy-600 uppercase tracking-widest">Pesanan Dibatalkan</h3>
                <p class="text-xs font-medium text-spicy-400 mt-1">Pesanan ini tidak dapat diproses lebih lanjut.</p>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-card border border-neutral-100 overflow-hidden">
          <div
            class="px-8 py-6 border-b border-dashed border-neutral-100 bg-neutral-50/50 flex justify-between items-center">
            <h2 class="font-black text-xs uppercase tracking-[0.2em] text-neutral-900 flex items-center gap-2">
              <i data-lucide="shopping-bag" class="w-4 h-4 text-primary-500"></i> Menu Yang Dipesan
            </h2>
            <span class="text-[10px] font-black text-neutral-400 italic"><?= count($items) ?> Varian</span>
          </div>
          <div class="divide-y divide-neutral-50">
            <?php foreach($items as $item): ?>
            <div class="p-8 flex items-center gap-6 hover:bg-primary-50/30 transition-colors">
              <div
                class="w-20 h-20 bg-white rounded-2xl border-2 border-neutral-50 flex-shrink-0 flex items-center justify-center text-primary-200 shadow-sm">
                <i data-lucide="package" class="w-10 h-10"></i>
              </div>
              <div class="flex-1 min-w-0">
                <h4 class="text-lg font-black text-neutral-900 truncate tracking-tight"><?= $item->product_name ?></h4>
                <div class="flex items-center gap-3 mt-1">
                  <span
                    class="px-2 py-0.5 rounded-lg bg-neutral-100 text-neutral-500 text-[10px] font-black uppercase tracking-widest">
                    Qty: <?= $item->quantity ?> Pcs
                  </span>
                </div>
              </div>
              <div class="text-right">
                <p class="text-lg font-black text-primary-600 tracking-tighter">
                  Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                </p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-card border border-neutral-100 p-8 md:p-10">
          <h2 class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.3em] mb-8 flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-primary-500"></i> Informasi Pengiriman
          </h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-neutral-50 p-6 rounded-[1.5rem] border border-neutral-100">
              <p class="text-[9px] font-black text-neutral-400 uppercase tracking-widest mb-3">Penerima</p>
              <p class="text-lg font-black text-neutral-900 mb-1 leading-none"><?= $order->customer_name ?></p>
              <p class="text-xs font-bold text-primary-600"><?= $order->customer_phone ?></p>
            </div>
            <div class="bg-neutral-50 p-6 rounded-[1.5rem] border border-neutral-100">
              <p class="text-[9px] font-black text-neutral-400 uppercase tracking-widest mb-3">Alamat Lengkap</p>
              <p class="text-sm text-neutral-600 leading-relaxed font-medium italic">
                <?= nl2br($order->customer_address) ?></p>
            </div>
          </div>
          <?php if($order->note): ?>
          <div class="mt-6 bg-amber-50 p-5 rounded-2xl border border-amber-100 flex gap-4">
            <i data-lucide="sticky-note" class="w-5 h-5 text-amber-500 flex-shrink-0"></i>
            <p class="text-xs font-bold text-amber-800 leading-relaxed italic">"<?= $order->note ?>"</p>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="lg:col-span-4 space-y-6">
        <div class="bg-neutral-900 rounded-[2.5rem] shadow-2xl p-10 sticky top-28 relative overflow-hidden">

          <div
            class="absolute top-0 left-0 w-full h-4 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIxMCI+PHBhdGggZD0iTTAgMTBMMTAgMEwyMCAxMEgwWiIgZmlsbD0iI2ZmZGJhOCIvPjwvc3ZnPg==')] bg-repeat-x transform rotate-180 -mt-3 z-10 opacity-20">
          </div>

          <h2
            class="text-xs font-black text-primary-400 uppercase tracking-[0.3em] mb-8 pb-4 border-b border-white/10 text-center">
            Struk Pembayaran
          </h2>

          <div class="space-y-5 text-sm mb-10">
            <div class="flex justify-between text-neutral-400 font-bold uppercase tracking-widest text-[10px]">
              <span>Subtotal Menu</span>
              <span class="text-white">Rp
                <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-neutral-400 font-bold uppercase tracking-widest text-[10px]">
              <span>Ongkos Kirim</span>
              <span
                class="text-leaf-400"><?= $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'GRATIS' ?></span>
            </div>

            <div class="h-px bg-white/10 w-full my-4 border-t border-dashed border-white/20"></div>

            <div class="flex justify-between items-center">
              <span class="font-black text-primary-400 text-xs uppercase tracking-widest">Total Bayar</span>
              <span class="font-display font-black text-3xl text-white tracking-tighter">
                Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
              </span>
            </div>
          </div>

          <div class="bg-white/5 rounded-2xl p-6 border border-white/10 mb-8">
            <p class="text-[9px] text-neutral-500 font-black uppercase tracking-[0.2em] mb-3">Metode Bayar</p>
            <div class="flex items-center gap-4">
              <div class="p-3 bg-white/10 rounded-xl">
                <i data-lucide="<?= $order->payment_method == 'transfer' ? 'landmark' : 'hand-coins' ?>"
                  class="w-6 h-6 text-primary-400"></i>
              </div>
              <span
                class="font-black text-sm text-white uppercase tracking-widest"><?= $order->payment_method == 'transfer' ? 'Transfer Bank' : 'COD' ?></span>
            </div>
          </div>

          <?php if($statusRaw == 'pending' && $order->payment_method == 'transfer'): ?>
          <div class="space-y-4">
            <div class="bg-primary-500/10 border-2 border-primary-500/30 rounded-2xl p-5 text-center shadow-inner">
              <p class="text-[9px] text-primary-400 font-black uppercase tracking-widest mb-1">Kirim Ke:</p>
              <p class="font-mono font-black text-xl text-white tracking-widest mb-1">
                <?= $settings->bank_account ?? '123-456-789' ?></p>
              <p class="text-[10px] text-neutral-400 font-bold italic"><?= $settings->bank_owner ?? 'Admin Store' ?></p>
            </div>
            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings->contact_phone ?? '628123456789') ?>"
              target="_blank"
              class="flex items-center justify-center gap-3 w-full py-5 bg-leaf-500 hover:bg-leaf-600 text-white font-black rounded-2xl transition-all shadow-xl shadow-leaf-900/20 active:scale-95 text-xs uppercase tracking-widest">
              <i data-lucide="message-circle" class="w-5 h-5"></i> Konfirmasi Bayar
            </a>
          </div>
          <?php elseif($statusRaw == 'shipped'): ?>
          <button
            class="w-full py-5 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl transition-all active:scale-95 text-xs uppercase tracking-widest">
            <i data-lucide="package-check" class="w-5 h-5 inline-block mr-2"></i> Konfirmasi Terima
          </button>
          <?php endif; ?>

          <div
            class="absolute bottom-0 left-0 w-full h-4 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIxMCI+PHBhdGggZD0iTTAgMEwxMCAxMEwyMCAwSDBaIiBmaWxsPSIjZmZkYmE4Ii8+PC9zdmc+')] bg-repeat-x -mb-3 z-10 opacity-20">
          </div>
        </div>

        <div class="p-8 bg-primary-50 rounded-[2rem] border border-primary-100 text-center">
          <p class="text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-4 leading-relaxed">Ada kendala
            rasa atau pengiriman?</p>
          <a href="#"
            class="inline-flex items-center gap-2 text-primary-600 font-black text-sm hover:text-primary-700 transition-colors group">
            <i data-lucide="headset" class="w-5 h-5 transition-transform group-hover:rotate-12"></i>
            Bantuan CS Kami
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
</script>