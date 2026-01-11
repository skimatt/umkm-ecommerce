<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div class="flex items-center gap-4">
    <a href="<?= base_url('orders') ?>"
      class="p-2.5 rounded-xl bg-white border border-neutral-200 text-neutral-400 hover:text-primary-600 hover:border-primary-200 transition-all shadow-sm group">
      <i data-lucide="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
    </a>
    <div>
      <div class="flex items-center gap-3">
        <h1 class="font-display text-2xl font-bold text-neutral-900 tracking-tight">Nota #<?= $order->order_number ?>
        </h1>
        <span
          class="px-2.5 py-1 rounded-md bg-neutral-100 text-neutral-500 text-[10px] font-bold uppercase tracking-wider border border-neutral-200">
          <?= date('d M Y, H:i', strtotime($order->order_date)) ?>
        </span>
      </div>
      <p class="text-neutral-500 text-sm font-medium mt-1">Kelola proses dapur dan pengiriman di sini.</p>
    </div>
  </div>
</div>

<?php if($this->session->flashdata('message')): ?>
<div class="mb-8 animate-fade-in">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{ openResiModal: false }">

  <div class="lg:col-span-1 space-y-6">

    <div
      class="bg-white rounded-[2rem] border border-neutral-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] p-6 lg:p-8 sticky top-28 overflow-hidden relative">
      <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary-500 to-accent-500"></div>

      <h3 class="font-display text-base font-bold text-neutral-900 mb-6 flex items-center gap-2">
        <i data-lucide="sliders-horizontal" class="w-5 h-5 text-primary-500"></i> Kontrol Dapur
      </h3>

      <?php 
                $status_list = [
                    'pending'    => 'Menunggu Bayar', 
                    'confirmed'  => 'Bayar Diterima',
                    'processing' => 'Sedang Dimasak', 
                    'shipped'    => 'Sedang Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan'
                ];
                $current_status = $order->status;
                
                // Dynamic Styles for Badge
                $status_styles = [
                    'pending'    => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                    'confirmed'  => 'bg-blue-50 text-blue-700 border-blue-200',
                    'processing' => 'bg-primary-50 text-primary-700 border-primary-200', // Red/Cooking
                    'shipped'    => 'bg-purple-50 text-purple-700 border-purple-200',
                    'completed'  => 'bg-green-50 text-green-700 border-green-200',
                    'cancelled'  => 'bg-neutral-100 text-neutral-500 border-neutral-200',
                ];
                $badge_cls = $status_styles[$current_status] ?? 'bg-neutral-50 text-neutral-600';
            ?>

      <div class="mb-8 text-center p-5 rounded-2xl border-2 border-dashed border-neutral-100 bg-neutral-50/50">
        <p class="text-[10px] font-extrabold text-neutral-400 uppercase tracking-widest mb-2">Status Saat Ini</p>
        <div
          class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-black uppercase tracking-wide border shadow-sm <?= $badge_cls ?>">
          <div class="w-2 h-2 rounded-full bg-current animate-pulse"></div>
          <?= $status_list[$current_status] ?? $current_status ?>
        </div>
      </div>

      <div class="space-y-3">
        <?php if ($current_status == 'pending'): ?>
        <a href="<?= base_url('orders/confirm_payment/' . $order->id) ?>"
          class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl shadow-lg shadow-blue-200 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition-all hover:-translate-y-1 active:scale-95">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i> Verifikasi Pembayaran
        </a>
        <?php endif; ?>

        <?php if ($current_status == 'confirmed'): ?>
        <a href="<?= base_url('orders/update_status/' . $order->id . '?status=processing') ?>"
          class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl shadow-lg shadow-primary-200 text-sm font-bold text-white bg-primary-600 hover:bg-primary-700 transition-all hover:-translate-y-1 active:scale-95">
          <i data-lucide="chef-hat" class="w-5 h-5"></i> Mulai Masak Pesanan
        </a>
        <?php endif; ?>

        <?php if ($current_status == 'processing'): ?>
        <button type="button" @click="openResiModal = true"
          class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl shadow-lg shadow-purple-200 text-sm font-bold text-white bg-purple-600 hover:bg-purple-700 transition-all hover:-translate-y-1 active:scale-95">
          <i data-lucide="truck" class="w-5 h-5"></i> Kirim Pesanan
        </button>
        <?php endif; ?>

        <?php if ($current_status == 'shipped'): ?>
        <a href="<?= base_url('orders/update_status/' . $order->id . '?status=completed') ?>"
          class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl shadow-lg shadow-green-200 text-sm font-bold text-white bg-green-600 hover:bg-green-700 transition-all hover:-translate-y-1 active:scale-95">
          <i data-lucide="check-check" class="w-5 h-5"></i> Selesaikan Pesanan
        </a>
        <?php endif; ?>

        <div class="pt-6 mt-6 border-t border-dashed border-neutral-200">
          <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest mb-3 ml-1">Update Manual</p>
          <form action="<?= base_url('orders/update_status/' . $order->id) ?>" method="POST" class="flex gap-2">
            <div class="relative flex-1">
              <select name="status" required
                class="w-full appearance-none px-4 py-2.5 bg-neutral-50 border border-neutral-200 rounded-xl focus:bg-white focus:border-primary-400 focus:ring-4 focus:ring-primary-50 outline-none text-xs font-bold text-neutral-700 cursor-pointer">
                <?php foreach($status_list as $key => $label): ?>
                <option value="<?= $key ?>" <?= $current_status == $key ? 'selected' : '' ?>>
                  <?= $label ?>
                </option>
                <?php endforeach; ?>
              </select>
              <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-neutral-400">
                <i data-lucide="chevron-down" class="w-4 h-4"></i>
              </div>
            </div>
            <button type="submit"
              class="p-2.5 bg-neutral-900 text-white rounded-xl hover:bg-primary-600 transition-colors shadow-md">
              <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-[2rem] border border-neutral-100 shadow-sm p-6 lg:p-8">
      <h3 class="font-display text-base font-bold text-neutral-900 mb-6 flex items-center gap-2">
        <i data-lucide="user-circle" class="w-5 h-5 text-accent-500"></i> Data Pelanggan
      </h3>

      <div class="space-y-4">
        <div class="flex items-center gap-4 p-3.5 bg-neutral-50 rounded-2xl border border-neutral-100/50">
          <div
            class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary-500 shadow-sm border border-neutral-100">
            <i data-lucide="smile" class="w-5 h-5"></i>
          </div>
          <div>
            <p class="text-[10px] font-bold text-neutral-400 uppercase">Nama</p>
            <p class="text-sm font-bold text-neutral-800"><?= $order->customer_name ?></p>
          </div>
        </div>

        <div class="flex items-center gap-4 p-3.5 bg-neutral-50 rounded-2xl border border-neutral-100/50">
          <div
            class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-green-500 shadow-sm border border-neutral-100">
            <i data-lucide="phone" class="w-5 h-5"></i>
          </div>
          <div>
            <p class="text-[10px] font-bold text-neutral-400 uppercase">Kontak</p>
            <p class="text-sm font-bold text-neutral-800"><?= $order->customer_phone ?></p>
          </div>
        </div>

        <div class="p-4 bg-primary-50/40 rounded-2xl border border-primary-100/50">
          <p class="text-[10px] font-bold text-primary-400 uppercase mb-2 flex items-center gap-1.5">
            <i data-lucide="map-pin" class="w-3 h-3"></i> Alamat Kirim
          </p>
          <p class="text-sm text-neutral-700 font-medium leading-relaxed">
            <?= nl2br($order->customer_address) ?>
          </p>
        </div>

        <?php if ($order->note): ?>
        <div class="p-4 bg-accent-50/50 rounded-2xl border border-accent-100/50">
          <p class="text-[10px] font-bold text-accent-600 uppercase mb-1 flex items-center gap-1.5">
            <i data-lucide="sticky-note" class="w-3 h-3"></i> Catatan
          </p>
          <p class="text-xs text-neutral-600 italic font-medium">"<?= $order->note ?>"</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="lg:col-span-2 space-y-6">

    <?php if ($order->tracking_number): ?>
    <div
      class="bg-gradient-to-r from-neutral-800 to-neutral-900 p-6 rounded-[2rem] shadow-xl shadow-neutral-200 flex flex-col sm:flex-row items-center justify-between text-white relative overflow-hidden group">

      <div
        class="absolute right-0 top-0 p-4 opacity-10 transform translate-x-4 -translate-y-4 group-hover:scale-110 transition-transform duration-700">
        <i data-lucide="package-check" class="w-32 h-32"></i>
      </div>

      <div class="relative z-10 flex items-center gap-4">
        <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-green-400">
          <i data-lucide="truck" class="w-6 h-6"></i>
        </div>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-0.5">Nomor Resi / Kurir</p>
          <h3 class="text-xl md:text-2xl font-mono font-bold tracking-tight text-white"><?= $order->tracking_number ?>
          </h3>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-[2.5rem] border border-neutral-100 shadow-sm overflow-hidden relative">

      <div
        class="px-8 py-6 border-b border-dashed border-neutral-200 bg-neutral-50/30 flex justify-between items-center">
        <h3 class="font-display text-lg font-bold text-neutral-800 flex items-center gap-2">
          <i data-lucide="receipt" class="w-5 h-5 text-primary-500"></i> Rincian Menu
        </h3>
        <span class="text-[10px] font-extrabold bg-neutral-900 text-white px-3 py-1.5 rounded-full shadow-md">
          <?= count($items) ?> ITEMS
        </span>
      </div>

      <div class="p-8">
        <div class="space-y-8">
          <?php foreach($items as $item): ?>
          <div class="flex justify-between items-start group">
            <div class="flex items-start gap-5">
              <div
                class="w-16 h-16 bg-neutral-50 rounded-2xl flex items-center justify-center text-neutral-300 border border-neutral-200 group-hover:border-primary-200 transition-colors shrink-0">
                <i data-lucide="soup" class="w-7 h-7"></i>
              </div>

              <div>
                <p
                  class="font-bold text-neutral-800 text-base group-hover:text-primary-600 transition-colors line-clamp-2">
                  <?= $item->product_name ?>
                </p>
                <div class="flex items-center gap-2 mt-1">
                  <span class="px-2 py-0.5 bg-neutral-100 text-neutral-600 rounded-md text-xs font-bold">
                    x<?= $item->quantity ?>
                  </span>
                  <span class="text-xs text-neutral-400 font-medium">@ Rp
                    <?= number_format($item->price, 0, ',', '.') ?></span>
                </div>
              </div>
            </div>

            <div class="text-right">
              <p class="font-bold text-neutral-800">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="mt-12 pt-8 border-t-2 border-dashed border-neutral-100">
          <div class="space-y-3 max-w-sm ml-auto">
            <div class="flex justify-between text-sm font-medium text-neutral-400">
              <span>Subtotal</span>
              <span class="text-neutral-700">Rp
                <?= number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-sm font-medium text-neutral-400">
              <span>Ongkos Kirim</span>
              <span class="text-neutral-700">Rp <?= number_format($order->shipping_cost, 0, ',', '.') ?></span>
            </div>

            <div class="h-px bg-neutral-100 my-2"></div>

            <div class="flex justify-between items-end">
              <span class="font-display font-bold text-neutral-900 text-lg">Total Bayar</span>
              <span class="font-display font-black text-3xl text-primary-600 tracking-tight">
                Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
              </span>
            </div>
            <p class="text-[10px] text-right font-bold text-neutral-400 uppercase tracking-widest">
              Metode: <span class="text-neutral-600"><?= $order->payment_method ?></span>
            </p>
          </div>
        </div>
      </div>

      <div
        class="h-4 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIxMCI+PHBhdGggZD0iTTAgMEwxMCAxMEwyMCAwSDBaIiBmaWxsPSIjZjhmOWZhIi8+PC9zdmc+')] bg-repeat-x opacity-50">
      </div>
    </div>
  </div>
