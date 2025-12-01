<div class="font-sans">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
      <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600">
        <i data-lucide="history" class="w-5 h-5"></i>
      </div>
      Riwayat Pesanan
    </h2>
    <!-- Optional: Total Orders Count -->
    <span class="text-xs font-semibold bg-slate-100 text-slate-500 px-3 py-1 rounded-full">
      <?= count($orders ?? []) ?> Transaksi
    </span>
  </div>

  <?php if (empty($orders)): ?>
  <!-- EMPTY STATE -->
  <div
    class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-dashed border-slate-200 text-center">
    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 animate-pulse">
      <i data-lucide="shopping-bag" class="w-10 h-10 text-slate-300"></i>
    </div>
    <h3 class="text-lg font-bold text-slate-900 mb-1">Belum ada riwayat pesanan</h3>
    <p class="text-slate-500 text-sm max-w-xs mx-auto mb-6">
      Sepertinya Anda belum melakukan transaksi apapun. Yuk, mulai jelajahi katalog kami!
    </p>
    <a href="<?= base_url('search') ?>"
      class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/20 hover:-translate-y-0.5">
      <i data-lucide="search" class="w-4 h-4 mr-2"></i>
      Mulai Belanja
    </a>
  </div>

  <?php else: ?>
  <!-- ORDERS LIST -->
  <div class="space-y-5">
    <?php foreach ($orders as $order): ?>
    <?php 
                    // Logic Warna Status
                    $statusRaw = strtolower($order->status ?? 'pending');
                    $statusConfig = [
                        'pending'    => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-100', 'icon' => 'clock'],
                        'processing' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100', 'icon' => 'loader'],
                        'completed'  => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-100', 'icon' => 'check-circle'],
                        'cancelled'  => ['bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-100', 'icon' => 'x-circle'],
                    ];
                    $style = $statusConfig[$statusRaw] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'border' => 'border-slate-200', 'icon' => 'help-circle'];
                ?>

    <div
      class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all duration-300 overflow-hidden">

      <!-- Card Header -->
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/30 flex flex-wrap justify-between items-center gap-4">
        <div class="flex items-center gap-3">
          <div
            class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400">
            <i data-lucide="file-text" class="w-5 h-5"></i>
          </div>
          <div>
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">No. Invoice</p>
            <p class="text-sm font-bold font-mono text-slate-800 group-hover:text-indigo-600 transition-colors">
              #<?= htmlspecialchars($order->order_number ?? 'INV-ERR') ?>
            </p>
          </div>
        </div>

        <!-- Status Badge -->
        <div
          class="flex items-center px-3 py-1.5 rounded-full border <?= $style['bg'] ?> <?= $style['border'] ?> <?= $style['text'] ?>">
          <i data-lucide="<?= $style['icon'] ?>" class="w-3.5 h-3.5 mr-1.5"></i>
          <span class="text-xs font-bold uppercase tracking-wide"><?= htmlspecialchars($order->status) ?></span>
        </div>
      </div>

      <!-- Card Body -->
      <div class="px-6 py-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

          <!-- Info Tanggal & Total -->
          <div class="space-y-1">
            <div class="flex items-center text-sm text-slate-500">
              <i data-lucide="calendar" class="w-4 h-4 mr-2 text-slate-400"></i>
              <?= date('d F Y, H:i', strtotime($order->order_date ?? date('Y-m-d H:i:s'))) ?> WIB
            </div>
            <div class="flex items-center mt-2">
              <span class="text-sm text-slate-500 mr-2">Total Belanja:</span>
              <span class="text-lg font-extrabold text-slate-900">
                Rp <?= number_format($order->total_amount ?? 0, 0, ',', '.') ?>
              </span>
            </div>
          </div>

          <!-- Action Button -->
          <div>
            <a href="<?= base_url('profile/view_order/' . ($order->id ?? 0)) ?>"
              class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 transition-all group/btn">
              Lihat Detail
              <i data-lucide="chevron-right"
                class="w-4 h-4 ml-2 transition-transform group-hover/btn:translate-x-1"></i>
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