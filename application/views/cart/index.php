<main class="flex-grow bg-[#FFFCF8] font-sans text-stone-700 selection:bg-orange-100 selection:text-orange-900"
  style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 min-h-[70vh]">

    <nav class="flex mb-8 text-sm font-bold text-stone-400 animate-fade-in">
      <a href="<?= base_url() ?>" class="hover:text-orange-500 transition-colors flex items-center gap-1">
        <i data-lucide="home" class="w-4 h-4"></i> Beranda
      </a>
      <span class="mx-2 text-stone-300">/</span>
      <span class="text-stone-800">Keranjang Makan</span>
    </nav>

    <div
      class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 pb-6 border-b border-stone-100 gap-4">
      <div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-stone-800 flex items-center gap-3">
          Pesanan Kamu
          <span
            class="text-xs font-bold text-white bg-red-500 px-3 py-1 rounded-lg tracking-wider transform -rotate-3 shadow-md">
            <?= $this->cart->total_items() ?> Menu
          </span>
        </h1>
        <p class="text-stone-500 text-sm mt-2 font-medium">Cek lagi pesananmu sebelum dibungkus ya!</p>
      </div>

      <?php if ($this->cart->total_items() > 0): ?>
      <a href="<?= base_url('cart/clear') ?>" onclick="return confirm('Yakin mau hapus semua pesanan?')"
        class="text-xs font-bold uppercase tracking-widest text-red-500 hover:text-white hover:bg-red-500 bg-red-50 px-5 py-3 rounded-xl transition-all flex items-center gap-2 shadow-sm hover:shadow-red-200">
        <i data-lucide="trash-2" class="w-4 h-4"></i>
        <span class="hidden sm:inline">Kosongkan Meja</span>
      </a>
      <?php endif; ?>
    </div>

    <?php if ($this->cart->total_items() > 0): ?>

    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">

      <div class="lg:w-2/3 space-y-5">

        <?php if ($this->session->flashdata('message')): ?>
        <div
          class="p-4 rounded-2xl bg-orange-50 border border-orange-100 text-orange-800 flex items-center gap-3 shadow-sm animate-fade-in">
          <div class="bg-orange-200 p-1 rounded-full"><i data-lucide="info" class="w-4 h-4 text-orange-700"></i></div>
          <span class="font-bold text-sm"><?= $this->session->flashdata('message'); ?></span>
        </div>
        <?php endif; ?>

        <div class="space-y-5">
          <?php foreach ($cart_items as $items): ?>
          <?php 
              $slug = $items['slug'] ?? null;
              $detail_url = $slug ? base_url('home/detail/' . $slug) : 'javascript:void(0);';
            ?>

          <div
            class="group bg-white p-4 sm:p-5 rounded-[2rem] border border-stone-100 shadow-sm hover:shadow-xl hover:shadow-orange-100/40 hover:border-orange-200 transition-all duration-300 relative overflow-hidden">

            <div
              class="absolute -right-10 -top-10 w-32 h-32 bg-orange-50 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
            </div>

            <div class="flex gap-4 sm:gap-6 relative z-10">
              <a href="<?= $detail_url ?>"
                class="flex-shrink-0 w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden bg-stone-100 border border-stone-100 shadow-inner">
                <img src="<?= base_url('uploads/products/' . ($items['image'] ?? 'default.jpg')) ?>"
                  onerror="this.src='https://placehold.co/200x200/fff7ed/ea580c?text=Yummy'" alt="<?= $items['name'] ?>"
                  class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700 ease-out">
              </a>

              <div class="flex-1 flex flex-col justify-between py-0.5">
                <div>
                  <div class="flex justify-between items-start gap-2">
                    <h3
                      class="font-display text-lg font-bold text-stone-800 leading-tight hover:text-orange-600 transition-colors line-clamp-2">
                      <a href="<?= $detail_url ?>"><?= $items['name'] ?></a>
                    </h3>

                    <a href="<?= base_url('cart/remove/'.$items['rowid']) ?>"
                      onclick="return confirm('Gak jadi pesan ini?')"
                      class="text-stone-300 hover:text-red-500 p-1.5 hover:bg-red-50 rounded-lg transition-colors flex-shrink-0"
                      title="Hapus Menu">
                      <i data-lucide="x" class="w-5 h-5"></i>
                    </a>
                  </div>

                  <p class="text-sm font-bold text-orange-600 mt-1">
                    Rp <?= number_format($items['price'], 0, ',', '.') ?>
                  </p>
                </div>

                <div class="flex flex-wrap items-end justify-between gap-4 mt-3">

                  <?= form_open('cart/update'); ?>
                  <input type="hidden" name="rowid" value="<?= $items['rowid'] ?>">

                  <div class="flex items-center bg-stone-100 rounded-xl h-10 px-1 w-fit shadow-inner">
                    <button type="submit" name="qty" value="<?= $items['qty'] - 1 ?>"
                      class="w-8 h-full flex items-center justify-center text-stone-500 hover:text-red-600 transition disabled:opacity-30 rounded-l-lg hover:bg-white"
                      <?= $items['qty'] <= 1 ? 'disabled' : '' ?>>
                      <i data-lucide="minus" class="w-4 h-4 stroke-[3]"></i>
                    </button>

                    <input type="text" value="<?= $items['qty'] ?>" readonly
                      class="w-10 text-center text-sm font-bold text-stone-800 bg-transparent border-none focus:ring-0 p-0 selection:bg-none">

                    <button type="submit" name="qty" value="<?= $items['qty'] + 1 ?>"
                      class="w-8 h-full flex items-center justify-center text-stone-500 hover:text-green-600 transition rounded-r-lg hover:bg-white">
                      <i data-lucide="plus" class="w-4 h-4 stroke-[3]"></i>
                    </button>
                  </div>
                  <?= form_close(); ?>

                  <div class="text-right">
                    <span class="block text-[10px] text-stone-400 font-bold uppercase tracking-wider">Subtotal</span>
                    <span class="text-lg font-bold text-stone-900">
                      Rp <?= number_format($items['subtotal'], 0, ',', '.') ?>
                    </span>
                  </div>

                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="pt-6">
          <a href="<?= base_url('search') ?>"
            class="inline-flex items-center text-sm font-bold text-stone-500 hover:text-orange-600 transition group tracking-wide uppercase bg-white px-4 py-2 rounded-full border border-stone-200 hover:border-orange-300 hover:shadow-md">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-1"></i>
            Tambah Menu Lain
          </a>
        </div>
      </div>

      <div class="lg:w-1/3">
        <div
          class="bg-white rounded-[2.5rem] shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] border border-stone-100 p-8 lg:sticky lg:top-28 relative overflow-hidden">

          <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-400 to-red-500"></div>

          <h2
            class="font-display text-xl font-bold text-stone-800 mb-6 pb-4 border-b border-dashed border-stone-200 flex items-center gap-2">
            <i data-lucide="receipt" class="w-5 h-5 text-orange-500"></i> Ringkasan
          </h2>

          <div class="space-y-4 mb-8">
            <div class="flex justify-between text-stone-500 text-sm font-medium">
              <span>Total Item (<?= $this->cart->total_items() ?>)</span>
              <span class="text-stone-800">Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></span>
            </div>

            <div class="border-t-2 border-dashed border-stone-100 pt-4 mt-2 bg-stone-50 -mx-8 px-8 pb-4">
              <div class="flex justify-between items-end">
                <span class="text-base font-bold text-stone-700">Total Bayar</span>
                <span class="text-2xl font-display font-bold text-orange-600">
                  Rp <?= number_format($this->cart->total(), 0, ',', '.') ?>
                </span>
              </div>
              <p class="text-[10px] text-stone-400 text-right mt-1">*Belum termasuk ongkir</p>
            </div>
          </div>

          <a href="<?= base_url('checkout') ?>"
            class="w-full flex justify-center items-center gap-2 py-4 px-6 bg-stone-900 text-white font-bold rounded-2xl hover:bg-orange-600 hover:shadow-lg hover:shadow-orange-200 transition-all duration-300 hover:-translate-y-1 active:scale-[0.98] shadow-md">
            Lanjut Pembayaran
            <i data-lucide="arrow-right" class="w-5 h-5"></i>
          </a>

          <div class="mt-8 text-center">
            <p class="text-[10px] text-stone-400 font-bold uppercase tracking-widest mb-3">Metode Pembayaran</p>
            <div class="flex justify-center gap-3 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
              <div
                class="h-8 w-12 bg-stone-200 rounded flex items-center justify-center text-[8px] font-bold text-stone-500">
                COD</div>
              <div
                class="h-8 w-12 bg-stone-200 rounded flex items-center justify-center text-[8px] font-bold text-stone-500">
                QRIS</div>
              <div
                class="h-8 w-12 bg-stone-200 rounded flex items-center justify-center text-[8px] font-bold text-stone-500">
                BANK</div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <?php else: ?>

    <div class="flex flex-col items-center justify-center py-20 px-4 text-center">
      <div class="relative w-48 h-48 mb-6">
        <div class="absolute inset-0 bg-orange-100 rounded-full animate-ping opacity-50"></div>
        <div
          class="absolute inset-4 bg-white rounded-full flex items-center justify-center border-4 border-orange-50 shadow-sm relative z-10">
          <i data-lucide="utensils-crossed" class="w-20 h-20 text-stone-300"></i>
        </div>
      </div>

      <h2 class="font-display text-3xl font-bold text-stone-800 mb-2">Perut Masih Kosong?</h2>
      <p class="text-stone-500 text-lg max-w-md mb-8 font-medium">
        Keranjangmu belum ada isinya nih. Yuk cari menu favoritmu sekarang sebelum kehabisan!
      </p>

      <a href="<?= base_url('search') ?>"
        class="inline-flex items-center px-10 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-full hover:shadow-xl hover:shadow-orange-300 transition-all hover:-translate-y-1">
        <i data-lucide="search" class="w-5 h-5 mr-2"></i>
        Cari Menu Lezat
      </a>
    </div>

    <?php endif; ?>
  </div>
</main>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>