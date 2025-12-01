<div class="bg-[#F8FAFC] min-h-screen pb-20 font-sans text-slate-600 selection:bg-indigo-100 selection:text-indigo-700"
  style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <div class="bg-white border-b border-slate-200 pt-10 pb-12 shadow-sm relative overflow-hidden">
    <div
      class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-3">
        <?php if ($keyword): ?>
        Hasil Pencarian: <span
          class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">"<?= htmlspecialchars($keyword) ?>"</span>
        <?php elseif ($current_category): ?>
        Kategori: <span
          class="text-indigo-600 capitalize decoration-indigo-200 underline decoration-4 underline-offset-4"><?= htmlspecialchars($current_category) ?></span>
        <?php else: ?>
        Semua Produk
        <?php endif; ?>
      </h1>
      <p class="text-slate-500 text-lg font-medium flex items-center gap-2">
        <i data-lucide="layers" class="w-5 h-5 text-slate-400"></i>
        Ditemukan <strong><?= count($products) ?></strong> produk yang sesuai.
      </p>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-10">

      <div class="lg:col-span-1">
        <div
          class="bg-white rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 p-6 sticky top-28 transition-all hover:shadow-xl hover:shadow-slate-200/60">

          <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
              <i data-lucide="sliders-horizontal" class="w-5 h-5 text-indigo-600"></i> Filter
            </h3>
            <?php if($keyword || $current_category): ?>
            <a href="<?= base_url('search') ?>"
              class="text-xs font-bold text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-full transition-colors flex items-center gap-1">
              <i data-lucide="x" class="w-3 h-3"></i> Reset
            </a>
            <?php endif; ?>
          </div>

          <form action="<?= base_url('search') ?>" method="GET" class="space-y-6">

            <div>
              <label for="q" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kata
                Kunci</label>
              <div class="relative group">
                <input type="text" name="q" id="q" placeholder="Cari produk..."
                  value="<?= htmlspecialchars($keyword ?? '') ?>"
                  class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-sm font-medium text-slate-700 placeholder:text-slate-400 shadow-sm">
                <div
                  class="absolute left-0 top-0 mt-3 ml-3 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                  <i data-lucide="search" class="w-5 h-5"></i>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Kategori</label>
              <div class="space-y-2 max-h-[300px] overflow-y-auto custom-scrollbar pr-1">

                <?php $isAllActive = empty($current_category); ?>
                <label
                  class="cursor-pointer group flex items-center justify-between p-3 rounded-xl transition-all duration-200 border <?= $isAllActive ? 'bg-indigo-50 border-indigo-200 shadow-sm' : 'bg-transparent border-transparent hover:bg-slate-50' ?>">
                  <div class="flex items-center w-full">
                    <input type="radio" name="cat" value="" class="hidden" <?= $isAllActive ? 'checked' : '' ?>>

                    <span
                      class="w-5 h-5 rounded-full border flex items-center justify-center mr-3 flex-shrink-0 transition-colors <?= $isAllActive ? 'border-indigo-600 bg-white' : 'border-slate-300 bg-slate-50 group-hover:border-indigo-300' ?>">
                      <?php if($isAllActive): ?>
                      <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-in zoom-in"></span>
                      <?php endif; ?>
                    </span>

                    <span
                      class="text-sm font-bold <?= $isAllActive ? 'text-indigo-700' : 'text-slate-600 group-hover:text-slate-900' ?>">
                      Semua Kategori
                    </span>
                  </div>
                </label>

                <?php foreach($categories as $cat): 
                      // Logika Highlight: Cek apakah slug kategori sama dengan yang ada di URL
                      $isActive = ($current_category == $cat->slug);
                ?>
                <label
                  class="cursor-pointer group flex items-center justify-between p-3 rounded-xl transition-all duration-200 border <?= $isActive ? 'bg-indigo-50 border-indigo-200 shadow-sm' : 'bg-transparent border-transparent hover:bg-slate-50' ?>">
                  <div class="flex items-center w-full">
                    <input type="radio" name="cat" value="<?= $cat->slug ?>" class="hidden"
                      <?= $isActive ? 'checked' : '' ?>>

                    <span
                      class="w-5 h-5 rounded-full border flex items-center justify-center mr-3 flex-shrink-0 transition-colors <?= $isActive ? 'border-indigo-600 bg-white' : 'border-slate-300 bg-slate-50 group-hover:border-indigo-300' ?>">
                      <?php if($isActive): ?>
                      <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-in zoom-in"></span>
                      <?php endif; ?>
                    </span>

                    <span
                      class="text-sm font-semibold <?= $isActive ? 'text-indigo-700' : 'text-slate-600 group-hover:text-slate-900' ?>">
                      <?= $cat->name ?>
                    </span>
                  </div>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <button type="submit"
              class="w-full py-3.5 px-4 bg-slate-900 text-white rounded-xl hover:bg-indigo-600 active:scale-[0.98] transition-all duration-300 font-bold text-sm shadow-lg shadow-slate-900/20 hover:shadow-indigo-500/40 flex items-center justify-center gap-2">
              <i data-lucide="check-circle-2" class="w-4 h-4"></i>
              Terapkan Filter
            </button>
          </form>
        </div>
      </div>

      <div class="lg:col-span-3">

        <?php if (empty($products)): ?>
        <div
          class="flex flex-col items-center justify-center py-24 bg-white rounded-3xl border-2 border-dashed border-slate-200 text-center px-4 h-full">
          <div class="relative mb-6">
            <div class="absolute inset-0 bg-indigo-100 rounded-full animate-ping opacity-20"></div>
            <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center relative z-10">
              <i data-lucide="search-x" class="w-10 h-10 text-indigo-400"></i>
            </div>
          </div>
          <h2 class="text-2xl font-bold text-slate-900 mb-2">Produk Tidak Ditemukan</h2>
          <p class="text-slate-500 max-w-md mx-auto mb-8 leading-relaxed font-medium">
            Maaf, kami tidak menemukan produk yang sesuai dengan kriteria Anda.
          </p>
          <a href="<?= base_url('search') ?>"
            class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-50 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm group">
            <i data-lucide="rotate-ccw" class="w-4 h-4 mr-2 transition-transform group-hover:-rotate-180"></i>
            Reset Pencarian
          </a>
        </div>

        <?php else: ?>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8">
          <?php foreach($products as $p): ?>

          <div
            class="group relative bg-white rounded-2xl border border-slate-100 hover:border-indigo-100/50 transition-all duration-300 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] hover:-translate-y-1.5 flex flex-col h-full overflow-hidden">

            <a href="<?= base_url('home/detail/' . $p->slug) ?>"
              class="block relative w-full overflow-hidden bg-slate-100">
              <div class="aspect-square relative">
                <img src="<?= base_url('uploads/products/' . ($p->main_image ?? 'default.jpg')) ?>"
                  onerror="this.src='https://placehold.co/400x400/f8fafc/cbd5e1?text=Produk'" alt="<?= $p->name ?>"
                  class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110">

                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-300"></div>

                <?php if($p->stock < 1): ?>
                <div class="absolute inset-0 bg-white/70 backdrop-blur-[2px] flex items-center justify-center z-10">
                  <span
                    class="bg-slate-900 text-white px-4 py-1.5 text-xs font-bold rounded-full uppercase tracking-wider shadow-xl transform rotate-[-5deg]">Habis</span>
                </div>
                <?php endif; ?>
              </div>
            </a>

            <div class="p-5 flex flex-col flex-grow">
              <div class="mb-3">
                <span
                  class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50/80 px-2.5 py-1 rounded-md">
                  <?= isset($p->category_name) ? $p->category_name : 'Umum' ?>
                </span>
              </div>

              <h3
                class="text-slate-900 font-bold text-[15px] leading-snug mb-2 line-clamp-2 group-hover:text-indigo-600 transition-colors cursor-pointer">
                <a href="<?= base_url('home/detail/' . $p->slug) ?>">
                  <?= $p->name ?>
                </a>
              </h3>

              <p class="text-slate-500 text-xs line-clamp-2 leading-relaxed mb-4 flex-grow">
                <?= $p->description ?>
              </p>

              <div class="pt-4 border-t border-slate-50 flex items-end justify-between mt-auto">
                <div class="flex flex-col">
                  <span class="text-[11px] text-slate-400 font-medium mb-0.5">Harga</span>
                  <span class="text-lg font-extrabold text-slate-900 tracking-tight">
                    Rp <?= number_format($p->price, 0, ',', '.') ?>
                  </span>
                </div>

                <?php if($p->stock > 0): ?>
                <?= form_open('cart/add', ['class' => 'inline', 'onsubmit' => "animateCartBtn(this.querySelector('button'));"]); ?>
                <input type="hidden" name="id" value="<?= $p->id ?>">
                <input type="hidden" name="name" value="<?= $p->name ?>">
                <input type="hidden" name="price" value="<?= $p->price ?>">
                <input type="hidden" name="qty" value="1">

                <button type="submit"
                  class="w-10 h-10 flex items-center justify-center bg-slate-900 text-white rounded-xl hover:bg-indigo-600 active:scale-95 transition-all duration-300 shadow-lg shadow-slate-900/20 hover:shadow-indigo-600/40 relative overflow-hidden">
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

          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<script>
// Init Icons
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