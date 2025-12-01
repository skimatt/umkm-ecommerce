<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[70vh]">

    <!-- BREADCRUMB -->
    <nav class="flex mb-8 text-sm font-medium text-slate-500" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-2">
        <li>
          <a href="<?= base_url() ?>" class="hover:text-indigo-600 transition-colors">Beranda</a>
        </li>
        <li><i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i></li>
        <li>
          <a href="<?= base_url('search?cat=' . ($product->category_slug ?? '')) ?>"
            class="hover:text-indigo-600 transition-colors">
            <?= $product->category_name ?? 'Katalog' ?>
          </a>
        </li>
        <li><i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i></li>
        <li class="text-slate-900 truncate max-w-[200px] sm:max-w-md" aria-current="page">
          <?= $product->name ?>
        </li>
      </ol>
    </nav>

    <!-- MAIN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">

      <!-- KOLOM KIRI: GAMBAR (Sticky) -->
      <div class="lg:sticky lg:top-24 h-fit space-y-6"
        x-data="{ activeImage: '<?= base_url('uploads/products/' . ($product->main_image ?? 'default.jpg')) ?>' }">

        <!-- Main Image Frame (FIXED SQUARE ASPECT RATIO) -->
        <!-- 'aspect-square' memaksa kotak. 'relative' & 'absolute' memaksa gambar ikut frame, bukan sebaliknya. -->
        <div
          class="aspect-square w-full bg-white rounded-3xl overflow-hidden shadow-lg border border-slate-100 relative group">
          <img :src="activeImage" onerror="this.src='https://placehold.co/800x800/f1f5f9/94a3b8?text=No+Image'"
            alt="<?= $product->name ?>"
            class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">

          <!-- Zoom Icon Hint -->
          <div
            class="absolute bottom-4 right-4 bg-white/80 backdrop-blur-sm p-2 rounded-full text-slate-600 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
            <i data-lucide="zoom-in" class="w-5 h-5"></i>
          </div>

          <?php if($product->stock < 1): ?>
          <div class="absolute inset-0 bg-white/60 backdrop-blur-[2px] flex items-center justify-center z-20">
            <span
              class="bg-slate-900 text-white px-4 py-2 text-sm font-bold rounded-full uppercase tracking-wider shadow-xl">Stok
              Habis</span>
          </div>
          <?php endif; ?>
        </div>

        <!-- Thumbnails Gallery -->
        <?php if (!empty($product->gallery)): ?>
        <div class="flex gap-4 overflow-x-auto pb-2 custom-scrollbar snap-x">
          <!-- Main Image Thumb -->
          <button
            @click="activeImage = '<?= base_url('uploads/products/' . ($product->main_image ?? 'default.jpg')) ?>'"
            class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 transition-all snap-start relative"
            :class="activeImage === '<?= base_url('uploads/products/' . ($product->main_image ?? 'default.jpg')) ?>' ? 'border-indigo-600 ring-2 ring-indigo-100' : 'border-transparent hover:border-indigo-300'">
            <img src="<?= base_url('uploads/products/' . ($product->main_image ?? 'default.jpg')) ?>"
              class="absolute inset-0 w-full h-full object-cover">
          </button>

          <!-- Gallery Loop -->
          <?php foreach($product->gallery as $img): ?>
          <button @click="activeImage = '<?= base_url('uploads/products/' . $img->filename) ?>'"
            class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 transition-all snap-start relative"
            :class="activeImage === '<?= base_url('uploads/products/' . $img->filename) ?>' ? 'border-indigo-600 ring-2 ring-indigo-100' : 'border-transparent hover:border-indigo-300'">
            <img src="<?= base_url('uploads/products/' . $img->filename) ?>"
              class="absolute inset-0 w-full h-full object-cover">
          </button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Meta Info Kecil -->
        <div class="flex items-center justify-between text-xs text-slate-400 px-2">
          <span class="flex items-center gap-1">
            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-500"></i> Garansi Original
          </span>
          <span class="flex items-center gap-1">
            <i data-lucide="truck" class="w-4 h-4 text-indigo-500"></i> Pengiriman Cepat
          </span>
        </div>
      </div>

      <!-- KOLOM KANAN: DETAIL & AKSI -->
      <div class="flex flex-col h-full">

        <!-- Kategori & Judul -->
        <div class="mb-6 border-b border-slate-200 pb-6">
          <div class="flex items-center gap-2 mb-3">
            <span
              class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold uppercase tracking-wide border border-indigo-100">
              <?= $product->category_name ?? 'Umum' ?>
            </span>
            <?php if($product->stock > 0): ?>
            <span
              class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wide border border-emerald-100 flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Tersedia
            </span>
            <?php endif; ?>
          </div>

          <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight mb-4">
            <?= $product->name ?>
          </h1>

          <div class="flex items-baseline gap-2">
            <span class="text-4xl font-extrabold text-indigo-600 tracking-tight">
              Rp <?= number_format($product->price, 0, ',', '.') ?>
            </span>
          </div>
        </div>

        <!-- Tabs: Deskripsi & Info -->
        <div x-data="{ tab: 'desc' }" class="flex-grow">
          <div class="flex space-x-8 border-b border-slate-200 mb-6">
            <button @click="tab = 'desc'"
              :class="tab === 'desc' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700'"
              class="pb-3 border-b-2 text-sm font-bold transition-colors">
              Deskripsi Produk
            </button>
            <button @click="tab = 'info'"
              :class="tab === 'info' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700'"
              class="pb-3 border-b-2 text-sm font-bold transition-colors">
              Informasi Stok
            </button>
          </div>

          <!-- Tab Content -->
          <div class="min-h-[150px]">
            <div x-show="tab === 'desc'" x-transition.opacity>
              <div class="prose prose-slate prose-sm max-w-none text-slate-600 leading-relaxed">
                <?= nl2br($product->description) ?>
              </div>
            </div>
            <div x-show="tab === 'info'" x-cloak x-transition.opacity>
              <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-3">
                <div class="flex justify-between items-center">
                  <span class="text-sm font-medium text-slate-500">Sisa Stok</span>
                  <span class="text-sm font-bold text-slate-900"><?= $product->stock ?> Unit</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm font-medium text-slate-500">Terakhir Update</span>
                  <span
                    class="text-sm font-bold text-slate-900"><?= date('d M Y', strtotime($product->updated_at)) ?></span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm font-medium text-slate-500">Berat (Est.)</span>
                  <span class="text-sm font-bold text-slate-900">1.000 gram</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- FORM PEMBELIAN (Sticky di Mobile) -->
        <div class="mt-10 pt-6 border-t border-slate-200">
          <?php if ($product->stock > 0): ?>

          <?= form_open('cart/add', ['id' => 'cart-form']); ?>
          <input type="hidden" name="id" value="<?= $product->id ?>">
          <input type="hidden" name="name" value="<?= $product->name ?>">
          <input type="hidden" name="price" value="<?= $product->price ?>">
          <input type="hidden" name="redirect_to" id="redirect_to" value="cart">

          <div class="flex flex-col sm:flex-row gap-4 sm:items-end">

            <!-- Qty Selector -->
            <div class="w-full sm:w-auto">
              <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jumlah</label>
              <div class="flex items-center border border-slate-300 rounded-xl h-12 w-full sm:w-36 bg-white">
                <button type="button" onclick="updateQty(-1)"
                  class="w-12 h-full flex items-center justify-center text-slate-500 hover:bg-slate-50 rounded-l-xl transition">
                  <i data-lucide="minus" class="w-4 h-4"></i>
                </button>
                <input type="number" id="qty_input" name="qty" value="1" min="1" max="<?= $product->stock ?>"
                  class="flex-1 h-full text-center border-none focus:ring-0 text-slate-900 font-bold p-0 bg-transparent appearance-none"
                  readonly>
                <button type="button" onclick="updateQty(1)"
                  class="w-12 h-full flex items-center justify-center text-slate-500 hover:bg-slate-50 rounded-r-xl transition">
                  <i data-lucide="plus" class="w-4 h-4"></i>
                </button>
              </div>
            </div>

            <!-- Action Buttons with Animation -->
            <div class="flex-1 grid grid-cols-2 gap-3">
              <!-- Tombol Keranjang -->
              <button type="submit" onclick="handleAction(this, 'cart')"
                class="flex items-center justify-center gap-2 h-12 px-6 rounded-xl border-2 border-indigo-600 text-indigo-600 font-bold hover:bg-indigo-50 transition-colors group">
                <i data-lucide="shopping-cart" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                <span class="hidden sm:inline">Keranjang</span>
                <span class="sm:hidden">+Keranjang</span>
              </button>

              <!-- Tombol Beli -->
              <button type="submit" onclick="handleAction(this, 'checkout')"
                class="flex items-center justify-center gap-2 h-12 px-6 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5 transition-all">
                <i data-lucide="zap" class="w-5 h-5"></i>
                Beli Langsung
              </button>
            </div>
          </div>
          <?= form_close(); ?>

          <?php else: ?>
          <!-- Out of Stock State -->
          <button disabled
            class="w-full py-4 bg-slate-100 text-slate-400 font-bold rounded-xl border border-slate-200 cursor-not-allowed flex items-center justify-center gap-2">
            <i data-lucide="slash" class="w-5 h-5"></i>
            Stok Habis - Tidak dapat dipesan
          </button>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
// Init Lucide Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}

// Logic Qty
function updateQty(change) {
  const input = document.getElementById('qty_input');
  const max = parseInt(input.max);
  let val = parseInt(input.value);

  val += change;

  if (val < 1) val = 1;
  if (val > max) val = max;

  input.value = val;
}

// ANIMASI TOMBOL KERANJANG & BELI
function handleAction(btn, destination) {
  // Set destinasi redirect di hidden input
  document.getElementById('redirect_to').value = destination;

  // Efek Visual pada Tombol
  btn.style.pointerEvents = 'none'; // Cegah klik ganda
  btn.style.opacity = '0.8';

  // Simpan konten asli
  const originalContent = btn.innerHTML;

  // Ubah jadi spinner loading
  btn.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin"></i> Memproses...';

  // Re-init icon loader
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  // Form akan submit otomatis karena type="submit"
}
</script>