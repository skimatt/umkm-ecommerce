<!-- PAGE HEADER -->
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Produk</h1>
    <p class="text-sm text-slate-500 mt-1">
      Mengubah data untuk <span class="font-bold text-indigo-600"><?= $product->name ?></span>
    </p>
  </div>

  <a href="<?= base_url('products') ?>"
    class="group inline-flex items-center text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
    <div
      class="mr-2 p-1.5 rounded-lg bg-white border border-slate-200 shadow-sm group-hover:border-indigo-200 group-hover:bg-indigo-50 transition-all">
      <i data-lucide="arrow-left" class="w-4 h-4"></i>
    </div>
    Kembali ke Daftar
  </a>
</div>

<!-- FLASH MESSAGE -->
<?php if ($this->session->flashdata('message')): ?>
<div class="mb-6">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm flex items-start shadow-sm">
  <i data-lucide="alert-circle" class="w-5 h-5 mr-2.5 flex-shrink-0 mt-0.5"></i>
  <div><?= $error ?></div>
</div>
<?php endif; ?>

<!-- FORM CARD -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <?= form_open_multipart('products/edit/' . $product->id); ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-0 lg:divide-x divide-slate-100">

    <!-- KOLOM KIRI: DETAIL PRODUK (Lebih Lebar) -->
    <div class="lg:col-span-2 p-6 md:p-8 space-y-6">
      <div class="flex items-center gap-2 text-slate-800 font-bold border-b border-slate-100 pb-4 mb-6">
        <i data-lucide="file-pen-line" class="w-5 h-5 text-indigo-500"></i>
        Informasi Dasar
      </div>

      <!-- Nama Produk -->
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2" for="name">
          Nama Produk <span class="text-red-500">*</span>
        </label>
        <input type="text" id="name" name="name" value="<?= set_value('name', $product->name) ?>" required
          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none font-medium text-slate-800 placeholder-slate-400">
        <?= form_error('name', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
      </div>

      <!-- Grid Harga & Stok -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Harga -->
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2" for="price">
            Harga (Rp) <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <span class="text-slate-400 font-bold text-sm">Rp</span>
            </div>
            <input type="number" id="price" name="price" value="<?= set_value('price', $product->price) ?>" required
              class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none font-mono font-medium text-slate-800">
          </div>
          <?= form_error('price', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
        </div>

        <!-- Stok -->
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2" for="stock">
            Stok Tersedia <span class="text-red-500">*</span>
          </label>
          <input type="number" id="stock" name="stock" value="<?= set_value('stock', $product->stock) ?>" required
            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none font-medium text-slate-800">
          <?= form_error('stock', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
        </div>
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2" for="description">
          Deskripsi Produk
        </label>
        <textarea id="description" name="description" rows="8"
          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-600 leading-relaxed placeholder-slate-400"><?= set_value('description', $product->description) ?></textarea>
      </div>
    </div>

    <!-- KOLOM KANAN: SIDEBAR (Kategori & Gambar) -->
    <div class="bg-slate-50/50 p-6 md:p-8 space-y-8">

      <!-- 1. Kategori -->
      <div>
        <div class="flex items-center gap-2 text-slate-800 font-bold border-b border-slate-200 pb-3 mb-4">
          <i data-lucide="tag" class="w-4 h-4 text-indigo-500"></i>
          Kategori
        </div>
        <div class="relative">
          <select id="category_id" name="category_id" required
            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none appearance-none text-slate-700 font-medium cursor-pointer">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat->id ?>"
              <?= set_select('category_id', $cat->id, $product->category_id == $cat->id) ?>>
              <?= $cat->name ?>
            </option>
            <?php endforeach; ?>
          </select>
          <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
            <i data-lucide="chevron-down" class="w-4 h-4"></i>
          </div>
        </div>
        <?= form_error('category_id', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
      </div>

      <!-- 2. Galeri Gambar (Existing) -->
      <div>
        <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
          <div class="flex items-center gap-2 text-slate-800 font-bold">
            <i data-lucide="image" class="w-4 h-4 text-indigo-500"></i>
            Galeri Saat Ini
          </div>
          <span
            class="text-xs font-semibold bg-slate-200 text-slate-600 px-2 py-0.5 rounded-md"><?= count($galleries) ?></span>
        </div>

        <?php if (empty($galleries)): ?>
        <div class="p-6 bg-white border border-dashed border-slate-300 rounded-xl text-center text-slate-400 text-sm">
          <i data-lucide="image-off" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
          Belum ada gambar.
        </div>
        <?php else: ?>
        <div class="grid grid-cols-3 gap-3">
          <?php foreach($galleries as $g): ?>
          <div
            class="group relative aspect-square bg-white rounded-lg overflow-hidden border-2 transition-all duration-200 <?= $g->is_main ? 'border-indigo-500 ring-2 ring-indigo-100' : 'border-slate-200 hover:border-indigo-300' ?>">

            <img src="<?= base_url('uploads/products/' . $g->filename) ?>"
              onerror="this.src='https://placehold.co/100x100?text=IMG'" class="w-full h-full object-cover">

            <!-- Badge Utama -->
            <?php if ($g->is_main): ?>
            <div
              class="absolute top-1 left-1 bg-indigo-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow-sm uppercase tracking-wide">
              Utama
            </div>
            <?php endif; ?>

            <!-- Overlay Actions -->
            <div
              class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2">
              <?php if (!$g->is_main): ?>
              <a href="<?= base_url('products/set_main_image/' . $g->id) ?>"
                class="p-1.5 bg-white text-indigo-600 rounded-full hover:bg-indigo-50 transition shadow-sm"
                title="Jadikan Utama">
                <i data-lucide="star" class="w-4 h-4"></i>
              </a>
              <?php endif; ?>
              <a href="<?= base_url('products/delete_image/' . $g->id) ?>"
                class="p-1.5 bg-white text-red-500 rounded-full hover:bg-red-50 transition shadow-sm"
                title="Hapus Gambar" onclick="return confirm('Yakin hapus gambar ini?')">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- 3. Upload Gambar Baru (Drag & Drop) -->
      <div>
        <div class="flex items-center gap-2 text-slate-800 font-bold border-b border-slate-200 pb-3 mb-4">
          <i data-lucide="upload-cloud" class="w-4 h-4 text-indigo-500"></i>
          Tambah Gambar
        </div>

        <div
          class="relative w-full aspect-video rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:bg-indigo-50/50 hover:border-indigo-300 transition-all flex flex-col items-center justify-center text-center p-4 group">
          <div
            class="p-3 bg-indigo-50 text-indigo-500 rounded-full mb-3 group-hover:scale-110 transition-transform duration-300">
            <i data-lucide="images" class="w-6 h-6"></i>
          </div>
          <p class="text-sm font-bold text-indigo-900">
            Klik atau Drop file
          </p>
          <p class="text-xs text-slate-500 mt-1">
            Bisa pilih banyak gambar (JPG, PNG)
          </p>

          <!-- Input Multiple -->
          <input type="file" id="images" name="images[]" accept="image/*" multiple
            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
        </div>
      </div>

    </div>
  </div>

  <!-- ACTION FOOTER -->
  <div
    class="px-6 py-5 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-4">
    <a href="<?= base_url('products') ?>"
      class="text-sm font-medium text-slate-500 hover:text-slate-800 transition text-center sm:text-left">
      Batalkan
    </a>
    <button type="submit"
      class="inline-flex items-center justify-center px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
      <i data-lucide="save" class="w-5 h-5 mr-2"></i>
      Simpan Perubahan
    </button>
  </div>

  <?= form_close(); ?>
</div>

<!-- Init Icons -->
<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>