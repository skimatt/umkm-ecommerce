<?php 
// Variabel Helper untuk display
$cart_subtotal = $this->cart->total();
$shipping_cost = isset($shipping_cost) ? $shipping_cost : 0;
$grand_total = $cart_subtotal + $shipping_cost;
?>

<!-- MAIN WRAPPER -->
<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- HEADER -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-slate-900 flex items-center gap-3">
        <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
          <i data-lucide="lock-keyhole" class="w-6 h-6"></i>
        </div>
        Checkout Aman
      </h1>
      <p class="text-slate-500 mt-2 ml-1">Selesaikan pesanan Anda dengan mengisi detail pengiriman.</p>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-100 text-amber-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
      <?= $this->session->flashdata('message'); ?>
    </div>
    <?php endif; ?>

    <!-- FORM UTAMA -->
    <?= form_open('checkout', ['id' => 'checkout-form', 'class' => 'flex flex-col lg:flex-row gap-8 lg:gap-12']); ?>
    <input type="hidden" name="address_id" id="address_id"
      value="<?= $selected_address ? $selected_address->id : '' ?>">

    <!-- KOLOM KIRI: ALAMAT & PEMBAYARAN -->
    <div class="lg:w-2/3 space-y-8">

      <!-- SECTION 1: ALAMAT PENGIRIMAN -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-sm font-bold">1
          </div>
          <h2 class="font-bold text-slate-800 text-lg">Alamat Pengiriman</h2>
        </div>

        <div class="p-6 md:p-8">
          <?php if (empty($addresses)): ?>
          <!-- State: Belum Ada Alamat -->
          <div class="text-center py-8 px-4 bg-amber-50 border border-amber-100 rounded-xl">
            <div
              class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <i data-lucide="map-pin-off" class="w-6 h-6"></i>
            </div>
            <h3 class="text-amber-800 font-bold mb-1">Alamat Belum Tersedia</h3>
            <p class="text-amber-600 text-sm mb-4">Anda belum menyimpan alamat pengiriman. Silakan tambah alamat baru.
            </p>
            <a href="<?= base_url('profile/address') ?>"
              class="inline-flex items-center px-4 py-2 bg-amber-600 text-white text-sm font-bold rounded-lg hover:bg-amber-700 transition shadow-sm">
              <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Alamat
            </a>
          </div>
          <?php else: ?>
          <!-- List Alamat -->
          <div class="space-y-4">
            <?php foreach ($addresses as $addr): ?>
            <label class="relative block cursor-pointer group">
              <!-- UPDATE SOLUSI 2: Hapus submit(), hanya update value hidden input -->
              <input type="radio" name="address_selection" value="<?= $addr->id ?>" class="peer sr-only"
                <?= ($selected_address && $selected_address->id == $addr->id) ? 'checked' : '' ?>
                onclick="document.getElementById('address_id').value = this.value;">

              <!-- Card Container -->
              <div
                class="relative p-5 rounded-2xl border-2 border-slate-200 bg-white hover:border-indigo-300 transition-all duration-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md flex items-start gap-4">

                <!-- Indikator Centang (Pojok Kanan Atas) -->
                <div class="absolute top-0 right-0 p-0 hidden peer-checked:block animate-fade-in">
                  <div class="bg-indigo-600 text-white rounded-bl-xl rounded-tr-xl p-1.5 shadow-sm">
                    <i data-lucide="check" class="w-4 h-4"></i>
                  </div>
                </div>

                <!-- Visual Radio/Check Icon -->
                <div class="mt-1 flex-shrink-0">
                  <!-- Unchecked State (Lingkaran Abu) -->
                  <div
                    class="w-6 h-6 rounded-full border-2 border-slate-300 group-hover:border-indigo-400 peer-checked:hidden flex items-center justify-center bg-white">
                  </div>

                  <!-- Checked State (Lingkaran Biru + Centang) -->
                  <div
                    class="hidden peer-checked:flex w-6 h-6 rounded-full bg-indigo-600 border-2 border-indigo-600 items-center justify-center text-white shadow-sm ring-2 ring-indigo-100 transition-transform transform scale-100">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  </div>
                </div>

                <div class="flex-grow pr-6">
                  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-1">
                    <div class="flex items-center gap-2">
                      <span class="font-bold text-slate-900 text-base"><?= htmlspecialchars($addr->recipient) ?></span>
                      <?php if ($addr->is_primary): ?>
                      <span
                        class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-emerald-100 text-emerald-700 border border-emerald-200">Utama</span>
                      <?php endif; ?>
                    </div>
                    <div
                      class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-1 rounded mt-1 sm:mt-0 inline-block border border-slate-200">
                      <?= htmlspecialchars($addr->phone) ?>
                    </div>
                  </div>
                  <p class="text-sm text-slate-600 leading-relaxed mb-1">
                    <?= htmlspecialchars($addr->address_line_1) ?>
                  </p>
                  <p class="text-sm font-medium text-slate-500">
                    <?= htmlspecialchars($addr->city) ?>, <?= htmlspecialchars($addr->postal_code) ?>
                  </p>
                </div>
              </div>
            </label>
            <?php endforeach; ?>
          </div>
          <?= form_error('address_id', '<p class="text-red-500 text-sm mt-2 flex items-center"><i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>', '</p>'); ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- SECTION 2: METODE PEMBAYARAN -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-sm font-bold">2
          </div>
          <h2 class="font-bold text-slate-800 text-lg">Metode Pembayaran</h2>
        </div>

        <div class="p-6 md:p-8 space-y-4">
          <!-- Transfer Bank -->
          <label class="relative block cursor-pointer group">
            <input type="radio" name="payment_method" value="transfer" class="peer sr-only" checked>

            <div
              class="relative p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md transition-all duration-200 flex items-center gap-4">

              <!-- Indikator Centang (Pojok Kanan Atas) -->
              <div class="absolute top-0 right-0 p-0 hidden peer-checked:block animate-fade-in">
                <div class="bg-indigo-600 text-white rounded-bl-xl rounded-tr-xl p-1.5 shadow-sm">
                  <i data-lucide="check" class="w-3 h-3"></i>
                </div>
              </div>

              <!-- Icon -->
              <div
                class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center flex-shrink-0">
                <i data-lucide="landmark" class="w-6 h-6"></i>
              </div>

              <div class="flex-grow">
                <span class="block font-bold text-slate-900 group-hover:text-indigo-700 transition-colors">Transfer
                  Bank</span>
                <span class="block text-sm text-slate-500">Verifikasi manual oleh admin.</span>
              </div>

              <!-- Visual Check Circle -->
              <div class="flex-shrink-0">
                <div
                  class="w-6 h-6 rounded-full border-2 border-slate-300 group-hover:border-indigo-400 peer-checked:hidden bg-white">
                </div>
                <div
                  class="hidden peer-checked:flex w-6 h-6 rounded-full bg-indigo-600 border-2 border-indigo-600 items-center justify-center text-white shadow-sm ring-2 ring-indigo-100 transition-transform transform scale-100">
                  <i data-lucide="check" class="w-3.5 h-3.5"></i>
                </div>
              </div>
            </div>
          </label>

          <!-- COD -->
          <label class="relative block cursor-pointer group">
            <input type="radio" name="payment_method" value="cod" class="peer sr-only">

            <div
              class="relative p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md transition-all duration-200 flex items-center gap-4">

              <!-- Indikator Centang (Pojok Kanan Atas) -->
              <div class="absolute top-0 right-0 p-0 hidden peer-checked:block animate-fade-in">
                <div class="bg-indigo-600 text-white rounded-bl-xl rounded-tr-xl p-1.5 shadow-sm">
                  <i data-lucide="check" class="w-3 h-3"></i>
                </div>
              </div>

              <!-- Icon -->
              <div
                class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center flex-shrink-0">
                <i data-lucide="banknote" class="w-6 h-6"></i>
              </div>

              <div class="flex-grow">
                <span class="block font-bold text-slate-900 group-hover:text-indigo-700 transition-colors">Cash on
                  Delivery (COD)</span>
                <span class="block text-sm text-slate-500">Bayar tunai saat kurir sampai.</span>
              </div>

              <!-- Visual Check Circle -->
              <div class="flex-shrink-0">
                <div
                  class="w-6 h-6 rounded-full border-2 border-slate-300 group-hover:border-indigo-400 peer-checked:hidden bg-white">
                </div>
                <div
                  class="hidden peer-checked:flex w-6 h-6 rounded-full bg-indigo-600 border-2 border-indigo-600 items-center justify-center text-white shadow-sm ring-2 ring-indigo-100 transition-transform transform scale-100">
                  <i data-lucide="check" class="w-3.5 h-3.5"></i>
                </div>
              </div>
            </div>
          </label>
          <?= form_error('payment_method', '<p class="text-red-500 text-sm mt-2">', '</p>'); ?>
        </div>
      </div>

      <!-- SECTION 3: CATATAN -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-sm font-bold">3
          </div>
          <h2 class="font-bold text-slate-800 text-lg">Catatan Tambahan</h2>
        </div>
        <div class="p-6 md:p-8">
          <textarea name="note" rows="3" placeholder="Contoh: Tolong titipkan di pos satpam jika tidak ada orang."
            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-700 placeholder-slate-400"><?= set_value('note') ?></textarea>
        </div>
      </div>

    </div>

    <!-- KOLOM KANAN: RINGKASAN BIAYA (Sticky) -->
    <div class="lg:w-1/3">
      <div class="sticky top-28 bg-white rounded-2xl shadow-lg shadow-indigo-100 border border-indigo-50 p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-6 pb-4 border-b border-slate-100">Rincian Pembayaran</h2>

        <div class="space-y-4 mb-8">
          <!-- Subtotal -->
          <div class="flex justify-between text-slate-500 text-sm">
            <span>Subtotal Produk</span>
            <span class="font-medium text-slate-700">Rp <?= number_format($cart_subtotal, 0, ',', '.') ?></span>
          </div>

          <!-- Ongkir -->
          <div class="flex justify-between text-slate-500 text-sm">
            <div class="flex flex-col">
              <span>Biaya Pengiriman</span>
              <span class="text-[10px] text-slate-400 italic">Dari: <?= $store_city ?? 'Gudang Utama' ?></span>
            </div>
            <span class="font-bold <?= $shipping_cost > 0 ? 'text-slate-900' : 'text-emerald-600' ?>">
              <?= $shipping_cost > 0 ? 'Rp ' . number_format($shipping_cost, 0, ',', '.') : 'Gratis' ?>
            </span>
          </div>

          <!-- Info Tujuan -->
          <div class="bg-slate-50 rounded-lg p-3 border border-slate-100 text-xs text-slate-500">
            <?php if ($selected_address): ?>
            <i data-lucide="truck" class="inline w-3 h-3 mr-1 text-indigo-500"></i>
            Tujuan: <strong><?= htmlspecialchars($selected_address->city) ?></strong>
            <?php else: ?>
            <i data-lucide="alert-circle" class="inline w-3 h-3 mr-1 text-amber-500"></i>
            Pilih alamat untuk hitung ongkir.
            <?php endif; ?>
          </div>

          <!-- Total -->
          <div class="border-t border-dashed border-slate-200 pt-4 mt-4">
            <div class="flex justify-between items-end">
              <span class="text-base font-bold text-slate-800">Total Tagihan</span>
              <span class="text-2xl font-extrabold text-indigo-600">Rp
                <?= number_format($grand_total, 0, ',', '.') ?></span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <button type="submit"
          class="w-full flex justify-center items-center gap-2 py-4 px-6 bg-slate-900 text-white font-bold rounded-xl hover:bg-indigo-600 focus:ring-4 focus:ring-indigo-200 transition-all shadow-lg shadow-slate-900/20 hover:shadow-indigo-500/30 hover:-translate-y-0.5">
          <i data-lucide="check-circle" class="w-5 h-5"></i>
          Buat Pesanan
        </button>

        <a href="<?= base_url('cart') ?>"
          class="w-full mt-3 flex justify-center items-center gap-2 py-3 px-6 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-colors">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          Kembali ke Keranjang
        </a>

        <!-- Security Note -->
        <div class="mt-6 pt-6 border-t border-slate-50 flex items-center justify-center gap-2 text-xs text-slate-400">
          <i data-lucide="shield" class="w-3 h-3"></i>
          Data Anda dilindungi enkripsi SSL.
        </div>
      </div>
    </div>
    <?= form_close(); ?>

  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}

// RE-RENDER ICONS ON CHANGE (Agar icon centang muncul saat radio diklik)
document.addEventListener('change', () => {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});
</script>