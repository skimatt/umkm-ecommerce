<!-- MAIN WRAPPER -->
<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- HEADER -->
    <h1 class="text-3xl font-extrabold text-slate-900 mb-8 flex items-center gap-3">
      <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
      </div>
      Keranjang Belanja
      <span
        class="text-lg font-medium text-slate-500 ml-2 bg-white px-3 py-1 rounded-full border border-slate-200 shadow-sm">
        <?= $this->cart->total_items() ?> Item
      </span>
    </h1>

    <?php if ($this->cart->total_items() > 0): ?>

    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">

      <!-- KOLOM KIRI: LIST PRODUK -->
      <div class="lg:w-2/3 space-y-6">

        <!-- Notifikasi Flashdata -->
        <?php if ($this->session->flashdata('message')): ?>
        <div
          class="p-4 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
          <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
          <?= $this->session->flashdata('message'); ?>
        </div>
        <?php endif; ?>

        <!-- Card Container -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
          <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <h2 class="font-bold text-slate-700">Daftar Produk</h2>
            <a href="<?= base_url('cart/clear') ?>"
              class="text-xs font-semibold text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1.5 rounded-lg transition"
              onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
              Kosongkan Semua
            </a>
          </div>

          <ul class="divide-y divide-slate-100">
            <?php foreach ($cart_items as $items): ?>
            <li class="p-6 transition hover:bg-slate-50/50 group">
              <div class="flex flex-col sm:flex-row gap-6">

                <?php 
