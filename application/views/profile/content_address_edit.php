<div class="bg-[#FFFBF7] min-h-screen py-8 font-sans text-stone-700 selection:bg-orange-100 selection:text-orange-900"
  style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[70vh]">

    <div class="mb-8">
      <a href="<?= base_url('profile/address') ?>"
        class="inline-flex items-center text-xs font-bold text-stone-400 hover:text-orange-600 transition-colors mb-6 group uppercase tracking-widest">
        <div
          class="mr-2 p-1.5 rounded-full bg-white border border-stone-200 group-hover:border-orange-300 group-hover:bg-orange-50 transition-all">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </div>
        Kembali ke Daftar Alamat
      </a>

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
          <h1 class="font-display text-3xl md:text-4xl font-bold text-stone-900 tracking-tight">
            Update <span class="text-orange-600">Lokasi Jajan</span>
          </h1>
          <p class="text-stone-500 font-medium mt-1">Pastikan detail alamatmu benar ya, biar kurirnya nggak nyasar.</p>
        </div>
      </div>
    </div>

    <?php if ($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <div class="p-2 bg-white rounded-full text-red-500"><i data-lucide="alert-circle" class="w-5 h-5"></i></div>
      <span class="font-bold text-sm"><?= $this->session->flashdata('message'); ?></span>
    </div>
    <?php endif; ?>

    <div
      class="bg-white rounded-[2.5rem] shadow-xl shadow-stone-200/40 border border-stone-100 overflow-hidden relative">

      <div class="absolute top-0 right-0 p-8 opacity-5 pointer-events-none">
        <i data-lucide="map-pin" class="w-32 h-32 text-orange-600"></i>
      </div>

      <?php if (!isset($address) || empty($address)): ?>
      <div class="p-16 text-center flex flex-col items-center justify-center relative z-10">
        <div
          class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mb-4 border-4 border-white shadow-sm">
          <i data-lucide="file-warning" class="w-10 h-10 text-red-500"></i>
        </div>
        <h3 class="font-display text-xl font-bold text-stone-800">Alamat Tidak Ditemukan</h3>
        <p class="text-stone-500 mt-2 mb-8 max-w-sm font-medium leading-relaxed">Waduh, data alamat yang mau diedit
          kayaknya sudah dihapus atau tidak ada di dapur kami.</p>
        <a href="<?= base_url('profile/address') ?>"
          class="px-8 py-3 bg-stone-900 text-white rounded-2xl font-bold hover:bg-orange-600 transition-all shadow-lg shadow-stone-300">
          Cek Daftar Alamat
        </a>
      </div>
      <?php else: ?>

      <form action="<?= base_url('profile/address_update/' . $address->id) ?>" method="post"
        class="p-6 md:p-10 relative z-10">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">

          <div class="space-y-6">
            <div class="flex items-center gap-3 border-b border-dashed border-stone-100 pb-4 mb-2">
              <div class="p-2 bg-orange-100 rounded-lg text-orange-600"><i data-lucide="user" class="w-5 h-5"></i></div>
              <h3 class="text-sm font-bold text-stone-800 uppercase tracking-widest">Data Penerima</h3>
            </div>

            <div>
              <label for="recipient"
                class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
              <div class="relative group">
                <input type="text" id="recipient" name="recipient" required
                  value="<?= set_value('recipient', $address->recipient) ?>"
                  class="w-full pl-5 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-400"
                  placeholder="Contoh: Budi Santoso">
              </div>
              <?= form_error('recipient', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
            </div>

            <div>
              <label for="phone" class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">No.
                WhatsApp / HP</label>
              <div class="relative group">
                <input type="tel" id="phone" name="phone" required value="<?= set_value('phone', $address->phone) ?>"
                  class="w-full pl-5 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-400"
                  placeholder="0812xxxxxx">
              </div>
              <?= form_error('phone', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
            </div>

            <div class="pt-4">
              <label
                class="flex items-center gap-4 p-4 border-2 <?= $address->is_primary ? 'border-orange-200 bg-orange-50/30' : 'border-stone-100 bg-white' ?> rounded-2xl cursor-pointer hover:border-orange-300 transition-all group">
                <div class="flex h-6 items-center">
                  <input id="is_primary" name="is_primary" type="checkbox" value="1"
                    <?= set_value('is_primary', $address->is_primary) == 1 ? 'checked' : '' ?>
                    class="h-6 w-6 rounded border-stone-300 text-orange-500 focus:ring-orange-500 cursor-pointer transition-all">
                </div>
                <div>
                  <span
                    class="block text-sm font-bold text-stone-800 group-hover:text-orange-600 transition-colors">Jadikan
                    Alamat Utama</span>
                  <?php if ($address->is_primary == 1): ?>
                  <span class="block text-[10px] text-orange-600 font-bold uppercase tracking-wide mt-1 italic">
                    <i data-lucide="check-circle" class="inline w-3 h-3 mr-0.5"></i> Saat ini dipakai sebagai default
                  </span>
                  <?php else: ?>
                  <span class="block text-xs text-stone-400 font-medium mt-0.5 italic">Supaya nggak perlu milih lagi pas
                    checkout.</span>
                  <?php endif; ?>
                </div>
              </label>
            </div>
          </div>

          <div class="space-y-6">
            <div class="flex items-center gap-3 border-b border-dashed border-stone-100 pb-4 mb-2">
              <div class="p-2 bg-orange-100 rounded-lg text-orange-600"><i data-lucide="map" class="w-5 h-5"></i></div>
              <h3 class="text-sm font-bold text-stone-800 uppercase tracking-widest">Detail Lokasi</h3>
            </div>

            <div>
              <label for="address_line_1"
                class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Alamat Lengkap &
                Patokan</label>
              <textarea id="address_line_1" name="address_line_1" rows="4" required
                placeholder="Jl. Mawar No. 12, Pagar Hitam samping Warung Kopi..."
                class="w-full px-5 py-4 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-medium leading-relaxed resize-none"><?= set_value('address_line_1', $address->address_line_1) ?></textarea>
              <?= form_error('address_line_1', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
            </div>

            <div class="grid grid-cols-2 gap-6">
              <div>
                <label for="city"
                  class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Kota / Kab</label>
                <input type="text" id="city" name="city" required value="<?= set_value('city', $address->city) ?>"
                  class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-400">
                <?= form_error('city', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
              </div>
              <div>
                <label for="postal_code"
                  class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Kode Pos</label>
                <input type="text" id="postal_code" name="postal_code" required
                  value="<?= set_value('postal_code', $address->postal_code) ?>"
                  class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-400">
                <?= form_error('postal_code', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
              </div>
            </div>
          </div>

        </div>

        <div class="mt-12 pt-8 border-t border-stone-100 flex flex-col sm:flex-row justify-end gap-4">
          <a href="<?= base_url('profile/address') ?>"
            class="inline-flex items-center justify-center px-8 py-3.5 border-2 border-stone-100 text-sm font-bold rounded-2xl text-stone-500 bg-white hover:bg-stone-50 hover:text-stone-800 transition-all active:scale-95">
            Batal
          </a>
          <button type="submit"
            class="inline-flex items-center justify-center px-10 py-3.5 border-transparent text-sm font-bold rounded-2xl text-white bg-stone-800 hover:bg-orange-600 transition-all shadow-lg shadow-stone-200 hover:shadow-orange-200 hover:-translate-y-1 active:scale-95">
            <i data-lucide="save" class="w-5 h-5 mr-2"></i>
            Simpan Perubahan
          </button>
        </div>

      </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
// Init Lucide Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>