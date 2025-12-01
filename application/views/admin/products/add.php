<!-- PAGE HEADER -->
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Tambah Produk Baru</h1>
    <p class="text-sm text-slate-500 mt-1">Lengkapi formulir di bawah untuk menambahkan item ke katalog.</p>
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

<!-- ERROR & FLASH MESSAGES -->
<?php if (isset($error)): ?>
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm flex items-start shadow-sm">
  <i data-lucide="alert-circle" class="w-5 h-5 mr-2.5 flex-shrink-0 mt-0.5"></i>
  <div><?= $error ?></div>
</div>
<?php endif; ?>
<?= $this->session->flashdata('message'); ?>

<!-- FORM CARD -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <?= form_open_multipart('products/add'); ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-0 lg:divide-x divide-slate-100">

    <!-- KOLOM KIRI: Informasi Utama (Lebih Lebar) -->
    <div class="lg:col-span-2 p-6 md:p-8 space-y-6">
      <div class="flex items-center gap-2 text-slate-800 font-bold border-b border-slate-100 pb-4 mb-6">
        <i data-lucide="package-plus" class="w-5 h-5 text-indigo-500"></i>
        Detail Informasi
      </div>

      <!-- Nama Produk -->
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2" for="name">
          Nama Produk <span class="text-red-500">*</span>
        </label>
        <input type="text" id="name" name="name" value="<?= set_value('name') ?>" required
          placeholder="Contoh: Sepatu Lari Carbon X"
          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none font-medium text-slate-800 placeholder-slate-400">
        <?= form_error('name', '<p class="mt-1 text-xs text-red-500 flex items-center"><i data-lucide="x-circle" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
      </div>

      <!-- Grid Harga & Stok -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Harga -->
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2" for="price">
            Harga Satuan <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <span class="text-slate-400 font-bold text-sm">Rp</span>
            </div>
            <input type="number" id="price" name="price" value="<?= set_value('price') ?>" required placeholder="0"
              class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none font-mono font-medium text-slate-800">
          </div>
          <?= form_error('price', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
        </div>

        <!-- Stok -->
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2" for="stock">
            Stok Awal <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="number" id="stock" name="stock" value="<?= set_value('stock') ?>" required placeholder="0"
              class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none font-medium text-slate-800">
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
              <span class="text-xs text-slate-400 font-medium">Unit</span>
            </div>
          </div>
          <?= form_error('stock', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
        </div>
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2" for="description">
          Deskripsi Lengkap
        </label>
        <textarea id="description" name="description" rows="6"
          placeholder="Jelaskan spesifikasi, keunggulan, dan detail produk..."
          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-600 placeholder-slate-400 leading-relaxed"><?= set_value('description') ?></textarea>
      </div>
    </div>

    <!-- KOLOM KANAN: Sidebar / Metadata -->
    <div class="bg-slate-50/50 p-6 md:p-8 space-y-8">

      <!-- Kategori Section -->
      <div>
        <div class="flex items-center gap-2 text-slate-800 font-bold border-b border-slate-200 pb-3 mb-4">
          <i data-lucide="tag" class="w-4 h-4 text-indigo-500"></i>
          Pengelompokan
        </div>

        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
          Kategori Produk <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <select id="category_id" name="category_id" required
            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none appearance-none text-slate-700 font-medium cursor-pointer">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat->id ?>" <?= set_select('category_id', $cat->id) ?>>
              <?= $cat->name ?>
            </option>
            <?php endforeach; ?>
          </select>
          <!-- Custom Arrow Icon -->
          <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
            <i data-lucide="chevron-down" class="w-4 h-4"></i>
          </div>
        </div>
        <?= form_error('category_id', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
      </div>

      <!-- Media Upload Section (UPDATED: Multiple Support) -->
      <div>
        <div class="flex items-center gap-2 text-slate-800 font-bold border-b border-slate-200 pb-3 mb-4">
          <i data-lucide="images" class="w-4 h-4 text-indigo-500"></i>
          Media Produk
        </div>

        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
          Upload Gambar <span class="text-red-500">*</span>
        </label>

        <!-- Upload Box Styling -->
        <div
          class="relative w-full aspect-video rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:bg-slate-50 transition-colors flex flex-col items-center justify-center text-center p-4 group mb-3">
          <div class="p-3 bg-indigo-50 text-indigo-500 rounded-full mb-2 group-hover:scale-110 transition-transform">
            <i data-lucide="upload-cloud" class="w-6 h-6"></i>
          </div>
          <p class="text-xs text-slate-500">
            <span class="font-bold text-indigo-600">Klik untuk upload</span> atau drag file
          </p>
          <p class="text-[10px] text-slate-400 mt-1">Bisa pilih banyak gambar sekaligus</p>

          <!-- Input File Multiple -->
          <input type="file" id="images" name="images[]" accept="image/*" multiple required
            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 flex items-start gap-2">
          <i data-lucide="info" class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0"></i>
          <p class="text-[11px] text-blue-700 leading-snug">
            Format: JPG, PNG. Gambar pertama yang dipilih akan otomatis menjadi <strong>Gambar Utama
              (Thumbnail)</strong>.
          </p>
        </div>
      </div>

    </div>
  </div>

  <!-- ACTION FOOTER -->
  <div
    class="px-6 py-5 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-4">
    <a href="<?= base_url('products') ?>"
      class="text-sm font-medium text-slate-500 hover:text-slate-800 transition text-center sm:text-left">
      Batal
    </a>
    <button type="submit"
      class="inline-flex items-center justify-center px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
      <i data-lucide="save" class="w-5 h-5 mr-2"></i>
      Simpan Produk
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