$slug = $items['slug'] ?? null;
$detail_url = $slug ? base_url('home/detail/' . $slug) : 'javascript:void(0);';
?>
                <div class="flex-shrink-0">
                  <a href="<?= $detail_url ?>"
                    class="block w-24 h-24 sm:w-32 sm:h-32 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 relative">

                    <img src="<?= base_url('uploads/products/' . $items['image']) ?>"
                      onerror="this.src='https://placehold.co/128x128/f1f5f9/94a3b8?text=No+Img'"
                      alt="<?= $items['name'] ?>"
                      class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                  </a>
                </div>


                <!-- 2. Info Produk -->
                <div class="flex-1 flex flex-col justify-between">
                  <div>
                    <div class="flex justify-between items-start">
                      <h3 class="text-lg font-bold text-slate-800 leading-snug hover:text-indigo-600 transition-colors">
                        <a href="<?= base_url('home/detail/' . ($items['slug'] ?? '#')) ?>">
                          <?= $items['name'] ?>
                        </a>
                      </h3>
                      <a href="<?= base_url('cart/remove/'.$items['rowid']) ?>"
                        class="text-slate-400 hover:text-red-500 p-1 hover:bg-red-50 rounded-lg transition"
                        title="Hapus item" onclick="return confirm('Hapus produk ini dari keranjang?')">
                        <i data-lucide="x" class="w-5 h-5"></i>
                      </a>
                    </div>
                    <p class="text-sm font-medium text-slate-500 mt-1">
                      Satuan: <span class="font-mono text-slate-700">Rp
                        <?= number_format($items['price'], 0, ',', '.') ?></span>
                    </p>
                  </div>

                  <!-- Bottom Row: Qty & Subtotal -->
                  <div class="flex flex-wrap items-end justify-between gap-4 mt-4">

                    <!-- Quantity Controller (Modern Pill) -->
                    <?= form_open('cart/update'); ?>
                    <input type="hidden" name="rowid" value="<?= $items['rowid'] ?>">
                    <div class="flex items-center border border-slate-200 rounded-full bg-white shadow-sm h-10">
                      <button type="submit" name="qty" value="<?= $items['qty'] - 1 ?>"
                        class="w-10 h-full flex items-center justify-center text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-l-full transition disabled:opacity-50"
                        <?= $items['qty'] <= 1 ? 'disabled' : '' ?>>
                        <i data-lucide="minus" class="w-3 h-3"></i>
                      </button>

                      <input type="text" value="<?= $items['qty'] ?>" readonly
                        class="w-10 text-center text-sm font-bold text-slate-800 border-none focus:ring-0 p-0 bg-transparent">

                      <button type="submit" name="qty" value="<?= $items['qty'] + 1 ?>"
                        class="w-10 h-full flex items-center justify-center text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-r-full transition">
                        <i data-lucide="plus" class="w-3 h-3"></i>
                      </button>
                    </div>
                    <?= form_close(); ?>

                    <!-- Subtotal -->
                    <div class="text-right">
                      <p class="text-xs text-slate-400 font-medium uppercase tracking-wider mb-0.5">Subtotal</p>
                      <p class="text-lg font-extrabold text-indigo-600">
                        Rp <?= number_format($items['subtotal'], 0, ',', '.') ?>
                      </p>
                    </div>
                  </div>
                </div>

              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Tombol Lanjut Belanja (Mobile/Tablet Flow) -->
        <div class="mt-6">
          <a href="<?= base_url('search') ?>"
            class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-indigo-600 transition group">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-1"></i>
            Lanjut Belanja
          </a>
        </div>
      </div>

      <!-- KOLOM KANAN: RINGKASAN (Sticky Sidebar) -->
      <div class="lg:w-1/3">
        <div class="bg-white rounded-2xl shadow-lg shadow-indigo-100 border border-indigo-50 p-6 sticky top-28">
          <h2 class="text-lg font-bold text-slate-900 mb-6 pb-4 border-b border-slate-100">Ringkasan Pesanan</h2>

          <div class="space-y-4 mb-8">
            <div class="flex justify-between text-slate-500 text-sm">
              <span>Total Item (<?= $this->cart->total_items() ?>)</span>
              <span class="font-medium text-slate-700">Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-slate-500 text-sm">
              <span>Pajak (PPN)</span>
              <span class="text-emerald-600 font-medium">Gratis</span>
            </div>
            <div class="border-t border-dashed border-slate-200 pt-4 mt-4">
              <div class="flex justify-between items-end">
                <span class="text-base font-bold text-slate-800">Total Belanja</span>
                <span class="text-2xl font-extrabold text-indigo-600">Rp
                  <?= number_format($this->cart->total(), 0, ',', '.') ?></span>
              </div>
              <p class="text-xs text-slate-400 text-right mt-1">Belum termasuk ongkir</p>
            </div>
          </div>

          <!-- Checkout Button -->
          <a href="<?= base_url('checkout') ?>"
            class="w-full flex justify-center items-center gap-2 py-4 px-6 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
            Proses Checkout
            <i data-lucide="arrow-right" class="w-5 h-5"></i>
          </a>

          <!-- Trust Signals -->
          <div class="mt-6 pt-6 border-t border-slate-50 text-center">
            <p class="text-xs text-slate-400 mb-3 font-medium">Metode Pembayaran Aman</p>
            <div class="flex justify-center gap-3 opacity-60 grayscale hover:grayscale-0 transition-all duration-300">
              <!-- Placeholder Icons (Bisa diganti image logo bank) -->
              <div class="h-6 w-10 bg-slate-200 rounded"></div>
              <div class="h-6 w-10 bg-slate-200 rounded"></div>
              <div class="h-6 w-10 bg-slate-200 rounded"></div>
              <div class="h-6 w-10 bg-slate-200 rounded"></div>
            </div>
            <div class="mt-4 flex items-center justify-center gap-1.5 text-xs text-slate-400">
              <i data-lucide="shield-check" class="w-3 h-3 text-emerald-500"></i>
              Jaminan 100% Aman
            </div>
          </div>
        </div>
      </div>

    </div>

    <?php else: ?>

    <!-- EMPTY STATE (Keranjang Kosong) -->
    <div class="flex flex-col items-center justify-center py-20 px-4">
      <div class="relative w-40 h-40 mb-6">
        <div class="absolute inset-0 bg-indigo-50 rounded-full animate-pulse"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <i data-lucide="shopping-cart" class="w-16 h-16 text-indigo-300"></i>
        </div>
      </div>

      <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-3 text-center">Keranjang Anda Kosong</h2>
      <p class="text-slate-500 text-lg max-w-md text-center mb-10 leading-relaxed">
        Sepertinya Anda belum menemukan barang impian. Yuk, telusuri katalog kami dan temukan penawaran menarik!
      </p>

      <a href="<?= base_url('search') ?>"
        class="inline-flex items-center px-8 py-4 bg-indigo-600 text-white font-bold rounded-full hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-1">
        <i data-lucide="search" class="w-5 h-5 mr-2"></i>
        Mulai Belanja Sekarang
      </a>
    </div>

    <?php endif; ?>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>