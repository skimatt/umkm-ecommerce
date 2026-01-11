<main class="flex-grow font-sans text-neutral-800 bg-texture overflow-x-hidden">

  <div id="toast-container" class="fixed top-4 right-4 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10 min-h-[85vh]">

    <nav
      class="hidden md:flex mb-8 text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] items-center animate-fade-in">
      <a href="<?= base_url() ?>"
        class="hover:text-primary-600 transition-colors flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full shadow-sm border border-neutral-100">
        <i data-lucide="home" class="w-3 h-3 text-primary-500"></i> Home
      </a>
      <i data-lucide="chevron-right" class="w-3 h-3 mx-2 text-neutral-300"></i>
      <a href="<?= base_url('search?cat=' . ($product->category_slug ?? '')) ?>"
        class="bg-white px-3 py-1.5 rounded-full shadow-sm border border-neutral-100 hover:text-primary-600 transition-colors">
        <?= $product->category_name ?? 'Menu' ?>
      </a>
      <i data-lucide="chevron-right" class="w-3 h-3 mx-2 text-neutral-300"></i>
      <span class="text-primary-600"><?= $product->name ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14">

      <div class="lg:col-span-7 space-y-6"
        x-data="{ currentImage: '<?= base_url('uploads/products/' . ($product->main_image ?? 'default.jpg')) ?>' }">

        <div
          class="aspect-square w-full overflow-hidden bg-white rounded-[2rem] md:rounded-[3rem] border-4 border-white shadow-card relative group">
          <img :src="currentImage" onerror="this.src='https://placehold.co/800x800/fff7ed/f97316?text=Crunchy'"
            alt="<?= $product->name ?>"
            class="w-full h-full object-cover transition-transform duration-[1.5s] ease-in-out group-hover:scale-110">

          <?php if($product->stock < 1): ?>
          <div class="absolute inset-0 bg-neutral-900/60 backdrop-blur-sm flex items-center justify-center z-20">
            <span
              class="bg-red-600 text-white px-8 py-3 text-xl font-black rounded-2xl uppercase tracking-[0.2em] shadow-2xl transform -rotate-6 border-4 border-white/20">
              Stok Habis
            </span>
          </div>
          <?php endif; ?>
        </div>

        <?php if (!empty($product->gallery) || !empty($product->main_image)): ?>
        <div class="flex gap-3 overflow-x-auto pb-2 no-scrollbar px-1 justify-start">
          <button @click="currentImage = '<?= base_url('uploads/products/' . $product->main_image) ?>'"
            class="flex-shrink-0 w-20 h-20 rounded-2xl overflow-hidden border-2 transition-all shadow-sm"
            :class="currentImage === '<?= base_url('uploads/products/' . $product->main_image) ?>' ? 'border-primary-500 ring-2 ring-primary-100 scale-105' : 'border-white opacity-70 hover:opacity-100'">
            <img src="<?= base_url('uploads/products/' . $product->main_image) ?>" class="w-full h-full object-cover">
          </button>
          <?php foreach($product->gallery as $img): ?>
          <button @click="currentImage = '<?= base_url('uploads/products/' . $img->filename) ?>'"
            class="flex-shrink-0 w-20 h-20 rounded-2xl overflow-hidden border-2 transition-all shadow-sm"
            :class="currentImage === '<?= base_url('uploads/products/' . $img->filename) ?>' ? 'border-primary-500 ring-2 ring-primary-100 scale-105' : 'border-white opacity-70 hover:opacity-100'">
            <img src="<?= base_url('uploads/products/' . $img->filename) ?>" class="w-full h-full object-cover">
          </button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="lg:col-span-5 flex flex-col pt-2 pb-24 lg:pb-0">

        <div class="mb-8 border-b border-dashed border-neutral-200 pb-8">
          <div class="flex flex-wrap items-center gap-2 mb-4">
            <span
              class="px-3 py-1 rounded-lg bg-primary-50 text-primary-700 text-[10px] font-black uppercase tracking-widest border border-primary-100">
              <?= $product->category_name ?? 'Menu Favorit' ?>
            </span>
            <?php if($product->stock > 0): ?>
            <span
              class="flex items-center gap-1.5 text-[10px] font-black text-green-600 bg-green-50 px-2.5 py-1 rounded-lg border border-green-100 uppercase tracking-widest">
              <span class="relative flex h-2 w-2">
                <span
                  class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
              </span>
              Tersedia
            </span>
            <?php endif; ?>
          </div>

          <h1 class="font-display text-4xl md:text-5xl font-black text-neutral-900 leading-[1.1] mb-4 tracking-tight">
            <?= $product->name ?>
          </h1>

          <div class="flex items-baseline gap-1">
            <span class="text-sm font-bold text-neutral-400 self-start mt-1">Rp</span>
            <span class="text-4xl lg:text-5xl font-display font-black text-primary-600 tracking-tighter">
              <?= number_format($product->price, 0, ',', '.') ?>
            </span>
          </div>
        </div>

        <div x-data="{ activeTab: 'desc' }" class="mb-8 flex-1">
          <div class="flex bg-neutral-100 p-1 rounded-xl mb-6 w-fit">
            <button @click="activeTab = 'desc'"
              :class="activeTab === 'desc' ? 'bg-white text-primary-700 shadow-sm' : 'text-neutral-500 hover:text-neutral-700'"
              class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all">
              Cerita Rasa
            </button>
            <button @click="activeTab = 'info'"
              :class="activeTab === 'info' ? 'bg-white text-primary-700 shadow-sm' : 'text-neutral-500 hover:text-neutral-700'"
              class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all">
              Info Porsi
            </button>
          </div>

          <div class="relative min-h-[120px]">
            <div x-show="activeTab === 'desc'" x-transition
              class="prose prose-sm prose-neutral max-w-none text-neutral-600 font-medium leading-relaxed">
              <?= nl2br($product->description) ?>
            </div>
            <div x-show="activeTab === 'info'" x-transition x-cloak class="space-y-3">
              <div class="flex justify-between p-3 bg-white border border-neutral-100 rounded-xl shadow-sm">
                <span class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Sisa Stok</span>
                <span class="text-sm font-black text-neutral-900"><?= $product->stock ?> Pcs</span>
              </div>
              <div class="flex justify-between p-3 bg-white border border-neutral-100 rounded-xl shadow-sm">
                <span class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Estimasi Berat</span>
                <span class="text-sm font-black text-neutral-900">200 Gram</span>
              </div>
              <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl flex gap-3 items-start">
                <i data-lucide="info" class="w-4 h-4 text-amber-500 mt-0.5 flex-shrink-0"></i>
                <p class="text-xs font-bold text-amber-800 leading-relaxed">Dikemas dengan pouch aluminium foil premium
                  untuk menjaga kerenyahan hingga 3 bulan.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="hidden lg:block">
          <?php if ($product->stock > 0): ?>
          <?= form_open('cart/add', ['id' => 'form-desktop-action', 'class' => 'space-y-4']); ?>
          <input type="hidden" name="id" value="<?= $product->id ?>">
          <input type="hidden" name="name" value="<?= $product->name ?>">
          <input type="hidden" name="price" value="<?= $product->price ?>">
          <input type="hidden" name="redirect_to" id="desktop_redirect_to" value="checkout">

          <div class="flex items-center gap-4">
            <div class="flex items-center border-2 border-neutral-200 rounded-2xl bg-white h-14 w-32 shadow-sm">
              <button type="button" onclick="changeQty(-1)"
                class="w-10 h-full flex items-center justify-center text-neutral-400 hover:text-primary-600 transition active:scale-90">
                <i data-lucide="minus" class="w-4 h-4 stroke-[3]"></i>
              </button>
              <input type="number" id="qty_desktop" name="qty" value="1" min="1" max="<?= $product->stock ?>"
                class="w-full text-center font-black text-lg bg-transparent border-none focus:ring-0 p-0 text-neutral-800 appearance-none">
              <button type="button" onclick="changeQty(1)"
                class="w-10 h-full flex items-center justify-center text-neutral-400 hover:text-primary-600 transition active:scale-90">
                <i data-lucide="plus" class="w-4 h-4 stroke-[3]"></i>
              </button>
            </div>

            <button type="button" id="btn-desktop-cart"
              class="h-14 w-14 flex items-center justify-center rounded-2xl border-2 border-neutral-200 text-neutral-500 hover:border-primary-500 hover:text-primary-600 hover:bg-primary-50 transition-all shadow-sm"
              title="Masuk Keranjang">
              <i data-lucide="shopping-basket" class="w-6 h-6"></i>
            </button>

            <button type="submit" onclick="document.getElementById('desktop_redirect_to').value = 'checkout';"
              class="flex-1 h-14 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-500 hover:to-primary-600 text-white font-black rounded-2xl shadow-xl shadow-primary-200 transition-all hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2 text-sm uppercase tracking-widest">
              Pesan Sekarang <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </button>
          </div>
          <?= form_close(); ?>
          <?php else: ?>
          <div
            class="w-full py-4 bg-neutral-100 text-neutral-400 font-black rounded-2xl border border-neutral-200 text-center uppercase tracking-widest cursor-not-allowed">
            Stok Sedang Kosong
          </div>
          <?php endif; ?>
        </div>

      </div>
    </div>

    <?php if (!empty($related_products)): ?>
    <section class="mt-20 lg:mt-32 pt-10 border-t border-dashed border-neutral-200">
      <div class="flex items-end justify-between mb-8">
        <div>
          <span class="text-primary-500 font-black uppercase tracking-widest text-[10px] mb-2 block">Jodohnya Ini</span>
          <h2 class="font-display text-2xl md:text-3xl font-black text-neutral-900">Lengkapi Camilanmu</h2>
        </div>
        <a href="<?= base_url('search') ?>"
          class="hidden sm:inline-flex items-center text-xs font-black uppercase tracking-widest text-neutral-400 hover:text-primary-600 transition">
          Lihat Semua <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
        </a>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
        <?php foreach($related_products as $rp): ?>
        <a href="<?= base_url('home/detail/' . $rp->slug) ?>"
          class="group bg-white p-3 rounded-[2rem] border border-neutral-100 shadow-card hover:border-primary-200 transition-all duration-300">
          <div class="aspect-square rounded-3xl overflow-hidden mb-3 bg-neutral-50 relative">
            <img src="<?= base_url('uploads/products/' . ($rp->main_image ?? 'default.jpg')) ?>"
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
              onerror="this.src='https://placehold.co/300x300/fff7ed/f97316?text=Yummy'">
          </div>
          <div class="px-1">
            <h3 class="font-bold text-sm text-neutral-900 line-clamp-1 group-hover:text-primary-600 transition-colors">
              <?= $rp->name ?></h3>
            <div class="flex justify-between items-center mt-1">
              <span class="text-xs font-black text-primary-600">Rp <?= number_format($rp->price, 0, ',', '.') ?></span>
              <div
                class="w-6 h-6 rounded-full bg-neutral-100 flex items-center justify-center text-neutral-400 group-hover:bg-primary-600 group-hover:text-white transition-all">
                <i data-lucide="plus" class="w-3 h-3 stroke-[3]"></i>
              </div>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

  </div>

  <div
    class="fixed bottom-0 left-0 right-0 z-50 lg:hidden px-4 pb-4 pt-2 bg-gradient-to-t from-white via-white/95 to-transparent">
    <div
      class="bg-neutral-900/95 backdrop-blur-xl rounded-[2rem] p-3 shadow-2xl border border-white/10 ring-1 ring-black/5">
      <?php if ($product->stock > 0): ?>
      <?= form_open('cart/add', ['id' => 'form-mobile-action', 'class' => 'flex items-center gap-3']); ?>
      <input type="hidden" name="id" value="<?= $product->id ?>">
      <input type="hidden" name="name" value="<?= $product->name ?>">
      <input type="hidden" name="price" value="<?= $product->price ?>">
      <input type="hidden" name="redirect_to" id="mobile_redirect_to" value="checkout">

      <div class="flex items-center bg-white/10 rounded-full px-1 border border-white/10 h-12">
        <button type="button" onclick="changeQty(-1)"
          class="w-10 h-full flex items-center justify-center text-neutral-400 hover:text-white active:scale-75 transition"><i
            data-lucide="minus" class="w-4 h-4 stroke-[3]"></i></button>
        <input type="number" id="qty_mobile" name="qty" value="1" min="1" max="<?= $product->stock ?>"
          class="w-8 text-center bg-transparent border-none focus:ring-0 text-white font-black text-lg p-0 appearance-none">
        <button type="button" onclick="changeQty(1)"
          class="w-10 h-full flex items-center justify-center text-neutral-400 hover:text-white active:scale-75 transition"><i
            data-lucide="plus" class="w-4 h-4 stroke-[3]"></i></button>
      </div>

      <button type="button" id="btn-mobile-cart"
        class="h-12 w-14 flex items-center justify-center bg-white/10 rounded-full text-white hover:bg-white/20 active:scale-95 transition border border-white/10">
        <i data-lucide="shopping-basket" class="w-6 h-6"></i>
      </button>

      <button type="submit" onclick="document.getElementById('mobile_redirect_to').value = 'checkout';"
        class="flex-1 h-12 bg-primary-600 text-white rounded-full font-black text-xs uppercase tracking-widest shadow-lg shadow-primary-900/30 active:scale-95 transition flex items-center justify-center gap-2">
        Pesan <i data-lucide="zap" class="w-4 h-4 fill-current"></i>
      </button>
      <?= form_close(); ?>
      <?php else: ?>
      <div class="w-full py-3 text-center text-neutral-500 font-black text-xs uppercase tracking-widest">
        Stok Habis
      </div>
      <?php endif; ?>
    </div>
  </div>

