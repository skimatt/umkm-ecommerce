<main class="flex-grow bg-[#F8FAFC] font-sans text-slate-600 selection:bg-indigo-100 selection:text-indigo-700"
  style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <section class="relative pt-28 pb-24 lg:pt-36 lg:pb-32 overflow-hidden bg-white">
    <!-- Soft Background Blobs -->
    <div
      class="absolute top-0 right-0 -mr-32 -mt-32 w-[520px] h-[520px] bg-indigo-50/70 rounded-full blur-[110px] -z-10 pointer-events-none">
    </div>
    <div
      class="absolute bottom-0 left-0 -ml-32 -mb-32 w-[420px] h-[420px] bg-blue-50/70 rounded-full blur-[90px] -z-10 pointer-events-none">
    </div>

    <!-- Noise Texture -->
    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-15 -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

        <!-- TEXT CONTENT -->
        <div class="order-2 lg:order-1 text-center lg:text-left relative z-10">

          <!-- Badge -->
          <div
            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-[11px] font-bold tracking-wide uppercase mb-6 animate-fade-in-up shadow-sm">
            <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
            <?= $settings->store_name ?? 'Official Store' ?>
          </div>

          <!-- Heading -->
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.08] mb-6">
            <span class="block"><?= $settings->hero_heading_1 ?? 'Belanja Kebutuhan' ?></span>
            <span
              class="block text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 animate-gradient-x">
              <?= $settings->hero_heading_2 ?? 'Lebih Modern.' ?>
            </span>
          </h1>

          <!-- Tagline -->
          <p class="mt-5 text-lg text-slate-600 max-w-lg mx-auto lg:mx-0 leading-relaxed font-medium">
            <?= $settings->tagline ?? 'Temukan berbagai produk pilihan terbaik dengan harga terjangkau. Kualitas terjamin.' ?>
          </p>

          <!-- Buttons -->
          <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
            <a href="#katalog"
              class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-2xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 transition-all duration-300 hover:-translate-y-1 hover:shadow-indigo-500/50">
              <i data-lucide="shopping-bag" class="w-5 h-5 mr-2"></i>
              Lihat Produk
            </a>

            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings->contact_phone ?? ''); ?>" target="_blank"
              class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-2xl bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-300 hover:-translate-y-1 shadow-sm hover:shadow-md">
              <i data-lucide="message-circle" class="w-5 h-5 mr-2 text-green-600"></i>
              Hubungi Kami
            </a>
          </div>
        </div>

        <!-- IMAGE CONTENT -->
        <div class="order-1 lg:order-2 relative group">
          <div
            class="relative rounded-3xl overflow-hidden bg-white/20 backdrop-blur-md border border-white/40 shadow-xl shadow-indigo-200/40 transition duration-700 hover:scale-[1.03] hover:shadow-indigo-300/60">

            <div
              class="absolute inset-0 rounded-3xl bg-gradient-to-br from-indigo-400/20 via-purple-500/20 to-indigo-600/20 opacity-0 group-hover:opacity-40 transition duration-700">
            </div>

            <img src="<?= base_url('uploads/banners/' . ($settings->hero_image ?? 'default_hero.jpg')) ?>"
              onerror="this.src='https://placehold.co/800x600/e0e7ff/4f46e5?text=Hero+Banner'"
              class="w-full h-full object-cover transition duration-[1200ms] group-hover:scale-110" />

          </div>
        </div>


      </div>
    </div>
  </section>


  <section
    class="sticky top-[64px] z-40 bg-white/80 backdrop-blur-xl border-b border-slate-200/60 py-4 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center gap-3 overflow-x-auto no-scrollbar pb-1 mask-linear-fade">
        <a href="<?= base_url('search') ?>"
          class="flex-shrink-0 px-5 py-2.5 rounded-full bg-slate-900 text-white text-sm font-bold shadow-lg shadow-slate-900/10 hover:bg-slate-800 hover:scale-105 transition-all duration-300">
          Semua
        </a>
        <?php foreach($categories as $cat): ?>
        <a href="<?= base_url('search?cat=' . $cat->slug) ?>"
          class="group flex-shrink-0 px-5 py-2.5 rounded-full bg-white border border-slate-200 text-slate-600 text-sm font-semibold hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-600 transition-all duration-300 whitespace-nowrap shadow-sm hover:shadow-md">
          <?= $cat->name ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="katalog" class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6 border-b border-slate-200 pb-6">
        <div>
          <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Pilihan</h2>
          <p class="text-slate-500 mt-2 text-base">Koleksi terpopuler minggu ini.</p>
        </div>
        <a href="<?= base_url('search') ?>"
          class="group inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-700 bg-white border border-slate-200 px-5 py-2.5 rounded-full transition-all hover:shadow-md hover:border-indigo-100">
          Lihat Semua
          <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
        </a>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 lg:gap-6">
        <?php 
        $count = 0; // Limit Counter
        foreach($products as $p): 
          if($count >= 10) break; // STOP di 10 produk (2 baris)
        ?>

        <div
          class="group relative bg-white rounded-2xl border border-slate-100 hover:border-indigo-100/50 transition-all duration-300 hover:shadow-[0_10px_30px_-10px_rgba(0,0,0,0.1)] hover:-translate-y-1 flex flex-col h-full overflow-hidden">

          <a href="<?= base_url('home/detail/' . $p->slug) ?>"
            class="block relative w-full overflow-hidden bg-slate-100">
            <div class="aspect-square relative">
              <img src="<?= base_url('uploads/products/' . ($p->main_image ?? 'default.jpg')) ?>"
                onerror="this.src='https://placehold.co/400x400/f8fafc/cbd5e1?text=Produk'" alt="<?= $p->name ?>"
                class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">

              <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-300"></div>

              <?php if($p->stock < 1): ?>
              <div class="absolute inset-0 bg-white/70 backdrop-blur-[2px] flex items-center justify-center z-10">
                <span
                  class="bg-slate-900 text-white px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wider shadow-lg transform rotate-[-5deg] border border-slate-900">Habis</span>
              </div>
              <?php endif; ?>
            </div>
          </a>

          <div class="p-4 flex flex-col flex-grow">
            <div class="mb-2">
              <span
                class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50/80 px-2 py-1 rounded-md">
                <?= isset($p->category_name) ? $p->category_name : 'Umum' ?>
              </span>
            </div>

            <h3
              class="text-slate-900 font-bold text-[15px] leading-snug mb-2 line-clamp-2 group-hover:text-indigo-600 transition-colors cursor-pointer min-h-[40px]">
              <a href="<?= base_url('home/detail/' . $p->slug) ?>">
                <?= $p->name ?>
              </a>
            </h3>

            <div class="mt-auto pt-3 border-t border-slate-50 flex items-center justify-between">
              <div class="flex flex-col">
                <span class="text-[10px] text-slate-400 font-medium">Harga</span>
                <span class="text-lg font-extrabold text-slate-900 tracking-tight">
                  Rp <?= number_format($p->price, 0, ',', '.') ?>
                </span>
              </div>

              <?php if($p->stock > 0): ?>
              <?= form_open('cart/add', ['class' => 'inline form-add-cart', 'onsubmit' => "animateCartBtn(this.querySelector('button'));"]); ?>
              <input type="hidden" name="id" value="<?= $p->id ?>">
              <input type="hidden" name="name" value="<?= $p->name ?>">
              <input type="hidden" name="price" value="<?= $p->price ?>">
              <input type="hidden" name="qty" value="1">

              <button type="submit"
                class="w-10 h-10 flex items-center justify-center bg-slate-900 text-white rounded-xl hover:bg-indigo-600 active:scale-95 transition-all duration-300 shadow-lg shadow-slate-900/20 hover:shadow-indigo-600/40 relative overflow-hidden"
                title="Tambah ke Keranjang">
                <i data-lucide="shopping-cart" class="w-5 h-5 icon-default"></i>
              </button>
              <?= form_close(); ?>
              <?php else: ?>
              <button disabled
                class="w-10 h-10 flex items-center justify-center bg-slate-100 text-slate-400 rounded-xl cursor-not-allowed border border-slate-200">
                <i data-lucide="slash" class="w-4 h-4"></i>
              </button>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <?php 
          $count++; 
          endforeach; 
        ?>
      </div>
    </div>
  </section>

  <section id="about" class="py-20 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 lg:gap-24 items-center">
        <div class="relative order-2 md:order-1 group">
          <div
            class="absolute inset-0 bg-indigo-600 rounded-[2rem] rotate-3 opacity-10 group-hover:rotate-6 transition-transform duration-500">
          </div>
          <div
            class="relative rounded-[2rem] overflow-hidden shadow-2xl shadow-slate-200 border border-slate-100 bg-white rotate-[-2deg] group-hover:rotate-0 transition-all duration-500 ease-out">
            <img src="<?= base_url('uploads/about/' . ($settings->about_image ?? 'default_about.jpg')) ?>"
              onerror="this.src='https://placehold.co/600x400/94a3b8/ffffff?text=About+Image'" alt="About Us"
              class="w-full h-auto object-cover transform group-hover:scale-105 transition duration-700">
          </div>
        </div>
        <div class="order-1 md:order-2">
          <span
            class="inline-block py-1 px-3 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-bold uppercase tracking-wider mb-5 border border-indigo-100">Tentang
            Kami</span>
          <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 leading-tight tracking-tight">
            <?= $settings->about_title ?? 'Cerita Kami' ?></h2>
          <div class="text-lg text-slate-500 space-y-5 leading-relaxed font-medium">
            <?php 
              $paragraphs = explode("\n", $settings->about_content ?? '');
              foreach($paragraphs as $p): if(trim($p) != ''): ?>
            <p><?= trim($p) ?></p>
            <?php endif; endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="bg-white py-20 border-t border-slate-100 relative overflow-hidden">
    <div class="absolute inset-0 opacity-[0.4]"
      style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 32px 32px;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 gap-y-12 sm:grid-cols-3 gap-x-12">
        <div class="flex flex-col items-center text-center sm:items-start sm:text-left group">
          <div
            class="flex items-center justify-center h-16 w-16 rounded-2xl bg-indigo-50 text-indigo-600 shadow-sm border border-indigo-100 mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
            <i data-lucide="check-circle" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Kualitas Terjamin</h3>
          <p class="text-slate-500 leading-relaxed text-sm">Produk melewati proses kurasi ketat.</p>
        </div>
        <div class="flex flex-col items-center text-center sm:items-start sm:text-left group">
          <div
            class="flex items-center justify-center h-16 w-16 rounded-2xl bg-indigo-50 text-indigo-600 shadow-sm border border-indigo-100 mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
            <i data-lucide="truck" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Pengiriman Cepat</h3>
          <p class="text-slate-500 leading-relaxed text-sm">Kerjasama dengan ekspedisi terbaik.</p>
        </div>
        <div class="flex flex-col items-center text-center sm:items-start sm:text-left group">
          <div
            class="flex items-center justify-center h-16 w-16 rounded-2xl bg-indigo-50 text-indigo-600 shadow-sm border border-indigo-100 mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
            <i data-lucide="shield-check" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Transaksi Aman</h3>
          <p class="text-slate-500 leading-relaxed text-sm">Pembayaran transparan dan aman.</p>
        </div>
      </div>
    </div>
  </section>

</main>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}

// ANIMASI KLIK TOMBOL KERANJANG
function animateCartBtn(btn) {
  btn.style.pointerEvents = 'none';
  btn.classList.add('scale-90', '!bg-indigo-700');
  btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin text-white"></i>';
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
}
</script>