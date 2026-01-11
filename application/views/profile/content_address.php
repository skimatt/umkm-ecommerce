<div class="font-sans">

  <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <h2 class="text-xl font-bold text-stone-800 flex items-center gap-3">
      <div class="p-2.5 bg-orange-100 rounded-xl text-orange-600 shadow-sm border border-orange-50">
        <i data-lucide="map-pin" class="w-5 h-5"></i>
      </div>
      Alamat Kirim Jajanan
    </h2>

    <a href="<?= base_url('profile/address_add') ?>"
      class="inline-flex items-center justify-center gap-2 bg-stone-900 hover:bg-orange-600 text-white font-bold py-3 px-5 rounded-2xl shadow-lg shadow-stone-200 transition-all duration-300 hover:-translate-y-1 active:scale-95 text-sm">
      <i data-lucide="plus-circle" class="w-5 h-5"></i>
      Tambah Alamat Baru
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php if (empty($addresses)): ?>
    <div
      class="md:col-span-2 text-center py-16 bg-stone-50 border-2 border-dashed border-stone-200 rounded-[2.5rem] relative overflow-hidden">
      <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/food.png')] opacity-5"></div>
      <div class="relative z-10">
        <div
          class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-stone-100">
          <i data-lucide="map-pin-off" class="w-10 h-10 text-stone-300"></i>
        </div>
        <p class="font-bold text-stone-800 text-lg mb-1">Alamatnya Masih Kosong</p>
        <p class="text-sm text-stone-500 font-medium mb-8">Isi alamat dulu yuk, biar kurirnya nggak muter-muter nyari
          rumahmu.</p>
        <a href="<?= base_url('profile/address_add') ?>"
          class="text-orange-600 font-bold hover:underline flex items-center justify-center gap-1">
          Mulai Tambah Sekarang <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>

    <?php else: ?>
    <?php foreach ($addresses as $addr): ?>
    <?php $isPrimary = $addr->is_primary ?? false; ?>

    <div
      class="relative group bg-white rounded-[2rem] p-6 border-2 transition-all duration-300 flex flex-col <?= $isPrimary ? 'border-orange-500 bg-orange-50/30 shadow-xl shadow-orange-100/50' : 'border-stone-100 hover:border-orange-200 hover:shadow-lg shadow-stone-200/40' ?>">

      <?php if ($isPrimary): ?>
      <div
        class="absolute -top-3 -right-3 bg-orange-500 text-white text-[10px] font-black uppercase tracking-tighter px-3 py-1.5 rounded-lg shadow-lg transform rotate-3 flex items-center gap-1">
        <i data-lucide="star" class="w-3 h-3 fill-current"></i> Utama
      </div>
      <?php endif; ?>

      <div class="flex items-center gap-3 mb-4">
        <div class="p-2 rounded-lg <?= $isPrimary ? 'bg-orange-500 text-white' : 'bg-stone-100 text-stone-400' ?>">
          <i data-lucide="user" class="w-4 h-4"></i>
        </div>
        <h3 class="font-display font-bold text-lg text-stone-800 truncate">
          <?= htmlspecialchars($addr->recipient ?? 'Penerima') ?></h3>
      </div>

      <div class="space-y-2 flex-grow">
        <p class="text-stone-600 text-sm leading-relaxed font-medium">
          <?= htmlspecialchars($addr->address_line_1 ?? 'Alamat belum diisi') ?>
        </p>
        <div class="flex items-center gap-2 text-stone-400">
          <i data-lucide="map" class="w-4 h-4 text-orange-400"></i>
          <p class="text-xs font-bold uppercase tracking-wide"><?= htmlspecialchars($addr->city ?? '') ?>,
            <?= htmlspecialchars($addr->postal_code ?? '') ?></p>
        </div>
        <div
          class="flex items-center gap-2 text-stone-500 bg-white/50 p-2 rounded-xl border border-dashed border-stone-200 mt-3">
          <i data-lucide="phone" class="w-4 h-4 text-green-500"></i>
          <p class="text-xs font-mono font-bold"><?= htmlspecialchars($addr->phone ?? '-') ?></p>
        </div>
      </div>

      <div class="mt-6 pt-5 border-t border-dashed border-stone-200 grid grid-cols-2 gap-3">
        <a href="<?= base_url('profile/address_edit/' . $addr->id) ?>"
          class="flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-bold text-stone-600 bg-white border border-stone-200 hover:border-orange-500 hover:text-orange-600 transition-all active:scale-95">
          <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
        </a>

        <button type="button" onclick="showDeleteModal(<?= $addr->id ?>, '<?= htmlspecialchars($addr->recipient) ?>')"
          class="flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-bold text-red-400 bg-white border border-red-50 hover:bg-red-50 hover:text-red-600 transition-all active:scale-95">
          <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
        </button>

        <?php if (!$isPrimary): ?>
        <a href="<?= base_url('profile/address_set_primary/' . $addr->id) ?>"
          class="col-span-2 flex items-center justify-center gap-2 py-3 rounded-xl text-xs font-bold uppercase tracking-widest text-stone-500 bg-stone-50 border border-stone-200 hover:bg-orange-500 hover:text-white hover:border-orange-500 transition-all active:scale-95 mt-2">
          <i data-lucide="star" class="w-4 h-4"></i> Pilih Sebagai Utama
        </a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script>
// Refresh Lucide Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>