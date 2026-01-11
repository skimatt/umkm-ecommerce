<?php 
// Helper Variables
$cart_subtotal = $this->cart->total();
$shipping_cost = isset($shipping_cost) ? $shipping_cost : 0;
$grand_total = $cart_subtotal + $shipping_cost;
?>

<main class="bg-[#FFFCF8] min-h-screen py-10 font-sans text-stone-700 selection:bg-orange-100 selection:text-orange-900"
  style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="mb-10 text-center">
      <div
        class="inline-flex items-center justify-center p-3 bg-white rounded-full border border-orange-100 shadow-sm mb-4">
        <i data-lucide="chef-hat" class="w-8 h-8 text-orange-500"></i>
      </div>
      <h1 class="font-display text-3xl md:text-4xl font-bold text-stone-800 mb-2">
        Selesaikan Pesanan
      </h1>
      <p class="text-stone-500 font-medium text-base">Tinggal selangkah lagi buat nikmatin makanannya!</p>
    </div>

    <?php if($this->session->flashdata('message')): ?>
    <div
      class="mb-8 p-4 rounded-2xl bg-orange-50 border border-orange-200 text-orange-800 flex items-center gap-4 shadow-sm animate-fade-in max-w-3xl mx-auto">
      <div class="p-2 bg-white rounded-full text-orange-500 shadow-sm">
        <i data-lucide="info" class="w-5 h-5"></i>
      </div>
      <span class="font-bold text-sm"><?= $this->session->flashdata('message'); ?></span>
    </div>
    <?php endif; ?>

    <?= form_open('checkout', ['id' => 'checkout-form', 'class' => 'flex flex-col lg:flex-row gap-8 lg:gap-12']); ?>
    <input type="hidden" name="address_id" id="address_id"
      value="<?= $selected_address ? $selected_address->id : '' ?>">

    <div class="lg:w-2/3 space-y-8">

      <section class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-stone-100 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-50 rounded-bl-[100px] -mr-10 -mt-10"></div>

        <div class="flex items-center gap-4 mb-6 relative z-10">
          <span
            class="flex items-center justify-center w-10 h-10 rounded-xl bg-stone-900 text-white text-lg font-display font-bold shadow-lg shadow-stone-300">1</span>
          <h2 class="font-display text-xl font-bold text-stone-800">Mau Dikirim Kemana?</h2>
        </div>

        <div class="space-y-4 relative z-10">
          <?php if (empty($addresses)): ?>
          <div class="text-center py-8 px-6 bg-stone-50 border-2 border-dashed border-stone-200 rounded-3xl">
            <div
              class="w-16 h-16 bg-white text-stone-300 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
              <i data-lucide="map-pin" class="w-8 h-8"></i>
            </div>
            <h3 class="font-bold text-stone-800 text-lg mb-2">Belum Ada Alamat</h3>
            <p class="text-stone-500 text-sm font-medium mb-6">Tambahin alamat dulu biar kurirnya nggak nyasar.</p>
            <a href="<?= base_url('profile/address') ?>"
              class="inline-flex items-center px-6 py-3 bg-orange-500 text-white text-sm font-bold rounded-xl hover:bg-orange-600 transition shadow-lg shadow-orange-200">
              <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Alamat Baru
            </a>
          </div>

          <?php else: ?>
          <div class="grid grid-cols-1 gap-4">
            <?php foreach ($addresses as $addr): ?>
            <label class="relative block cursor-pointer group">
              <input type="radio" name="address_selection" value="<?= $addr->id ?>" class="peer sr-only"
                <?= ($selected_address && $selected_address->id == $addr->id) ? 'checked' : '' ?>
                onclick="document.getElementById('address_id').value = this.value;">

              <div
                class="relative p-5 rounded-2xl border-2 border-stone-100 bg-stone-50/50 hover:border-orange-200 hover:bg-white transition-all duration-300 peer-checked:border-orange-500 peer-checked:bg-orange-50/30 peer-checked:shadow-md flex items-start gap-4">

                <div class="mt-1 flex-shrink-0">
                  <div
                    class="w-5 h-5 rounded-full border-2 border-stone-300 peer-checked:border-orange-500 peer-checked:bg-orange-500 transition-colors flex items-center justify-center">
                    <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                  </div>
                </div>

                <div class="flex-grow">
                  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-1">
                    <div class="flex items-center gap-2">
                      <span class="font-bold text-stone-900 text-base"><?= htmlspecialchars($addr->recipient) ?></span>
                      <?php if ($addr->is_primary): ?>
                      <span
                        class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-stone-200 text-stone-600">Utama</span>
                      <?php endif; ?>
                    </div>
                    <span
                      class="text-xs font-bold text-stone-500 bg-white px-2 py-1 rounded-md border border-stone-200 mt-2 sm:mt-0 w-fit">
                      <?= htmlspecialchars($addr->phone) ?>
                    </span>
                  </div>
                  <p class="text-stone-600 text-sm leading-relaxed font-medium">
                    <?= htmlspecialchars($addr->address_line_1) ?>
                  </p>
                  <p class="text-xs font-bold text-orange-600 mt-1 uppercase tracking-wide flex items-center gap-1">
                    <i data-lucide="map" class="w-3 h-3"></i>
                    <?= htmlspecialchars($addr->city) ?>, <?= htmlspecialchars($addr->postal_code) ?>
                  </p>
                </div>
              </div>
            </label>
            <?php endforeach; ?>
          </div>
          <?= form_error('address_id', '<p class="text-red-500 text-sm mt-3 flex items-center font-bold bg-red-50 p-2 rounded-lg w-fit"><i data-lucide="alert-triangle" class="w-4 h-4 mr-2"></i>', '</p>'); ?>
          <?php endif; ?>
        </div>
      </section>

      <section class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-stone-100">
        <div class="flex items-center gap-4 mb-6">
          <span
            class="flex items-center justify-center w-10 h-10 rounded-xl bg-stone-900 text-white text-lg font-display font-bold shadow-lg shadow-stone-300">2</span>
          <h2 class="font-display text-xl font-bold text-stone-800">Bayar Pake Apa?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <label class="relative block cursor-pointer group h-full">
            <input type="radio" name="payment_method" value="transfer" class="peer sr-only" checked>
            <div
              class="relative h-full p-6 rounded-2xl border-2 border-stone-100 bg-stone-50/50 hover:border-orange-200 hover:bg-white transition-all duration-300 peer-checked:border-orange-500 peer-checked:bg-orange-50/20 peer-checked:shadow-md flex flex-col items-center text-center gap-3">

              <div
                class="w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center mb-1 peer-checked:bg-orange-100 peer-checked:text-orange-600 text-stone-400 transition-colors border border-stone-100">
                <i data-lucide="landmark" class="w-7 h-7"></i>
              </div>

              <div>
                <span
                  class="block font-bold text-stone-800 text-lg group-hover:text-orange-600 transition-colors">Transfer
                  Bank</span>
                <span class="block text-xs text-stone-500 font-medium mt-1">Cek manual oleh admin.</span>
              </div>

              <div class="absolute top-4 right-4 hidden peer-checked:block bg-orange-500 text-white rounded-full p-1">
                <i data-lucide="check" class="w-3 h-3 stroke-[4]"></i>
              </div>
            </div>
          </label>

          <label class="relative block cursor-pointer group h-full">
            <input type="radio" name="payment_method" value="cod" class="peer sr-only">
            <div
              class="relative h-full p-6 rounded-2xl border-2 border-stone-100 bg-stone-50/50 hover:border-orange-200 hover:bg-white transition-all duration-300 peer-checked:border-orange-500 peer-checked:bg-orange-50/20 peer-checked:shadow-md flex flex-col items-center text-center gap-3">

              <div
                class="w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center mb-1 peer-checked:bg-orange-100 peer-checked:text-orange-600 text-stone-400 transition-colors border border-stone-100">
                <i data-lucide="wallet" class="w-7 h-7"></i>
              </div>

              <div>
                <span class="block font-bold text-stone-800 text-lg group-hover:text-orange-600 transition-colors">Bayar
                  Ditempat (COD)</span>
                <span class="block text-xs text-stone-500 font-medium mt-1">Bayar pas makanan sampai.</span>
              </div>

              <div class="absolute top-4 right-4 hidden peer-checked:block bg-orange-500 text-white rounded-full p-1">
                <i data-lucide="check" class="w-3 h-3 stroke-[4]"></i>
              </div>
            </div>
          </label>
        </div>
        <?= form_error('payment_method', '<p class="text-red-500 text-sm mt-3 font-bold bg-red-50 p-2 rounded-lg w-fit">', '</p>'); ?>
      </section>

      <section class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-stone-100">
        <div class="flex items-center gap-4 mb-4">
          <span
            class="flex items-center justify-center w-10 h-10 rounded-xl bg-stone-900 text-white text-lg font-display font-bold shadow-lg shadow-stone-300">3</span>
          <h2 class="font-display text-xl font-bold text-stone-800">Catatan Tambahan</h2>
        </div>
        <div
          class="bg-stone-50 p-1 rounded-2xl border border-stone-200 focus-within:border-orange-300 focus-within:ring-4 focus-within:ring-orange-100 transition-all">
          <textarea name="note" rows="3" placeholder="Contoh: Jangan terlalu pedas, atau titip di pos satpam."
            class="w-full px-5 py-4 bg-transparent border-none focus:ring-0 text-stone-700 placeholder-stone-400 resize-none text-sm font-medium rounded-xl"><?= set_value('note') ?></textarea>
        </div>
      </section>

    </div>

    <div class="lg:w-1/3">
      <div
        class="sticky top-28 bg-white rounded-[2rem] shadow-xl shadow-stone-200/50 border border-stone-100 p-8 relative overflow-hidden">

        <div
          class="absolute top-0 left-0 w-full h-3 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIxMCI+PHBhdGggZD0iTTAgMTBMMTAgMEwyMCAxMEgwWiIgZmlsbD0iI2ZmZmZmZiIvPjwvc3ZnPg==')] bg-repeat-x transform rotate-180 -mt-2">
        </div>

        <h2
          class="font-display text-xl font-bold text-stone-800 mb-6 pb-4 border-b-2 border-dashed border-stone-200 flex items-center justify-between">
          <span>Rincian Bayar</span>
          <i data-lucide="receipt" class="w-5 h-5 text-orange-500"></i>
        </h2>

        <div class="space-y-4 mb-8">
          <div class="flex justify-between text-stone-500 text-sm font-medium">
            <span>Subtotal Menu</span>
            <span class="text-stone-800 font-bold">Rp <?= number_format($cart_subtotal, 0, ',', '.') ?></span>
          </div>

          <div class="flex justify-between text-stone-500 text-sm font-medium">
            <div class="flex flex-col">
              <span>Ongkos Kirim</span>
              <?php if($selected_address): ?>
              <span class="text-[10px] text-green-600 font-bold bg-green-50 px-1.5 py-0.5 rounded w-fit mt-0.5">Ke:
                <?= htmlspecialchars($selected_address->city) ?></span>
              <?php endif; ?>
            </div>
            <span class="font-bold <?= $shipping_cost > 0 ? 'text-stone-800' : 'text-green-600' ?>">
              <?= $shipping_cost > 0 ? 'Rp ' . number_format($shipping_cost, 0, ',', '.') : 'GRATIS' ?>
            </span>
          </div>

          <div class="border-t-2 border-dashed border-stone-200 pt-4 mt-2 bg-orange-50/50 -mx-8 px-8 pb-4">
            <div class="flex justify-between items-end">
              <span class="text-base font-bold text-stone-800">Total Akhir</span>
              <span class="text-2xl font-display font-bold text-orange-600">
                Rp <?= number_format($grand_total, 0, ',', '.') ?>
              </span>
            </div>
          </div>
        </div>

        <button type="submit"
          class="w-full flex justify-center items-center gap-3 py-4 px-6 bg-stone-900 text-white font-bold rounded-2xl hover:bg-orange-600 focus:ring-4 focus:ring-orange-200 transition-all shadow-lg shadow-stone-300 hover:shadow-orange-300 hover:-translate-y-1 active:scale-[0.98]">
          <i data-lucide="shopping-bag" class="w-5 h-5"></i>
          Buat Pesanan Sekarang
        </button>

        <a href="<?= base_url('cart') ?>"
          class="w-full mt-4 flex justify-center items-center gap-2 py-3 px-6 text-xs font-bold uppercase tracking-widest text-stone-400 hover:text-orange-600 transition-colors bg-white border border-transparent hover:border-stone-200 rounded-xl">
          <i data-lucide="arrow-left" class="w-3 h-3"></i>
          Kembali ke Keranjang
        </a>

        <div class="mt-6 pt-4 border-t border-stone-100 text-center">
          <p
            class="text-[10px] text-stone-400 font-bold uppercase tracking-wider flex items-center justify-center gap-1">
            <i data-lucide="shield-check" class="w-3 h-3 text-green-500"></i> Transaksi Aman & Terjamin
          </p>
        </div>
      </div>

      <div
        class="w-full h-4 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIxMCI+PHBhdGggZD0iTTAgMEwxMCAxMEwyMCAwSDBaIiBmaWxsPSIjZmZmZmZmIi8+PC9zdmc+')] bg-repeat-x relative -top-4 z-10">
      </div>
    </div>

    <?= form_close(); ?>
  </div>
</main>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}

// Re-render icons on change (for radio visual updates)
document.addEventListener('change', () => {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});
</script>