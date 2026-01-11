<main class="flex-grow font-sans text-neutral-800 bg-texture overflow-x-hidden">

  <div id="toast-container" class="fixed bottom-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

  <div class="pt-12 pb-10 relative overflow-hidden bg-white border-b border-neutral-100">
    <div
      class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-primary-100/50 rounded-full blur-[100px] -z-10 mix-blend-multiply pointer-events-none">
    </div>
    <div
      class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-primary-50/50 rounded-full blur-[80px] -z-10 pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <h1 class="font-display text-3xl md:text-5xl font-black text-neutral-900 tracking-tight mb-4 leading-tight">
        <?php if ($keyword): ?>
        Hasil Cari: <span class="text-primary-600 italic">"<?= htmlspecialchars($keyword) ?>"</span>
        <?php elseif ($current_category): ?>
        Koleksi <span
          class="text-primary-600 capitalize underline decoration-primary-200 decoration-8 underline-offset-[-4px]"><?= htmlspecialchars($current_category) ?></span>
        <?php else: ?>
        Jelajahi <span class="text-primary-600">Semua Rasa</span>
        <?php endif; ?>
      </h1>
      <div class="flex items-center gap-3">
        <div
          class="flex items-center gap-2 px-3 py-1 bg-primary-600 text-white rounded-full text-xs font-black uppercase tracking-widest shadow-lg shadow-primary-200">
          <i data-lucide="package" class="w-3.5 h-3.5"></i>
          <?= count($products) ?> Varian
        </div>
        <p class="text-neutral-500 text-sm font-semibold italic">Siap kirim ke seluruh Indonesia</p>
      </div>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

      <div class="lg:col-span-3">
        <div
          class="bg-white rounded-[2.5rem] shadow-card border border-neutral-100 p-8 sticky top-28 transition-all overflow-hidden group">
          <div
            class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none group-hover:scale-110 transition-transform">
            <i data-lucide="filter" class="w-24 h-24"></i>
          </div>

          <div
            class="flex items-center justify-between mb-8 pb-5 border-b border-dashed border-neutral-100 relative z-10">
            <h3 class="font-display text-lg font-black text-neutral-900 flex items-center gap-2">
              <i data-lucide="sliders-horizontal" class="w-5 h-5 text-primary-500"></i> Filter
            </h3>
            <?php if($keyword || $current_category): ?>
            <a href="<?= base_url('search') ?>"
              class="text-[10px] font-black uppercase tracking-widest text-primary-600 hover:text-white bg-primary-50 hover:bg-primary-500 px-4 py-2 rounded-full transition-all flex items-center gap-1.5 shadow-sm">
              <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
            </a>
            <?php endif; ?>
          </div>

          <form action="<?= base_url('search') ?>" method="GET" class="space-y-8 relative z-10">
            <div>
              <label for="q"
                class="block text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] mb-3 ml-1">Nama
                Produk</label>
              <div class="relative group">
                <input type="text" name="q" id="q" placeholder="Cari keripik..."
                  value="<?= htmlspecialchars($keyword ?? '') ?>"
                  class="w-full pl-12 pr-4 py-4 bg-neutral-50 border-2 border-neutral-100 rounded-2xl focus:bg-white focus:outline-none focus:border-primary-400 focus:ring-4 focus:ring-primary-50 transition-all text-sm font-bold text-neutral-800 placeholder:text-neutral-400 shadow-sm">
                <div
                  class="absolute left-4 top-1/2 -translate-y-1/2 text-neutral-400 group-focus-within:text-primary-500 transition-colors">
                  <i data-lucide="search" class="w-5 h-5"></i>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] mb-4 ml-1">Kategori
                Rasa</label>
              <div class="space-y-2 max-h-[350px] overflow-y-auto no-scrollbar pr-1">

                <?php $isAllActive = empty($current_category); ?>
                <label class="cursor-pointer group block">
                  <input type="radio" name="cat" value="" class="hidden peer" <?= $isAllActive ? 'checked' : '' ?>>
                  <div
                    class="flex items-center justify-between px-4 py-3.5 rounded-2xl border-2 transition-all duration-300 peer-checked:bg-primary-50 peer-checked:border-primary-500 peer-checked:shadow-md border-neutral-100 bg-white hover:bg-neutral-50">
                    <div class="flex items-center gap-3">
                      <div
                        class="w-8 h-8 rounded-xl flex items-center justify-center bg-neutral-100 text-neutral-500 peer-checked:bg-primary-600 peer-checked:text-white transition-colors group-hover:bg-primary-100">
                        <i data-lucide="layers" class="w-4 h-4"></i>
                      </div>
                      <span
                        class="text-sm font-black text-neutral-700 peer-checked:text-primary-900 tracking-tight">Semua
                        Varian</span>
                    </div>
                    <i data-lucide="check"
                      class="w-4 h-4 text-primary-500 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                  </div>
                </label>

                <?php foreach($categories as $cat): 
                  $isActive = ($current_category == $cat->slug);
                ?>
                <label class="cursor-pointer group block">
                  <input type="radio" name="cat" value="<?= $cat->slug ?>" class="hidden peer"
                    <?= $isActive ? 'checked' : '' ?>>
                  <div
                    class="flex items-center justify-between px-4 py-3.5 rounded-2xl border-2 transition-all duration-300 peer-checked:bg-primary-50 peer-checked:border-primary-500 peer-checked:shadow-md border-neutral-100 bg-white hover:bg-neutral-50">
                    <div class="flex items-center gap-3">
                      <div
                        class="w-8 h-8 rounded-xl flex items-center justify-center bg-neutral-100 text-neutral-500 transition-colors">
                        <i data-lucide="tag" class="w-4 h-4"></i>
                      </div>
                      <span class="text-sm font-black text-neutral-700 tracking-tight"><?= $cat->name ?></span>
                    </div>
                    <i data-lucide="check"
                      class="w-4 h-4 text-primary-500 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                  </div>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <button type="submit"
              class="w-full py-4 px-6 bg-neutral-900 text-white rounded-2xl hover:bg-primary-600 hover:shadow-xl hover:shadow-primary-100 transition-all duration-300 font-black text-xs uppercase tracking-[0.2em] flex items-center justify-center gap-3 active:scale-95">
              Terapkan Filter
            </button>
          </form>
        </div>
      </div>

      <div class="lg:col-span-9">

        <?php if (empty($products)): ?>
        <div
          class="flex flex-col items-center justify-center py-24 bg-white rounded-[3rem] border-4 border-dashed border-neutral-100 text-center px-8 shadow-sm">
          <div class="relative mb-8">
            <div
              class="w-32 h-32 bg-primary-50 rounded-full flex items-center justify-center relative z-10 border-8 border-white shadow-xl">
              <i data-lucide="search-x" class="w-12 h-12 text-primary-300"></i>
            </div>
            <div class="absolute -bottom-2 -right-2 bg-spicy-600 p-3 rounded-full shadow-lg ring-4 ring-white">
              <i data-lucide="help-circle" class="w-5 h-5 text-white"></i>
            </div>
          </div>
          <h2 class="font-display text-2xl md:text-3xl font-black text-neutral-900 mb-3 tracking-tight">Rasa Tidak
            Ditemukan</h2>
          <p class="text-neutral-500 max-w-sm mx-auto mb-10 font-medium text-base leading-relaxed opacity-80">
            Maaf kak, varian yang kamu cari belum tersedia. Coba cek varian *best-seller* kami yang lain yuk!
          </p>
          <a href="<?= base_url('search') ?>"
            class="inline-flex items-center px-10 py-4 bg-primary-600 text-white font-black text-xs uppercase tracking-widest rounded-full hover:bg-neutral-900 transition-all shadow-xl shadow-primary-100 hover:-translate-y-1">
            Lihat Semua Koleksi
          </a>
        </div>

        <?php else: ?>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-5 md:gap-8">
          <?php foreach($products as $p): ?>

          <div
            class="group flex flex-col h-full bg-white rounded-[2.5rem] p-3 shadow-card border-2 border-transparent hover:border-primary-100 transition-all duration-500 relative">

            <div class="relative mb-4 overflow-hidden rounded-[2rem] bg-neutral-100 aspect-[4/5]">
              <a href="<?= base_url('home/detail/' . $p->slug) ?>" class="block w-full h-full">
                <img src="<?= base_url('uploads/products/' . ($p->main_image ?? 'default.jpg')) ?>"
                  onerror="this.src='https://placehold.co/400x500/fff7ed/f97316?text=Crunchy'" alt="<?= $p->name ?>"
                  class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-1000 group-hover:scale-110">

                <?php if($p->stock < 1): ?>
                <div class="absolute inset-0 bg-neutral-900/70 backdrop-blur-sm flex items-center justify-center z-10">
                  <span
                    class="text-white text-[11px] font-black bg-spicy-600 px-5 py-2 rounded-full uppercase tracking-[0.2em] border border-white/20 transform -rotate-6 shadow-xl">
                    Sold Out
                  </span>
                </div>
                <?php endif; ?>
              </a>
            </div>

            <div class="flex flex-col flex-grow px-2">
              <div class="mb-2">
                <span
                  class="text-[9px] font-black text-primary-600 uppercase tracking-[0.15em] bg-primary-50 px-3 py-1.5 rounded-lg inline-block border border-primary-100">
                  <?= isset($p->category_name) ? $p->category_name : 'Original' ?>
                </span>
              </div>

              <h3
                class="font-display text-base md:text-lg font-black text-neutral-900 leading-snug mb-3 group-hover:text-primary-600 transition-colors line-clamp-2 min-h-[3.5rem]">
                <a href="<?= base_url('home/detail/' . $p->slug) ?>">
                  <?= $p->name ?>
                </a>
              </h3>

              <div class="flex items-center justify-between mt-auto pt-4 border-t border-neutral-50">
                <div class="flex flex-col">
                  <span class="text-sm font-black text-primary-600">
                    Rp <?= number_format($p->price, 0, ',', '.') ?>
                  </span>
                </div>

                <?php if($p->stock > 0): ?>
                <?= form_open('cart/add', ['class' => 'inline form-add-to-cart']); ?>
                <input type="hidden" name="id" value="<?= $p->id ?>">
                <input type="hidden" name="name" value="<?= $p->name ?>">
                <input type="hidden" name="price" value="<?= $p->price ?>">
                <input type="hidden" name="qty" value="1">
                <button type="submit"
                  class="btn-cart-action w-10 h-10 flex items-center justify-center bg-neutral-900 text-white rounded-2xl hover:bg-primary-600 hover:scale-110 active:scale-95 transition-all shadow-lg shadow-primary-50">
                  <i data-lucide="plus" class="w-5 h-5"></i>
                </button>
                <?= form_close(); ?>
                <?php else: ?>
                <button disabled
                  class="w-10 h-10 flex items-center justify-center bg-neutral-100 text-neutral-300 rounded-2xl cursor-not-allowed">
                  <i data-lucide="package-x" class="w-5 h-5"></i>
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
</main>

