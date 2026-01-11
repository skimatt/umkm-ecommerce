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
            Tambah <span class="text-orange-600">Lokasi Baru</span>
          </h1>
          <p class="text-stone-500 font-medium mt-1">Isi detail alamatmu biar pesanan Mie Caluk sampai dengan selamat!
          </p>
        </div>
      </div>
    </div>

    <?php if ($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-2xl bg-orange-50 border border-orange-100 text-orange-800 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <div class="p-2 bg-white rounded-full text-orange-500"><i data-lucide="info" class="w-5 h-5"></i></div>
      <span class="font-bold text-sm"><?= $this->session->flashdata('message'); ?></span>
    </div>
    <?php endif; ?>

    <div
      class="bg-white rounded-[2.5rem] shadow-xl shadow-stone-200/40 border border-stone-100 overflow-hidden relative">

      <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-400 to-red-500"></div>
      <div class="absolute top-0 right-0 p-8 opacity-5 pointer-events-none">
        <i data-lucide="chef-hat" class="w-32 h-32 text-orange-600"></i>
      </div>

      <div class="px-8 py-6 border-b border-dashed border-stone-100 bg-stone-50/30 flex items-center gap-3">
        <div class="p-2.5 bg-stone-900 rounded-xl text-white shadow-lg">
          <i data-lucide="map-pin" class="w-5 h-5"></i>
        </div>
        <h2 class="font-display text-lg font-bold text-stone-800 uppercase tracking-wide">Formulir Alamat</h2>
      </div>

      <form action="<?= base_url('profile/address_store') ?>" method="post" class="p-6 md:p-10 relative z-10">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">

          <div class="space-y-6">
            <div class="flex items-center gap-3 border-b border-stone-50 pb-4 mb-2">
              <span class="text-xs font-black text-orange-500 bg-orange-50 px-2 py-1 rounded">01</span>
              <h3 class="text-sm font-bold text-stone-800 uppercase tracking-widest">Siapa yang Menerima?</h3>
            </div>

            <div>
              <label for="recipient"
                class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
              <div class="relative group">
                <input type="text" id="recipient" name="recipient" required
                  value="<?= set_value('recipient', $user->username ?? '') ?>" placeholder="Contoh: Rahmat Mulia"
                  class="w-full pl-5 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
              </div>
              <?= form_error('recipient', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
            </div>

            <div>
              <label for="phone"
                class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Nomor WhatsApp /
                HP</label>
              <div class="relative group">
                <input type="tel" id="phone" name="phone" required value="<?= set_value('phone') ?>"
                  placeholder="Contoh: 08123xxxxxx"
                  class="w-full pl-5 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
              </div>
              <?= form_error('phone', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
            </div>

            <div class="pt-4">
              <label
                class="flex items-center gap-4 p-4 border-2 border-stone-100 bg-stone-50 hover:border-orange-300 rounded-2xl cursor-pointer transition-all group">
                <div class="flex h-6 items-center">
                  <input id="is_primary_checkbox" name="is_primary_checkbox" type="checkbox" value="1"
                    <?= set_value('is_primary_checkbox') == 1 ? 'checked' : '' ?>
                    class="h-6 w-6 rounded border-stone-300 text-orange-500 focus:ring-orange-500 cursor-pointer transition-all">
                </div>
                <div>
                  <span
                    class="block text-sm font-bold text-stone-800 group-hover:text-orange-600 transition-colors">Jadikan
                    Alamat Utama</span>
                  <p class="text-xs text-stone-400 font-medium mt-0.5 italic">Alamat ini akan otomatis terpilih pas kamu
                    belanja.</p>
                </div>
              </label>
            </div>
          </div>

          <div class="space-y-6">
            <div class="flex items-center gap-3 border-b border-stone-50 pb-4 mb-2">
              <span class="text-xs font-black text-orange-500 bg-orange-50 px-2 py-1 rounded">02</span>
              <h3 class="text-sm font-bold text-stone-800 uppercase tracking-widest">Dikirim Kemana?</h3>
            </div>

            <div>
              <label for="address_line_1"
                class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Alamat Lengkap &
                Patokan</label>
              <textarea id="address_line_1" name="address_line_1" rows="4" required
                placeholder="Contoh: Jl. Mawar No. 123, Gang Kelinci (Pagar warna hijau depan laundry)..."
                class="w-full px-5 py-4 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-medium leading-relaxed resize-none placeholder-stone-300"><?= set_value('address_line_1') ?></textarea>
              <?= form_error('address_line_1', '<p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
            </div>

            <div class="grid grid-cols-2 gap-6">
              <div>
                <label for="city"
                  class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Kota / Kab</label>
                <input type="text" id="city" name="city" required value="<?= set_value('city') ?>"
                  placeholder="Jakarta Selatan"
                  class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
                <?= form_error('city', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
              </div>
              <div>
                <label for="postal_code"
                  class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Kode Pos</label>
                <input type="text" id="postal_code" name="postal_code" required value="<?= set_value('postal_code') ?>"
                  placeholder="12345"
                  class="w-full px-5 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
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
            class="inline-flex items-center justify-center px-10 py-3.5 border-transparent text-sm font-bold rounded-2xl text-white bg-stone-800 hover:bg-orange-600 transition-all shadow-lg shadow-stone-300 hover:shadow-orange-200 hover:-translate-y-1 active:scale-95">
            <i data-lucide="plus-circle" class="w-5 h-5 mr-2"></i>
            Simpan Alamat Baru
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
// Init Lucide Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>