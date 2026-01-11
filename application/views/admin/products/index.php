<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold text-stone-800 tracking-tight">Etalase Menu</h1>
    <p class="text-stone-500 mt-1 text-sm font-medium">Atur semua menu Mie Caluk & Gorengan kamu di sini.</p>
  </div>

  <a href="<?= base_url('products/add') ?>"
    class="inline-flex items-center justify-center gap-2 bg-stone-900 hover:bg-brand-600 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-stone-200 transition-all duration-300 hover:-translate-y-1 active:scale-95 text-sm">
    <i data-lucide="plus-circle" class="w-5 h-5"></i>
    Tambah Menu Baru
  </a>
</div>

<?php if($this->session->flashdata('message')): ?>
<div class="mb-6 animate-fade-in">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<div class="bg-white rounded-[2.5rem] border border-stone-100 shadow-xl shadow-stone-200/40 overflow-hidden">
  <div class="overflow-x-auto custom-scrollbar">
    <table class="w-full text-left border-collapse">
      <thead class="bg-stone-50/50 border-b border-stone-100">
        <tr class="text-[10px] font-black text-stone-400 uppercase tracking-widest">
          <th class="px-6 py-5">Penampakan</th>
          <th class="px-6 py-5">Nama & Slug</th>
          <th class="px-6 py-5">Kategori</th>
          <th class="px-6 py-5 text-center">Harga Jual</th>
          <th class="px-6 py-5 text-center">Stok Dapur</th>
          <th class="px-6 py-5 text-right">Kelola</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-stone-50">
        <?php if (!empty($products)): ?>
        <?php foreach($products as $p): ?>
        <tr class="hover:bg-brand-50/30 transition-colors group">
          <td class="px-6 py-4">
            <div
              class="relative w-16 h-16 rounded-2xl overflow-hidden border-2 border-white shadow-md group-hover:scale-110 transition-transform duration-300">
              <img src="<?= base_url('uploads/products/' . ($p->main_image ?? 'default.jpg')) ?>"
                onerror="this.src='https://placehold.co/100x100/fff7ed/ea580c?text=Food'" alt="<?= $p->name ?>"
                class="w-full h-full object-cover">
            </div>
          </td>

          <td class="px-6 py-4">
            <div class="flex flex-col">
              <span
                class="font-display font-bold text-stone-800 text-base leading-tight group-hover:text-brand-600 transition-colors">
                <?= $p->name ?>
              </span>
              <span class="text-[11px] font-mono text-stone-400 mt-1 bg-stone-100 px-1.5 py-0.5 rounded w-fit italic">
                /<?= $p->slug ?>
              </span>
            </div>
          </td>

          <td class="px-6 py-4">
            <span
              class="px-3 py-1 rounded-lg bg-stone-100 text-stone-600 text-xs font-bold border border-stone-200 uppercase tracking-tighter">
              <?= $p->category_name ?: 'Polos' ?>
            </span>
          </td>

          <td class="px-6 py-4 text-center font-bold text-stone-700">
            <span class="text-xs text-stone-400 font-medium">Rp</span> <?= number_format($p->price, 0, ',', '.') ?>
          </td>

          <td class="px-6 py-4 text-center">
            <?php 
              $isLow = $p->stock < 10;
              $isEmpty = $p->stock <= 0;
              $colorClass = $isEmpty ? 'bg-red-100 text-red-700 border-red-200' : ($isLow ? 'bg-orange-100 text-orange-700 border-orange-200' : 'bg-green-50 text-green-700 border-green-200');
            ?>
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black border <?= $colorClass ?>">
              <span class="w-1.5 h-1.5 rounded-full <?= $isLow ? 'bg-red-500 animate-pulse' : 'bg-green-500' ?>"></span>
              <?= $p->stock ?>
            </span>
          </td>

          <td class="px-6 py-4">
            <div class="flex items-center justify-end gap-2">
              <a href="<?= base_url('products/edit/'.$p->id) ?>"
                class="p-2.5 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-brand-600 hover:border-brand-200 hover:shadow-md transition-all active:scale-90"
                title="Edit Menu">
                <i data-lucide="edit-3" class="w-4 h-4"></i>
              </a>

              <a href="<?= base_url('products/delete/'.$p->id) ?>"
                class="p-2.5 rounded-xl bg-white border border-stone-200 text-red-400 hover:text-red-600 hover:bg-red-50 hover:border-red-100 hover:shadow-md transition-all active:scale-90"
                onclick="return confirm('Yakin mau hapus <?= $p->name ?> dari menu?')" title="Hapus Menu">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="p-20 text-center relative overflow-hidden">
            <div class="flex flex-col items-center justify-center opacity-40">
              <i data-lucide="utensils-crossed" class="w-16 h-16 mb-4 text-stone-300"></i>
              <p class="font-display font-bold text-stone-800 text-xl tracking-tight">Dapur Kamu Masih Kosong</p>
              <p class="text-sm font-medium mt-1">Mulai masukkan menu lezat pertamamu!</p>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>