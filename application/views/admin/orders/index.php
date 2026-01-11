<div class="mb-8">
  <h1 class="font-display text-2xl font-bold text-stone-800 tracking-tight">Pesanan Masuk</h1>
  <p class="text-stone-500 mt-1 text-sm font-medium">Pantau dan kelola semua antrian jajan pelanggan di sini.</p>
</div>

<?php if($this->session->flashdata('message')): ?>
<div class="mb-6 animate-fade-in">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<div class="bg-white rounded-[2.5rem] border border-stone-100 shadow-xl shadow-stone-200/40 overflow-hidden">
  <div class="overflow-x-auto custom-scrollbar">
    <table class="w-full text-left border-collapse">
      <thead class="bg-stone-50/50 border-b border-stone-100">
        <tr class="text-[10px] font-black text-stone-400 uppercase tracking-widest">
          <th class="px-6 py-5">ID Nota & Waktu</th>
          <th class="px-6 py-5">Pelanggan</th>
          <th class="px-6 py-5">Total Bayar</th>
          <th class="px-6 py-5">Info Kirim</th>
          <th class="px-6 py-5 text-center">Status Dapur</th>
          <th class="px-6 py-5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-stone-50">
        <?php if (!empty($orders)): ?>
        <?php foreach($orders as $order): ?>
        <tr class="hover:bg-brand-50/30 transition-colors group">
          <td class="px-6 py-4">
            <div class="flex flex-col">
              <span
                class="font-mono font-bold text-stone-800 text-sm bg-white border border-stone-200 px-2 py-0.5 rounded-lg w-fit shadow-sm group-hover:border-brand-300 transition-colors">
                #<?= $order->order_number ?>
              </span>
              <span
                class="text-[10px] text-stone-400 mt-1.5 font-bold flex items-center gap-1 uppercase tracking-tighter">
                <i data-lucide="clock" class="w-3 h-3"></i>
                <?= date('d/m/y • H:i', strtotime($order->order_date)) ?>
              </span>
            </div>
          </td>

          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <div
                class="w-9 h-9 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center font-bold text-sm shadow-inner border border-brand-200">
                <?= substr($order->customer_name, 0, 1) ?>
              </div>
              <div class="flex flex-col">
                <span class="font-bold text-stone-800 text-sm leading-tight"><?= $order->customer_name ?></span>
                <span class="text-xs text-stone-400 font-medium"><?= $order->customer_email ?></span>
              </div>
            </div>
          </td>

          <td class="px-6 py-4">
            <span class="font-display font-bold text-stone-700 text-base">
              <span class="text-[10px] text-stone-400 font-medium">Rp</span>
              <?= number_format($order->total_amount, 0, ',', '.') ?>
            </span>
          </td>

          <td class="px-6 py-4">
            <div class="flex flex-col gap-1">
              <?php if ($order->tracking_number): ?>
              <div
                class="inline-flex items-center gap-1 text-[10px] font-black text-green-600 bg-green-50 px-2 py-0.5 rounded-md border border-green-100 uppercase tracking-wide">
                <i data-lucide="truck" class="w-3 h-3"></i> <?= $order->tracking_number ?>
              </div>
              <?php else: ?>
              <span class="text-[10px] font-bold text-stone-300 italic uppercase">Belum ada resi</span>
              <?php endif; ?>

              <?php if ($order->user_id): ?>
              <span class="text-[9px] text-stone-400 font-medium">Member ID: #<?= $order->user_id ?></span>
              <?php endif; ?>
            </div>
          </td>

          <td class="px-6 py-4 text-center">
            <?php 
                $status_config = [
                    'pending'    => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'icon' => 'clock', 'label' => 'Menunggu'],
                    'confirmed'  => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'check', 'label' => 'Dibayar'],
                    'processing' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => 'chef-hat', 'label' => 'Dimasak'],
                    'shipped'    => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'icon' => 'bike', 'label' => 'Dikirim'],
                    'completed'  => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'smile', 'label' => 'Selesai'],
                    'cancelled'  => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'x', 'label' => 'Batal'],
                ];
                $s = $status_config[$order->status] ?? ['bg' => 'bg-stone-100', 'text' => 'text-stone-500', 'icon' => 'circle', 'label' => $order->status];
            ?>
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide border-2 border-white shadow-sm <?= $s['bg'] ?> <?= $s['text'] ?>">
              <i data-lucide="<?= $s['icon'] ?>" class="w-3 h-3"></i>
              <?= $s['label'] ?>
            </span>
          </td>

          <td class="px-6 py-4 text-right">
            <a href="<?= base_url('orders/detail/'.$order->order_number) ?>"
              class="inline-flex items-center gap-2 px-4 py-2 bg-stone-800 text-white text-xs font-bold rounded-xl hover:bg-brand-600 transition-all shadow-md shadow-stone-200 active:scale-95 group/btn"
              title="Lihat Detail">
              <span>Detail</span>
              <i data-lucide="eye" class="w-3.5 h-3.5 transition-transform group-hover/btn:scale-125"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="p-20 text-center relative overflow-hidden">
            <div class="flex flex-col items-center justify-center opacity-40">
              <i data-lucide="clipboard-list" class="w-16 h-16 mb-4 text-stone-300"></i>
              <p class="font-display font-bold text-stone-800 text-xl tracking-tight">Antrian Pesanan Kosong</p>
              <p class="text-sm font-medium mt-1">Belum ada pelanggan yang jajan hari ini.</p>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>