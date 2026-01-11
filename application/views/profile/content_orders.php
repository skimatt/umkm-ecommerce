<div class="font-sans">

  <div class="flex items-center justify-between mb-8">
    <h2 class="text-xl font-bold text-stone-800 flex items-center gap-3">
      <div class="p-2.5 bg-orange-100 rounded-xl text-orange-600 shadow-sm border border-orange-50">
        <i data-lucide="utensils" class="w-5 h-5"></i>
      </div>
      Riwayat Jajan Kamu
    </h2>

    <span class="text-xs font-bold bg-stone-100 text-stone-500 px-3 py-1.5 rounded-lg border border-stone-200">
      <?= count($orders ?? []) ?> Transaksi
    </span>
  </div>

  <?php if (empty($orders)): ?>
  <div
    class="flex flex-col items-center justify-center py-16 bg-stone-50 rounded-[2rem] border-2 border-dashed border-stone-200 text-center relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/food.png')] opacity-5"></div>

    <div class="relative z-10">
      <div
        class="w-24 h-24 bg-white rounded-full flex items-center justify-center mb-4 animate-pulse shadow-sm border border-stone-100 mx-auto">
        <i data-lucide="soup" class="w-10 h-10 text-stone-300"></i>
      </div>
      <h3 class="text-lg font-bold text-stone-800 mb-1">Belum Pernah Jajan Nih?</h3>
      <p class="text-stone-500 text-sm font-medium max-w-xs mx-auto mb-8 leading-relaxed">
        Perut kosong jangan didiemin. Yuk, cari menu favoritmu sekarang!
      </p>
      <a href="<?= base_url('search') ?>"
        class="inline-flex items-center px-8 py-3 bg-stone-800 text-white text-sm font-bold rounded-2xl hover:bg-orange-600 transition-all shadow-lg shadow-stone-300 hover:shadow-orange-200 hover:-translate-y-1">
        <i data-lucide="search" class="w-4 h-4 mr-2"></i>
        Lihat Menu Lezat
      </a>
    </div>
  </div>

  <?php else: ?>
  <div class="space-y-6">
    <?php foreach ($orders as $order): ?>
    <?php 
        // Logic Warna Status (Warung Style)
        $statusRaw = strtolower($order->status ?? 'pending');
        $statusConfig = [
            'pending'    => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-200', 'icon' => 'clock', 'label' => 'Menunggu Bayar'],
            'processing' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-200', 'icon' => 'chef-hat', 'label' => 'Sedang Dimasak'],
            'completed'  => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-200', 'icon' => 'check-circle-2', 'label' => 'Selesai'],
            'cancelled'  => ['bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-200', 'icon' => 'x-circle', 'label' => 'Dibatalkan'],
        ];
        $style = $statusConfig[$statusRaw] ?? ['bg' => 'bg-stone-50', 'text' => 'text-stone-600', 'border' => 'border-stone-200', 'icon' => 'help-circle', 'label' => $order->status];
    ?>

    <div
      class="group bg-white rounded-[2rem] border border-stone-100 shadow-sm hover:shadow-xl hover:shadow-stone-200/50 hover:border-orange-200 transition-all duration-300 overflow-hidden relative">

      <div class="absolute top-0 left-0 w-1 h-full bg-stone-200 group-hover:bg-orange-400 transition-colors"></div>

      <div
        class="px-6 py-4 border-b border-dashed border-stone-100 bg-stone-50/50 flex flex-wrap justify-between items-center gap-4 pl-8">
        <div class="flex items-center gap-4">
          <div class="flex flex-col">
            <span class="text-[10px] text-stone-400 font-bold uppercase tracking-widest">Order ID</span>
            <span class="text-base font-mono font-bold text-stone-800 group-hover:text-orange-600 transition-colors">
              #<?= htmlspecialchars($order->order_number ?? '000') ?>
            </span>
          </div>
          <div class="hidden sm:block w-px h-8 bg-stone-200"></div>
          <div class="hidden sm:flex items-center text-xs font-bold text-stone-500">
            <i data-lucide="calendar" class="w-3.5 h-3.5 mr-2 text-stone-400"></i>
            <?= date('d M Y • H:i', strtotime($order->order_date ?? date('Y-m-d H:i:s'))) ?>
          </div>
        </div>

        <div
          class="flex items-center px-4 py-1.5 rounded-full border <?= $style['bg'] ?> <?= $style['border'] ?> <?= $style['text'] ?>">
          <i data-lucide="<?= $style['icon'] ?>" class="w-3.5 h-3.5 mr-2"></i>
          <span class="text-xs font-bold uppercase tracking-wide"><?= $style['label'] ?></span>
        </div>
      </div>

      <div class="px-6 py-6 pl-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">

          <div class="space-y-1">
            <p class="text-xs text-stone-500 font-medium">Total Tagihan</p>
            <p class="text-xl font-display font-bold text-stone-900 group-hover:text-orange-600 transition-colors">
              Rp <?= number_format($order->total_amount ?? 0, 0, ',', '.') ?>
            </p>
            <p class="text-xs text-stone-400 font-medium">
              Metode: <span class="uppercase text-stone-600 font-bold"><?= $order->payment_method ?? '-' ?></span>
            </p>
          </div>

          <div>
            <a href="<?= base_url('profile/view_order/' . ($order->id ?? 0)) ?>"
              class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-3 border-2 border-stone-100 rounded-2xl text-sm font-bold text-stone-600 hover:text-white hover:bg-stone-800 hover:border-stone-800 transition-all group/btn shadow-sm">
              Lihat Detail Pesanan
              <i data-lucide="arrow-right" class="w-4 h-4 ml-2 transition-transform group-hover/btn:translate-x-1"></i>
            </a>
          </div>
        </div>
      </div>

    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>