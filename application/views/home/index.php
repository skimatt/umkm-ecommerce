<head>
  <style>
  /* Sembunyikan Scrollbar Horizontal untuk Kategori */
  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }

  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

  /* Texture halus untuk kesan kertas kraft/organik produk UMKM */
  .bg-texture {
    background-color: #fffbf7;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
  }

  /* Animasi melayang halus untuk image hero */
  @keyframes floating {

    0%,
    100% {
      transform: translateY(0) rotate(3deg);
    }

    50% {
      transform: translateY(-15px) rotate(5deg);
    }
  }

  .animate-float {
    animation: floating 5s ease-in-out infinite;
  }
  </style>
</head>

<main class="flex-grow font-sans text-neutral-800 bg-texture">

  <div id="toast-container" class="fixed bottom-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

  <section class="relative pt-10 pb-16 lg:pt-24 lg:pb-32 overflow-hidden">
    <div
      class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-primary-400/10 rounded-full blur-[120px] -z-10 mix-blend-multiply pointer-events-none">
    </div>
    <div
      class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[500px] h-[500px] bg-spicy-500/10 rounded-full blur-[120px] -z-10 mix-blend-multiply pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

        <div class="order-2 lg:order-1 text-center lg:text-left relative z-10">
          <div
            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary-100 border border-primary-200 text-primary-700 text-[11px] font-bold tracking-[0.2em] uppercase mb-6 shadow-sm">
            <i data-lucide="award" class="w-3.5 h-3.5"></i>
            Kualitas Premium UMKM
          </div>

          <h1
            class="font-display font-extrabold text-4xl sm:text-6xl lg:text-7xl text-neutral-900 leading-[1.1] mb-6 tracking-tight">
            <span class="block"><?= $settings->hero_heading_1 ?? 'Renyahnya' ?></span>
            <span
              class="block text-transparent bg-clip-text bg-gradient-to-r from-primary-600 via-primary-500 to-spicy-500 italic transform -rotate-1 inline-block pb-2">
              <?= $settings->hero_heading_2 ?? 'Bikin Nagih!' ?>
            </span>
          </h1>

          <p class="mt-2 text-lg text-neutral-600 max-w-lg mx-auto lg:mx-0 leading-relaxed font-medium">
            <?= $settings->tagline ?? 'Dibuat dari singkong pilihan dengan bumbu rahasia yang meresap sempurna. Jaminan kriuk di setiap gigitan!' ?>
          </p>

          <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start items-center">
            <a href="#katalog"
              class="w-full sm:w-auto group relative inline-flex items-center justify-center px-10 py-4 text-base font-bold rounded-full text-white bg-primary-600 hover:bg-primary-700 transition-all duration-300 shadow-xl shadow-primary-200 hover:-translate-y-1 overflow-hidden">
              <span class="relative z-10 flex items-center">
                <i data-lucide="shopping-cart" class="w-5 h-5 mr-2"></i> Pesan Sekarang
              </span>
              <div
                class="absolute inset-0 bg-gradient-to-r from-primary-400 to-primary-600 opacity-0 group-hover:opacity-100 transition-opacity">
              </div>
            </a>

            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings->contact_phone ?? ''); ?>" target="_blank"
              class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-4 text-base font-bold rounded-full text-neutral-700 bg-white border-2 border-neutral-200 hover:border-primary-400 hover:text-primary-600 transition-all duration-300">
              <i data-lucide="phone-call" class="w-5 h-5 mr-2"></i> WhatsApp
            </a>
          </div>
        </div>

        <div class="order-1 lg:order-2 relative flex justify-center lg:justify-end">
          <div class="relative w-full max-w-lg aspect-square flex items-center justify-center">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"
              class="absolute inset-0 w-full h-full text-primary-100/60 transform scale-150 -z-10 animate-pulse">
              <path fill="currentColor"
                d="M38.1,-63.4C49.7,-57.4,59.6,-47.1,67.1,-35.1C74.6,-23.1,79.7,-9.4,78.3,4.1C76.9,17.5,69,30.8,59,41.9C49,53,36.9,62,23.3,67.7C9.7,73.4,-5.4,75.9,-20.3,73.2C-35.1,70.5,-49.6,62.7,-60,51.1C-70.4,39.5,-76.6,24.1,-78.3,8.4C-80,-7.3,-77.2,-23.3,-69.1,-36.8C-61,-50.3,-47.6,-61.3,-34.1,-66.2C-20.6,-71.1,-10.3,-69.9,1.9,-73.2C14.1,-76.5,26.5,-69.4,38.1,-63.4Z"
                transform="translate(100 100)" />
            </svg>

            <div
              class="relative w-[85%] h-[85%] rounded-[3rem] overflow-hidden shadow-2xl shadow-primary-900/20 border-8 border-white animate-float">
              <img src="<?= base_url('uploads/banners/' . ($settings->hero_image ?? 'default_hero.jpg')) ?>"
                onerror="this.src='https://images.unsplash.com/photo-1621447509323-5705b2df6f9b?q=80&w=1000&auto=format&fit=crop'"
                class="w-full h-full object-cover transition-transform duration-700 hover:scale-110" />
            </div>

            <div
              class="absolute -bottom-2 -left-2 bg-white p-4 pr-7 rounded-2xl shadow-2xl border border-primary-50 flex items-center gap-4 animate-bounce hover:pause">
              <div class="bg-primary-500 p-3 rounded-xl text-white shadow-lg shadow-primary-200">
                <i data-lucide="flame" class="w-6 h-6 fill-current"></i>
              </div>
              <div>
                <p class="font-display font-black text-neutral-900 text-sm leading-none">Best Flavor</p>
                <p class="text-[10px] text-primary-600 font-bold uppercase tracking-widest mt-1">Extra Spicy</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section
    class="sticky top-[85px] z-40 bg-white/80 backdrop-blur-xl border-b border-neutral-100 py-4 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1">
        <a href="<?= base_url('search') ?>"
          class="flex-shrink-0 px-6 py-2.5 rounded-full bg-neutral-900 text-white text-xs font-bold shadow-lg hover:bg-primary-600 transition-all flex items-center gap-2">
          <i data-lucide="layers" class="w-4 h-4"></i> Semua Varian
        </a>

        <?php foreach($categories as $cat): ?>
        <a href="<?= base_url('search?cat=' . $cat->slug) ?>"
          class="group flex-shrink-0 px-6 py-2.5 rounded-full bg-white border border-neutral-200 text-neutral-600 text-xs font-bold hover:border-primary-500 hover:text-primary-600 hover:bg-primary-50 transition-all whitespace-nowrap">
          <?= $cat->name ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="katalog" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="flex flex-col items-center text-center mb-16">
        <div class="w-16 h-1.5 bg-primary-500 rounded-full mb-6"></div>
        <h2 class="font-display text-3xl md:text-5xl font-black text-neutral-900 mb-4 tracking-tight">Koleksi Rasa
          Terlaris</h2>
        <p class="text-neutral-500 font-medium">Pilih level pedasmu dan rasakan kerenyahan singkong asli pilihan.</p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5 md:gap-8">
        <?php 
          $count = 0; 
          foreach($products as $p): 
            if($count >= 10) break; 
        ?>
        <div
          class="group flex flex-col h-full bg-white rounded-3xl p-3 shadow-card border border-transparent hover:border-primary-200 transition-all duration-500 relative">

          <div class="relative mb-4 overflow-hidden rounded-2xl bg-neutral-100 aspect-[4/5]">
            <a href="<?= base_url('home/detail/' . $p->slug) ?>" class="block w-full h-full">
              <img src="<?= base_url('uploads/products/' . ($p->main_image ?? 'default.jpg')) ?>"
                onerror="this.src='https://placehold.co/400x500/fff7ed/f97316?text=Crunchy'" alt="<?= $p->name ?>"
                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

              <div class="absolute top-3 left-3 flex flex-col gap-2">
                <span
                  class="px-3 py-1 bg-white/90 backdrop-blur-sm text-primary-700 text-[9px] font-black uppercase tracking-wider rounded-lg shadow-sm border border-primary-100">
                  Favorit
                </span>
              </div>

              <?php if($p->stock <= 0): ?>
              <div class="absolute inset-0 bg-neutral-900/70 backdrop-blur-[2px] flex items-center justify-center z-10">
                <span
                  class="text-white text-[11px] font-black bg-spicy-600 px-4 py-1.5 rounded-full uppercase tracking-widest border border-white/30 transform -rotate-6">
                  Sold Out
                </span>
              </div>
              <?php endif; ?>
            </a>
          </div>

          <div class="flex flex-col flex-grow px-2 pb-2">
            <a href="<?= base_url('home/detail/' . $p->slug) ?>" class="block mb-2">
              <h3
                class="font-display text-sm md:text-base font-bold text-neutral-900 group-hover:text-primary-600 transition-colors line-clamp-2 min-h-[3rem]">
                <?= $p->name ?>
              </h3>
            </a>

            <div class="mt-auto pt-4 flex items-center justify-between border-t border-neutral-50">
              <div class="flex flex-col">
                <span class="text-[14px] font-black text-primary-600">
                  Rp <?= number_format($p->price, 0, ',', '.') ?>
                </span>
              </div>

              <?php if($p->stock > 0): ?>
              <?= form_open('cart/add', ['class' => 'form-add-to-cart']); ?>
              <input type="hidden" name="id" value="<?= $p->id ?>">
              <input type="hidden" name="name" value="<?= $p->name ?>">
              <input type="hidden" name="price" value="<?= $p->price ?>">
              <input type="hidden" name="qty" value="1">
              <button type="submit"
                class="btn-cart-action w-10 h-10 rounded-2xl bg-primary-600 text-white flex items-center justify-center hover:bg-neutral-900 hover:scale-110 active:scale-95 transition-all duration-300 shadow-lg shadow-primary-100">
                <i data-lucide="plus" class="w-5 h-5"></i>
              </button>
              <?= form_close(); ?>
              <?php else: ?>
              <button disabled
                class="w-10 h-10 rounded-2xl bg-neutral-100 text-neutral-300 flex items-center justify-center cursor-not-allowed">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
              </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php $count++; endforeach; ?>
      </div>

      <div class="mt-16 text-center">
        <a href="<?= base_url('search') ?>"
          class="group inline-flex items-center justify-center px-10 py-4 rounded-full border-2 border-neutral-200 text-neutral-700 font-bold hover:border-primary-500 hover:text-primary-600 hover:bg-white transition-all duration-300 bg-white hover:shadow-2xl">
          Lihat Semua Produk <i data-lucide="arrow-right"
            class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform"></i>
        </a>
      </div>
    </div>
  </section>

  <section id="about" class="py-24 bg-neutral-100/50 border-y border-neutral-200/50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 sm:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

        <div class="relative order-2 md:order-1 flex justify-center">
          <div class="relative w-full max-w-md">
            <div
              class="absolute inset-0 bg-primary-500 rounded-[3rem] rotate-6 scale-95 opacity-20 group-hover:rotate-0 transition-transform">
            </div>
            <div class="relative rounded-[3rem] overflow-hidden shadow-2xl border-8 border-white group">
              <img src="<?= base_url('uploads/about/' . ($settings->about_image ?? 'default_about.jpg')) ?>"
                onerror="this.src='https://images.unsplash.com/photo-1599599810694-b5b37304c041?q=80&w=1000&auto=format&fit=crop'"
                alt="Proses Produksi"
                class="w-full aspect-[4/5] object-cover group-hover:scale-105 transition-transform duration-1000">
            </div>
          </div>
        </div>

        <div class="order-1 md:order-2">
          <div
            class="inline-flex items-center gap-2 text-primary-600 font-black tracking-widest text-xs uppercase mb-4">
            <span class="w-8 h-[2px] bg-primary-500"></span>
            Cerita Kami
          </div>
          <h2 class="font-display text-4xl lg:text-5xl font-black text-neutral-900 mb-8 leading-tight tracking-tight">
            <?= $settings->about_title ?? 'Singkong Lokal, Rasa Internasional.' ?>
          </h2>
          <div class="text-neutral-600 space-y-5 text-lg leading-relaxed font-medium italic opacity-90">
            <?php 
              $paragraphs = explode("\n", $settings->about_content ?? '');
              foreach($paragraphs as $p): if(trim($p) != ''): ?>
            <p>"<?= trim($p) ?>"</p>
            <?php endif; endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">

        <div
          class="group p-10 rounded-[2.5rem] bg-neutral-50 border border-neutral-100 hover:bg-white hover:shadow-2xl hover:border-primary-100 transition-all duration-500 text-center">
          <div
            class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center text-primary-600 mb-6 mx-auto group-hover:scale-110 group-hover:rotate-3 transition-transform">
            <i data-lucide="leaf" class="w-8 h-8"></i>
          </div>
          <h3 class="font-display font-black text-xl text-neutral-900 mb-3">100% Organik</h3>
          <p class="text-neutral-500 text-sm leading-relaxed">Singkong pilihan langsung dari petani lokal diolah tanpa
            pengawet tambahan.</p>
        </div>

        <div
          class="group p-10 rounded-[2.5rem] bg-neutral-50 border border-neutral-100 hover:bg-white hover:shadow-2xl hover:border-primary-100 transition-all duration-500 text-center">
          <div
            class="w-16 h-16 bg-spicy-100 rounded-2xl flex items-center justify-center text-spicy-600 mb-6 mx-auto group-hover:scale-110 group-hover:rotate-3 transition-transform">
            <i data-lucide="zap" class="w-8 h-8 fill-current"></i>
          </div>
          <h3 class="font-display font-black text-xl text-neutral-900 mb-3">Renyah Maksimal</h3>
          <p class="text-neutral-500 text-sm leading-relaxed">Teknik pemotongan tipis dan suhu goreng yang pas untuk
            hasil super renyah.</p>
        </div>

        <div
          class="group p-10 rounded-[2.5rem] bg-neutral-50 border border-neutral-100 hover:bg-white hover:shadow-2xl hover:border-primary-100 transition-all duration-500 text-center">
          <div
            class="w-16 h-16 bg-leaf-100 rounded-2xl flex items-center justify-center text-leaf-500 mb-6 mx-auto group-hover:scale-110 group-hover:rotate-3 transition-transform">
            <i data-lucide="truck" class="w-8 h-8"></i>
          </div>
          <h3 class="font-display font-black text-xl text-neutral-900 mb-3">Pengiriman Aman</h3>
          <p class="text-neutral-500 text-sm leading-relaxed">Kemasan premium dengan bubble wrap tebal agar keripik
            sampai tidak hancur.</p>
        </div>

      </div>
    </div>
  </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  // AJAX Cart & Toast Logic (Tetap Menjaga Logika Asli)
  const forms = document.querySelectorAll('.form-add-to-cart');
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = form.querySelector('.btn-cart-action');
      const originalContent = btn.innerHTML;

      btn.style.pointerEvents = 'none';
      btn.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin"></i>';
      lucide.createIcons();

      const formData = new FormData(form);
      fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.status) {
            showToast(data.message, 'success');
            document.querySelectorAll('.cart-count-badge').forEach(b => b.innerText = data.total_items);
          } else {
            showToast('Gagal menambahkan produk.', 'error');
          }
        })
        .catch(() => showToast('Terjadi kesalahan koneksi.', 'error'))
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

function showToast(message, type = 'success') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  const bgColor = type === 'success' ? 'bg-neutral-900' : 'bg-spicy-600';
  const iconName = type === 'success' ? 'check-circle' : 'x-circle';

  toast.className =
    `pointer-events-auto flex items-center gap-3 px-6 py-4 rounded-2xl ${bgColor} text-white shadow-2xl transform transition-all duration-500 translate-y-10 opacity-0 font-bold text-sm border border-white/10`;
  toast.innerHTML = `<i data-lucide="${iconName}" class="w-5 h-5"></i><span>${message}</span>`;

  container.appendChild(toast);
  lucide.createIcons();
  requestAnimationFrame(() => toast.classList.remove('translate-y-10', 'opacity-0'));
  setTimeout(() => {
    toast.classList.add('translate-y-10', 'opacity-0');
    setTimeout(() => toast.remove(), 500);
  }, 3000);
}
</script>