</main>

<script>
// 1. Sync Quantity Inputs (Desktop & Mobile)
function changeQty(delta) {
  const ids = ['qty_desktop', 'qty_mobile'];
  ids.forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      let val = parseInt(el.value) || 1;
      let max = parseInt(el.getAttribute('max'));
      let newVal = val + delta;
      if (newVal < 1) newVal = 1;
      if (newVal > max) newVal = max;
      el.value = newVal;
    }
  });
}

// 2. AJAX Add to Cart Logic
document.addEventListener('DOMContentLoaded', function() {
  if (typeof lucide !== 'undefined') lucide.createIcons();

  // Handle Desktop Cart Button
  const btnDesktop = document.getElementById('btn-desktop-cart');
  if (btnDesktop) {
    btnDesktop.addEventListener('click', function(e) {
      handleAjaxCart(e, 'form-desktop-action', btnDesktop, 'desktop_redirect_to');
    });
  }

  // Handle Mobile Cart Button
  const btnMobile = document.getElementById('btn-mobile-cart');
  if (btnMobile) {
    btnMobile.addEventListener('click', function(e) {
      handleAjaxCart(e, 'form-mobile-action', btnMobile, 'mobile_redirect_to');
    });
  }
});

function handleAjaxCart(e, formId, btnElement, redirectInputId) {
  e.preventDefault();
  const form = document.getElementById(formId);
  const redirectInput = document.getElementById(redirectInputId);

  // Set redirect to 'cart' (stay on page / ajax mode) instead of checkout
  redirectInput.value = 'cart';

  const originalContent = btnElement.innerHTML;
  btnElement.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin"></i>';
  btnElement.disabled = true;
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
        showToast(data.message, 'success');
        // Update badges (if any exist in navbar)
        document.querySelectorAll('.cart-count-badge').forEach(b => b.innerText = data.total_items);
      } else {
        showToast('Gagal masuk keranjang', 'error');
      }
    })
    .catch(() => showToast('Koneksi bermasalah', 'error'))
    .finally(() => {
      setTimeout(() => {
        btnElement.disabled = false;
        btnElement.innerHTML = originalContent;
        lucide.createIcons();
      }, 500);
    });
}

// 3. Custom Toast Notification
function showToast(message, type) {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  const bgClass = type === 'success' ? 'bg-neutral-900' : 'bg-red-600';
  const icon = type === 'success' ? 'check-circle' : 'alert-circle';

  toast.className =
    `pointer-events-auto flex items-center gap-3 px-5 py-3 rounded-xl ${bgClass} text-white shadow-2xl transition-all duration-500 translate-y-[-20px] opacity-0 font-bold text-xs uppercase tracking-wide border border-white/10`;
  toast.innerHTML = `<i data-lucide="${icon}" class="w-4 h-4"></i><span>${message}</span>`;

  container.appendChild(toast);
  lucide.createIcons();

  requestAnimationFrame(() => toast.classList.remove('translate-y-[-20px]', 'opacity-0'));
  setTimeout(() => {
    toast.classList.add('translate-y-[-20px]', 'opacity-0');
    setTimeout(() => toast.remove(), 500);
  }, 2500);
}
</script>