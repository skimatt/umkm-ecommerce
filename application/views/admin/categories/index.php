<div class="mb-8">
  <h1 class="font-display text-2xl font-bold text-stone-800 tracking-tight">Kategori Menu</h1>
  <p class="text-stone-500 mt-1 text-sm font-medium">Kelompokkan menu agar pelanggan mudah memilih (misal: Mie,
    Gorengan, Minuman).</p>
</div>

<?php if($this->session->flashdata('message')): ?>
<div class="mb-6 animate-fade-in">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

  <div class="lg:col-span-1">
    <div
      class="bg-white p-8 rounded-[2rem] border border-stone-100 shadow-xl shadow-stone-200/40 sticky top-28 overflow-hidden relative">
      <div class="absolute -top-10 -right-10 w-24 h-24 bg-brand-50 rounded-full opacity-50"></div>

      <div class="relative z-10">
        <h3 class="font-display text-lg font-bold text-stone-800 mb-6 flex items-center gap-2">
          <i data-lucide="plus-circle" class="w-5 h-5 text-brand-500"></i> Tambah Kategori
        </h3>

        <form action="<?= base_url('categories') ?>" method="POST" class="space-y-5">
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Nama
              Kategori</label>
            <input type="text" name="name" required
              class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 transition-all outline-none font-bold text-stone-700 placeholder:font-normal placeholder:text-stone-300"
              placeholder="Misal: Mie Caluk" value="<?= set_value('name') ?>">
            <?= form_error('name', '<p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
          </div>

          <button type="submit"
            class="w-full bg-stone-900 text-white py-4 px-6 rounded-2xl hover:bg-brand-600 transition-all duration-300 flex justify-center items-center gap-2 font-bold shadow-lg shadow-stone-200 hover:shadow-brand-200 hover:-translate-y-1 active:scale-95">
            <i data-lucide="save" class="w-5 h-5"></i> Simpan Kategori
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="lg:col-span-2">
    <div class="bg-white rounded-[2.5rem] border border-stone-100 shadow-xl shadow-stone-200/40 overflow-hidden">
      <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
          <thead class="bg-stone-50/50 border-b border-stone-100">
            <tr class="text-[10px] font-black text-stone-400 uppercase tracking-widest">
              <th class="px-6 py-5 w-20">No.</th>
              <th class="px-6 py-5">Nama Kategori</th>
              <th class="px-6 py-5">Slug / URL</th>
              <th class="px-6 py-5 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-50">
            <?php $no = 1; foreach($categories as $cat): ?>
            <tr class="hover:bg-brand-50/30 transition-colors group">
              <td class="px-6 py-5 font-mono text-xs text-stone-400 font-bold">
                <?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
              <td class="px-6 py-5">
                <span
                  class="font-display font-bold text-stone-800 text-base group-hover:text-brand-600 transition-colors">
                  <?= $cat->name ?>
                </span>
              </td>
              <td class="px-6 py-5">
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-stone-100 text-stone-400 text-[11px] font-mono font-medium lowercase">
                  <i data-lucide="link" class="w-3 h-3"></i>
                  /<?= $cat->slug ?>
                </span>
              </td>
              <td class="px-6 py-5">
                <div class="flex items-center justify-end gap-2">
                  <a href="<?= base_url('categories/edit/'.$cat->id) ?>"
                    class="p-2.5 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-brand-600 hover:border-brand-200 hover:shadow-md transition-all active:scale-90"
                    title="Edit Kategori">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                  </a>

                  <a href="<?= base_url('categories/delete/'.$cat->id) ?>"
                    class="p-2.5 rounded-xl bg-white border border-stone-200 text-red-400 hover:text-red-600 hover:bg-red-50 hover:border-red-100 hover:shadow-md transition-all active:scale-90"
                    onclick="return confirm('Yakin hapus kategori <?= $cat->name ?>? Semua produk di kategori ini akan kehilangan label kategorinya.')"
                    title="Hapus Kategori">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>

            <?php if(empty($categories)): ?>
            <tr>
              <td colspan="4" class="p-20 text-center">
                <div class="flex flex-col items-center justify-center opacity-40">
                  <i data-lucide="tag" class="w-16 h-16 mb-4 text-stone-300"></i>
                  <p class="font-display font-bold text-stone-800 text-xl tracking-tight">Belum Ada Kategori</p>
                  <p class="text-sm font-medium mt-1">Buat kategori pertamamu di panel sebelah kiri.</p>
                </div>
              </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>