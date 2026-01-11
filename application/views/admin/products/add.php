<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold text-stone-800 tracking-tight">Tambah Menu Baru</h1>
    <p class="text-stone-500 mt-1 text-sm font-medium">Lengkapi form di bawah untuk memasukkan menu baru ke etalase.</p>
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

<?php if (isset($error)): ?>
<div
  class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-700 text-sm flex items-start shadow-sm font-bold animate-fade-in">
  <i data-lucide="alert-circle" class="w-5 h-5 mr-2.5 flex-shrink-0 mt-0.5"></i>
  <div><?= $error ?></div>
</div>
<?php endif; ?>

<div class="bg-white rounded-[2.5rem] border border-stone-100 shadow-xl shadow-stone-200/40 overflow-hidden relative">

  <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-400 to-red-500"></div>

  <?= form_open_multipart('products/add'); ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-0 lg:divide-x lg:divide-stone-100">

    <div class="lg:col-span-2 p-6 md:p-10 space-y-8">
      <div
        class="flex items-center gap-3 text-stone-800 font-display font-bold border-b border-dashed border-stone-100 pb-5">
        <div class="p-2 bg-orange-100 rounded-lg text-orange-600">
          <i data-lucide="utensils-crossed" class="w-5 h-5"></i>
        </div>
        Detail Masakan / Menu
      </div>

      <div>
        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1" for="name">
          Nama Menu <span class="text-red-500">*</span>
        </label>
        <input type="text" id="name" name="name" value="<?= set_value('name') ?>" required
          placeholder="Contoh: Mie Caluk Bumbu Aceh Pedas"
          class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none font-bold text-stone-700 placeholder:font-normal placeholder:text-stone-300">
        <?= form_error('name', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center"><i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1" for="price">
            Harga Per Porsi <span class="text-red-500">*</span>
          </label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
              <span class="text-orange-500 font-black text-sm">Rp</span>
            </div>
            <input type="number" id="price" name="price" value="<?= set_value('price') ?>" required placeholder="0"
              class="w-full pl-12 pr-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none font-mono font-bold text-stone-800">
          </div>
          <?= form_error('price', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>'); ?>
        </div>

        <div>
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1" for="stock">
            Stok Tersedia <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="number" id="stock" name="stock" value="<?= set_value('stock') ?>" required placeholder="0"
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
        <textarea id="description" name="description" rows="5"
          placeholder="Ceritakan kelezatan menu ini, bahan-bahannya, atau level pedasnya..."
          class="w-full px-5 py-4 bg-stone-50 border-2 border-stone-100 rounded-[1.5rem] focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-600 font-medium leading-relaxed resize-none placeholder:font-normal placeholder:text-stone-300"><?= set_value('description') ?></textarea>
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

        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-3 ml-1">
          Pilih Kategori <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <select id="category_id" name="category_id" required
            class="w-full pl-5 pr-12 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none appearance-none font-bold text-stone-700 cursor-pointer">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat->id ?>" <?= set_select('category_id', $cat->id) ?>>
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
        <div class="flex items-center gap-3 text-stone-800 font-display font-bold border-b border-stone-200 pb-4 mb-6">
          <div class="p-2 bg-brand-100 rounded-lg text-brand-600">
            <i data-lucide="camera" class="w-4 h-4"></i>
          </div>
          Foto Menu
        </div>

        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-3 ml-1">
          Upload Gambar <span class="text-red-500">*</span>
        </label>

        <div
          class="relative w-full aspect-square rounded-[2rem] border-2 border-dashed border-stone-200 bg-white hover:bg-orange-50 hover:border-orange-300 transition-all flex flex-col items-center justify-center text-center p-6 group mb-4 cursor-pointer overflow-hidden shadow-sm">
          <div
            class="p-4 bg-orange-50 text-orange-500 rounded-full mb-3 group-hover:scale-110 transition-transform duration-300">
            <i data-lucide="cloud-upload" class="w-8 h-8"></i>
          </div>
          <p class="text-xs font-bold text-stone-600">
            <span class="text-orange-600">Klik untuk upload</span>
          </p>
          <p class="text-[10px] text-stone-400 mt-2 font-medium px-4 leading-relaxed">Pilih beberapa foto sekaligus biar
            makin mantap.</p>

          <input type="file" id="images" name="images[]" accept="image/*" multiple required
            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3 shadow-sm">
          <i data-lucide="info" class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0"></i>
          <p class="text-[10px] text-blue-700 leading-relaxed font-bold">
            INFO: Foto pertama yang kamu pilih bakal jadi thumbnail utama. Pakai foto yang paling "ngiler" ya!
          </p>
        </div>
      </div>

    </div>
  </div>

  <div
    class="px-8 py-6 bg-stone-50 border-t border-stone-100 flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-4">
    <a href="<?= base_url('products') ?>"
      class="text-sm font-black uppercase tracking-widest text-stone-400 hover:text-stone-800 transition text-center">
      Batal
    </a>
    <button type="submit"
      class="inline-flex items-center justify-center px-10 py-4 bg-stone-900 text-white font-bold rounded-2xl hover:bg-brand-600 focus:ring-4 focus:ring-orange-200 transition-all shadow-lg shadow-stone-300 hover:shadow-brand-300 hover:-translate-y-1 active:scale-95">
      <i data-lucide="save" class="w-5 h-5 mr-2"></i>
      Simpan ke Etalase
    </button>
  </div>

  <?= form_close(); ?>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>