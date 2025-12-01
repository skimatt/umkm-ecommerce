<div class="mb-6 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-gray-800">Edit Kategori: <?= $category->name ?></h1>
  <a href="<?= base_url('categories') ?>" class="text-sm text-gray-600 hover:text-brand-600 flex items-center gap-1">
    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Kategori
  </a>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm max-w-lg mx-auto">
  <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Form Ubah Data</h3>

  <form action="<?= base_url('categories/edit/' . $category->id) ?>" method="POST">
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
      <input type="text" name="name" required
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-brand-500 focus:border-brand-500 transition"
        placeholder="Nama kategori" value="<?= set_value('name', $category->name) ?>">
      <?= form_error('name', '<small class="text-red-600 pl-1">', '</small>'); ?>
    </div>

    <div class="pt-4 border-t mt-6">
      <button type="submit"
        class="w-full bg-brand-600 text-white py-2 px-4 rounded-lg hover:bg-brand-700 transition flex justify-center items-center gap-2 shadow-md">
        <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Update Kategori
      </button>
    </div>
  </form>
</div>