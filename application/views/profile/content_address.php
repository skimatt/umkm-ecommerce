<h2 class="text-2xl font-bold text-gray-700 mb-6 flex justify-between items-center">
  Daftar Alamat Pengiriman
  <!-- Mengganti tombol button menjadi anchor tag untuk konsistensi di CodeIgniter -->
  <a href="<?= base_url('profile/address_add') ?>"
    class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-150 flex items-center">
    <i data-lucide="plus" class="w-5 h-5 mr-1"></i>
    Tambah Alamat
  </a>
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <?php if (empty($addresses)): ?>
  <div class="md:col-span-2 text-center py-12 border-2 border-dashed border-gray-300 rounded-lg text-gray-500">
    <i data-lucide="map-pin" class="w-12 h-12 mx-auto mb-2"></i>
    <p class="font-medium">Anda belum menyimpan alamat pengiriman.</p>
    <p class="text-sm">Klik "Tambah Alamat" di atas untuk menambahkan yang pertama.</p>
  </div>
  <?php else: ?>
  <?php foreach ($addresses as $addr): ?>
  <div class="border border-gray-200 rounded-lg p-5 hover:shadow-lg transition duration-150 flex flex-col">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-bold text-lg text-gray-800"><?= htmlspecialchars($addr->recipient ?? 'Penerima') ?></h3>
      <?php if ($addr->is_primary ?? false): ?>
      <span
        class="text-xs font-semibold inline-block py-1 px-3 uppercase rounded-full text-green-600 bg-green-100">Utama</span>
      <?php endif; ?>
    </div>

    <p class="text-gray-600 mb-1"><?= htmlspecialchars($addr->address_line_1 ?? 'Alamat jalan belum diisi') ?></p>
    <p class="text-gray-600 mb-3"><?= htmlspecialchars($addr->city ?? '') ?>, Kode Pos:
      <?= htmlspecialchars($addr->postal_code ?? '') ?></p>
    <p class="text-sm text-gray-500">Telp: <?= htmlspecialchars($addr->phone ?? '-') ?></p>

    <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap gap-2 text-sm">
      <!-- Tombol Edit -->
      <a href="<?= base_url('profile/address_edit/' . $addr->id) ?>"
        class="flex-1 inline-flex justify-center items-center gap-1 px-3 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 border border-indigo-300 rounded-lg hover:bg-indigo-100 transition">
        <i data-lucide="edit" class="w-4 h-4"></i> Edit
      </a>

      <!-- Tombol Hapus (Trigger Modal) -->
      <button type="button" onclick="showDeleteModal(<?= $addr->id ?>, '<?= htmlspecialchars($addr->recipient) ?>')"
        class="flex-1 inline-flex justify-center items-center gap-1 px-3 py-2 text-sm font-medium text-red-600 bg-red-100 border border-red-300 rounded-lg hover:bg-red-200 transition">
        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
      </button>

      <!-- Tombol Set Primary (Jika bukan utama) -->
      <?php if (!($addr->is_primary ?? false)): ?>
      <a href="<?= base_url('profile/address_set_primary/' . $addr->id) ?>"
        class="w-full inline-flex justify-center items-center gap-1 px-3 py-2 text-sm font-medium text-brand-700 bg-brand-100 border border-brand-300 rounded-lg hover:bg-brand-200 transition mt-2">
        <i data-lucide="star" class="w-4 h-4"></i> Jadikan Utama
      </a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>