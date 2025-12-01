<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-800">Kategori Produk</h1>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">

  <!-- FORM TAMBAH (Kiri) -->
  <div class="md:col-span-1">
    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm sticky top-6">
      <h3 class="text-lg font-bold text-gray-800 mb-4">Tambah Kategori</h3>
      <!-- Form submit ke base_url('categories'), yang akan ditangani oleh index() -->
      <form action="<?= base_url('categories') ?>" method="POST">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
          <input type="text" name="name" required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-brand-500 focus:border-brand-500 transition"
            placeholder="Misal: Elektronik" value="<?= set_value('name') ?>">
          <!-- Menampilkan error validation di bawah input -->
          <?= form_error('name', '<small class="text-red-600 pl-1">', '</small>'); ?>
        </div>
        <button type="submit"
          class="w-full bg-slate-900 text-white py-2 px-4 rounded-lg hover:bg-slate-800 transition flex justify-center items-center gap-2">
          <i data-lucide="plus-circle" class="w-4 h-4"></i> Simpan
        </button>
      </form>
    </div>
  </div>

  <!-- TABEL DATA (Kanan) -->
  <div class="md:col-span-2">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
      <table class="w-full text-left text-sm text-gray-600">
        <thead class="bg-gray-50 text-gray-900 font-semibold uppercase text-xs">
          <tr>
            <th class="px-6 py-4">#</th>
            <th class="px-6 py-4">Nama Kategori</th>
            <th class="px-6 py-4">Slug (URL)</th>
            <th class="px-6 py-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php $no = 1; foreach($categories as $cat): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4"><?= $no++ ?></td>
            <td class="px-6 py-4 font-medium text-gray-900"><?= $cat->name ?></td>
            <td class="px-6 py-4 text-gray-400 italic"><?= $cat->slug ?></td>
            <td class="px-6 py-4 text-right flex gap-2 justify-end">
              <a href="<?= base_url('categories/edit/'.$cat->id) ?>"
                class="text-blue-600 hover:text-blue-800 p-2 rounded-lg bg-blue-50/50 hover:bg-blue-100 transition"
                title="Edit">
                <i data-lucide="square-pen" class="w-4 h-4"></i>
              </a>
              <a href="<?= base_url('categories/delete/'.$cat->id) ?>"
                class="text-red-500 hover:text-red-700 p-2 rounded-lg bg-red-50/50 hover:bg-red-100 transition"
                onclick="return confirm('Yakin hapus kategori ini? Tindakan ini tidak dapat diurungkan.')">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>