<script>
// Logic Cart Button Animation & AJAX (Unified)
document.addEventListener('DOMContentLoaded', function() {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  const forms = document.querySelectorAll('.form-add-to-cart');
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = form.querySelector('.btn-cart-action');
      const originalContent = btn.innerHTML;

      // Loading Style
      btn.style.pointerEvents = 'none';
      btn.innerHTML = '<i data-lucide="loader-2" class="w-3.5 h-3.5 animate-spin"></i>';
      lucide.createIcons();

      const formData = new FormData(form);

      fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(res => res.json())
        .then(data => {
          if (data.status) {
            showToastSearch(data.message, 'success');
            // Update Badges
            document.querySelectorAll('.cart-count-badge').forEach(b => b.innerText = data.total_items);
            const cartNav = document.querySelector('a[href*="cart"] span.absolute');
            if (cartNav) cartNav.classList.remove('hidden');
          } else {
            showToastSearch('Gagal menambahkan.', 'error');
          }
        })
        .catch(() => showToastSearch('Koneksi error.', 'error'))
        .finally(() => {
          setTimeout(() => {
            btn.style.pointerEvents = 'auto';
            btn.innerHTML = originalContent;
            lucide.createIcons();
          }, 400);
        });
    });
  });
});

function showToastSearch(message, type) {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  const bgClass = 'bg-neutral-900';
  const iconName = type === 'success' ? 'check-circle-2' : 'alert-circle';
  const iconColor = type === 'success' ? 'text-green-400' : 'text-red-400';

  toast.className =
    `pointer-events-auto flex items-center gap-3 px-5 py-3.5 rounded-xl ${bgClass} text-white shadow-2xl border border-white/10 transform transition-all duration-500 translate-y-10 opacity-0 font-medium text-sm z-50`;
  toast.innerHTML = `<i data-lucide="${iconName}" class="w-5 h-5 ${iconColor}"></i><span>${message}</span>`;

  container.appendChild(toast);
  lucide.createIcons();
  requestAnimationFrame(() => toast.classList.remove('translate-y-10', 'opacity-0'));
  setTimeout(() => {
    toast.classList.add('translate-y-10', 'opacity-0');
    setTimeout(() => toast.remove(), 500);
  }, 2500);
}
</script>