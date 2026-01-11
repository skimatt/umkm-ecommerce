<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <div class="flex items-center gap-2 mb-1">
      <span
        class="px-2 py-0.5 rounded-md bg-orange-100 text-orange-600 text-[10px] font-black uppercase tracking-widest">Mode
        Koreksi</span>
    </div>
    <h1 class="font-display text-2xl font-bold text-stone-800 tracking-tight">Edit Detail Menu</h1>
    <p class="text-stone-500 text-sm font-medium">
      Mengubah data masakan: <span class="text-orange-600 font-bold italic">"<?= $product->name ?>"</span>
    </p>
  </div>

  <a href="<?= base_url('products') ?>"
    class="group inline-flex items-center text-xs font-bold uppercase tracking-widest text-stone-400 hover:text-orange-600 transition-colors">
    <div
      class="mr-2 p-1.5 rounded-xl bg-white border border-stone-200 shadow-sm group-hover:border-orange-300 group-hover:bg-orange-50 transition-all">
      <i data-lucide="arrow-left" class="w-4 h-4"></i>
    </div>
    Kembali ke Daftar
  </a>
</div>

<?php if ($this->session->flashdata('message')): ?>
<div class="mb-6 animate-fade-in">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div
  class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-700 text-sm flex items-start shadow-sm font-bold">
  <i data-lucide="alert-circle" class="w-5 h-5 mr-2.5 flex-shrink-0 mt-0.5"></i>
  <div><?= $error ?></div>
</div>
<?php endif; ?>

