<div class="mb-6 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-gray-800">Manajemen Produk</h1>
  <a href="<?= base_url('products/add') ?>"
    class="bg-brand-600 text-white py-2 px-4 rounded-lg hover:bg-brand-700 transition flex items-center gap-2 shadow-md shadow-brand-500/30">
    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Produk Baru
  </a>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-600">
      <thead class="bg-gray-50 text-gray-900 font-semibold uppercase text-xs">
        <tr>
          <th class="px-6 py-4">Gambar</th>
          <th class="px-6 py-4">Nama Produk</th>
          <th class="px-6 py-4">Kategori</th>
          <th class="px-6 py-4 text-center">Harga</th>
          <th class="px-6 py-4 text-center">Stok</th>
          <th class="px-6 py-4 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if (!empty($products)): ?>
        <?php foreach($products as $p): ?>
        <tr class="hover:bg-gray-50 transition">
          <td class="px-6 py-4">
            <!-- FIX: Menggunakan $p->main_image (dari gallery) -->
            <img src="<?= base_url('uploads/products/' . ($p->main_image ?? 'default.jpg')) ?>"
              onerror="this.src='https://placehold.co/60x60?text=No+Img'" alt="<?= $p->name ?>"
              class="w-16 h-16 object-cover object-center rounded-lg border border-gray-200">
          </td>
          <td class="px-6 py-4 font-medium text-gray-900">
            <?= $p->name ?>
            <div class="text-xs text-gray-400 italic mt-1">Slug: <?= $p->slug ?></div>
          </td>
          <td class="px-6 py-4"><?= $p->category_name ?: 'Tidak Berkategori' ?></td>
          <td class="px-6 py-4 text-center">Rp <?= number_format($p->price, 0, ',', '.') ?></td>
          <td class="px-6 py-4 text-center">
            <span class="font-bold <?= $p->stock < 10 ? 'text-red-500' : 'text-green-600' ?>">
              <?= $p->stock ?>
            </span>
          </td>
          <td class="px-6 py-4 text-right flex gap-2 justify-end">
            <a href="<?= base_url('products/edit/'.$p->id) ?>"
              class="text-blue-600 hover:text-blue-800 p-2 rounded-lg bg-blue-50/50 hover:bg-blue-100 transition"
              title="Edit">
              <i data-lucide="square-pen" class="w-5 h-5"></i>
            </a>
            <a href="<?= base_url('products/delete/'.$p->id) ?>"
              class="text-red-600 hover:text-red-800 p-2 rounded-lg bg-red-50/50 hover:bg-red-100 transition"
              onclick="return confirm('Yakin hapus produk <?= $p->name ?>? Tindakan ini tidak dapat diurungkan.')"
              title="Hapus">
              <i data-lucide="trash-2" class="w-5 h-5"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="p-8 text-center text-gray-400">Belum ada data produk.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>