</div>

<div x-show="openResiModal" x-cloak
  class="fixed inset-0 bg-neutral-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">

  <div @click.outside="openResiModal = false"
    class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-white/20"
    x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
    x-transition:enter-end="opacity-100 scale-100 translate-y-0">

    <form action="<?= base_url('orders/update_resi/' . $order->id) ?>" method="POST">
      <div class="p-8 text-center bg-neutral-50 border-b border-dashed border-neutral-200">
        <div
          class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-purple-200">
          <i data-lucide="package-check" class="w-8 h-8"></i>
        </div>
        <h3 class="font-display text-xl font-bold text-neutral-800 uppercase tracking-tight">Kirim Pesanan</h3>
        <p class="text-sm text-neutral-500 font-medium mt-1">Masukkan info pengiriman agar pelanggan bisa melacak.</p>
      </div>

      <div class="p-8">
        <label for="tracking_number"
          class="block text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-3 ml-1">
          Nomor Resi / Info Kurir
        </label>
        <div class="relative group">
          <input type="text" id="tracking_number" name="tracking_number" required
            class="w-full px-5 py-4 pl-12 bg-neutral-50 border border-neutral-200 rounded-2xl focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all outline-none font-bold text-neutral-800 placeholder:font-normal placeholder:text-neutral-400"
            placeholder="Contoh: JNE-12345678">
          <div
            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-400 group-focus-within:text-purple-500 transition-colors">
            <i data-lucide="tag" class="w-5 h-5"></i>
          </div>
        </div>
      </div>

      <div class="p-8 pt-0 flex gap-3">
        <button type="button" @click="openResiModal = false"
          class="flex-1 py-4 px-4 rounded-xl text-sm font-bold text-neutral-500 bg-neutral-100 hover:bg-neutral-200 transition-all">
          Batal
        </button>
        <button type="submit"
          class="flex-[2] py-4 px-4 rounded-xl text-sm font-bold text-white bg-purple-600 hover:bg-purple-700 shadow-lg shadow-purple-200 transition-all active:scale-95 flex items-center justify-center gap-2">
          <i data-lucide="send" class="w-4 h-4"></i> Konfirmasi
        </button>
      </div>
    </form>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>