<div class="bg-white rounded-[2.5rem] border border-stone-100 shadow-xl shadow-stone-200/40 overflow-hidden relative">

  <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-400 to-red-500"></div>

  <?= form_open_multipart('products/edit/' . $product->id); ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-0 lg:divide-x lg:divide-stone-100">

    <div class="lg:col-span-2 p-6 md:p-10 space-y-8">
      <div
        class="flex items-center gap-3 text-stone-800 font-display font-bold border-b border-dashed border-stone-100 pb-5">
        <div class="p-2 bg-orange-100 rounded-lg text-orange-600">
          <i data-lucide="file-edit" class="w-5 h-5"></i>
        </div>
        Informasi Menu
      </div>

      <div>
        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1" for="name">
          Nama Menu <span class="text-red-500">*</span>
        </label>
        <input type="text" id="name" name="name" value="<?= set_value('name', $product->name) ?>" required
          class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none font-bold text-stone-700 placeholder:text-stone-300">
        <?= form_error('name', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center"><i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1" for="price">
            Harga Per Porsi (Rp) <span class="text-red-500">*</span>
          </label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
              <span class="text-orange-500 font-black text-sm">Rp</span>
            </div>
            <input type="number" id="price" name="price" value="<?= set_value('price', $product->price) ?>" required
              class="w-full pl-12 pr-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none font-mono font-bold text-stone-800">
          </div>
          <?= form_error('price', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>'); ?>
        </div>

        <div>
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1" for="stock">
            Stok Tersedia <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="number" id="stock" name="stock" value="<?= set_value('stock', $product->stock) ?>" required
              class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none font-bold text-stone-800">
            <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none">
              <span class="text-[10px] text-stone-400 font-black uppercase">Porsi</span>
            </div>
          </div>
          <?= form_error('stock', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>'); ?>
        </div>
      </div>

      <div>
        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1"
          for="description">
          Cerita Rasa (Deskripsi)
        </label>
        <textarea id="description" name="description" rows="8"
          class="w-full px-5 py-4 bg-stone-50 border-2 border-stone-100 rounded-[1.5rem] focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-600 font-medium leading-relaxed resize-none placeholder:text-stone-300"><?= set_value('description', $product->description) ?></textarea>
      </div>
    </div>

    <div class="bg-stone-50/30 p-6 md:p-10 space-y-10">

      <div>
        <div class="flex items-center gap-3 text-stone-800 font-display font-bold border-b border-stone-200 pb-4 mb-6">
          <div class="p-2 bg-brand-100 rounded-lg text-brand-600">
            <i data-lucide="tag" class="w-4 h-4"></i>
          </div>
          Pengelompokan
        </div>

        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-3 ml-1">Kategori
          Menu</label>
        <div class="relative">
          <select id="category_id" name="category_id" required
            class="w-full pl-5 pr-12 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none appearance-none font-bold text-stone-700 cursor-pointer">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat->id ?>"
              <?= set_select('category_id', $cat->id, $product->category_id == $cat->id) ?>>
              <?= $cat->name ?>
            </option>
            <?php endforeach; ?>
          </select>
          <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-orange-500">
            <i data-lucide="chevron-down" class="w-5 h-5 stroke-[3]"></i>
          </div>
        </div>
        <?= form_error('category_id', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>'); ?>
      </div>

      <div>
        <div class="flex items-center justify-between border-b border-stone-200 pb-4 mb-6">
          <div class="flex items-center gap-3 text-stone-800 font-display font-bold">
            <div class="p-2 bg-brand-100 rounded-lg text-brand-600">
              <i data-lucide="images" class="w-4 h-4"></i>
            </div>
            Foto Saat Ini
          </div>
          <span
            class="text-[10px] font-black bg-stone-800 text-white px-2 py-1 rounded-lg shadow-sm"><?= count($galleries) ?>
            FOTO</span>
        </div>

        <?php if (empty($galleries)): ?>
        <div class="p-8 bg-white border-2 border-dashed border-stone-200 rounded-[2rem] text-center">
          <i data-lucide="image-off" class="w-10 h-10 mx-auto mb-2 text-stone-300 opacity-50"></i>
          <p class="text-xs font-bold text-stone-400">Belum ada foto.</p>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-3 gap-3">
          <?php foreach($galleries as $g): ?>
          <div
            class="group relative aspect-square bg-white rounded-2xl overflow-hidden border-2 transition-all duration-300 <?= $g->is_main ? 'border-orange-500 ring-4 ring-orange-100' : 'border-white shadow-sm hover:border-orange-200' ?>">

            <img src="<?= base_url('uploads/products/' . $g->filename) ?>"
              onerror="this.src='https://placehold.co/200x200/fff7ed/ea580c?text=Food'"
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

            <?php if ($g->is_main): ?>
            <div class="absolute top-1 right-1 bg-orange-500 text-white p-1 rounded-lg shadow-lg">
              <i data-lucide="star" class="w-3 h-3 fill-current"></i>
            </div>
            <?php endif; ?>

            <div
              class="absolute inset-0 bg-stone-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2">
              <?php if (!$g->is_main): ?>
              <a href="<?= base_url('products/set_main_image/' . $g->id) ?>"
                class="p-2 bg-white text-orange-600 rounded-xl hover:bg-orange-600 hover:text-white transition-all shadow-lg scale-90 group-hover:scale-100"
                title="Jadikan Foto Utama">
                <i data-lucide="star" class="w-4 h-4"></i>
              </a>
              <?php endif; ?>
              <a href="<?= base_url('products/delete_image/' . $g->id) ?>"
                class="p-2 bg-white text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-lg scale-90 group-hover:scale-100"
                title="Hapus Foto" onclick="return confirm('Hapus foto menu ini?')">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div>
        <div class="flex items-center gap-3 text-stone-800 font-display font-bold border-b border-stone-200 pb-4 mb-6">
          <div class="p-2 bg-brand-100 rounded-lg text-brand-600">
            <i data-lucide="plus-square" class="w-4 h-4"></i>
          </div>
          Tambah Foto Baru
        </div>

        <div
          class="relative w-full aspect-video rounded-[1.5rem] border-2 border-dashed border-stone-200 bg-white hover:bg-orange-50 hover:border-orange-300 transition-all flex flex-col items-center justify-center text-center p-4 group cursor-pointer">
          <div
            class="p-3 bg-orange-50 text-orange-500 rounded-full mb-2 group-hover:scale-110 transition-transform duration-300">
            <i data-lucide="upload-cloud" class="w-6 h-6"></i>
          </div>
          <p class="text-xs font-bold text-stone-600">Tambah koleksi foto</p>
          <input type="file" id="images" name="images[]" accept="image/*" multiple
            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
        </div>
      </div>

    </div>
  </div>

  <div
    class="px-8 py-6 bg-stone-50 border-t border-stone-100 flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-4">
    <a href="<?= base_url('products') ?>"
      class="text-sm font-black uppercase tracking-widest text-stone-400 hover:text-stone-800 transition text-center">
      Batalkan Edit
    </a>
    <button type="submit"
      class="inline-flex items-center justify-center px-10 py-4 bg-stone-900 text-white font-bold rounded-2xl hover:bg-orange-600 transition-all shadow-lg shadow-stone-300 hover:shadow-orange-300 hover:-translate-y-1 active:scale-95">
      <i data-lucide="save" class="w-5 h-5 mr-2"></i>
      Update Menu Sekarang
    </button>
  </div>

  <?= form_close(); ?>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>