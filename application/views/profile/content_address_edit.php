<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 font-sans min-h-[70vh]">

    <!-- HEADER -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Alamat Pengiriman</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui detail lokasi untuk memastikan paket sampai dengan tepat.</p>
      </div>

      <a href="<?= base_url('profile/address') ?>"
        class="group inline-flex items-center text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
        <div
          class="mr-2 p-1.5 rounded-lg bg-white border border-slate-200 shadow-sm group-hover:border-indigo-200 group-hover:bg-indigo-50 transition-all">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </div>
        Kembali ke Daftar
      </a>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if ($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
      <?= $this->session->flashdata('message'); ?>
    </div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

      <!-- Validasi Data Exist -->
      <?php if (!isset($address) || empty($address)): ?>
      <div class="p-10 text-center flex flex-col items-center justify-center">
        <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mb-4">
          <i data-lucide="file-warning" class="w-8 h-8 text-red-500"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Data Tidak Ditemukan</h3>
        <p class="text-slate-500 mt-1 mb-6 max-w-md">Maaf, data alamat yang ingin Anda edit tidak ditemukan atau telah
          dihapus.</p>
        <a href="<?= base_url('profile/address') ?>"
          class="px-6 py-2 bg-slate-900 text-white rounded-xl font-medium hover:bg-slate-800 transition">
          Kembali ke Daftar
        </a>
      </div>
      <?php else: ?>

      <!-- Form Header Visual -->
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
        <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
          <i data-lucide="pencil" class="w-5 h-5"></i>
        </div>
        <h2 class="font-bold text-slate-800">Perbarui Data</h2>
      </div>

      <form action="<?= base_url('profile/address_update/' . $address->id) ?>" method="post" class="p-6 md:p-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

          <!-- KOLOM KIRI: Data Penerima -->
          <div class="space-y-6">
            <div class="border-b border-slate-100 pb-2 mb-4">
              <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="user" class="w-4 h-4 text-indigo-500"></i> Kontak Penerima
              </h3>
            </div>

            <!-- Nama Penerima -->
            <div>
              <label for="recipient" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
              <div class="relative">
                <input type="text" id="recipient" name="recipient" required
                  value="<?= set_value('recipient', $address->recipient) ?>"
                  class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
                <div class="absolute left-0 top-0 mt-3.5 ml-3.5 text-slate-400 pointer-events-none">
                  <i data-lucide="smile" class="w-5 h-5"></i>
                </div>
              </div>
              <?= form_error('recipient', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
            </div>

            <!-- No Telepon -->
            <div>
              <label for="phone" class="block text-sm font-bold text-slate-700 mb-2">Nomor WhatsApp / Telepon</label>
              <div class="relative">
                <input type="tel" id="phone" name="phone" required value="<?= set_value('phone', $address->phone) ?>"
                  class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
                <div class="absolute left-0 top-0 mt-3.5 ml-3.5 text-slate-400 pointer-events-none">
                  <i data-lucide="phone" class="w-5 h-5"></i>
                </div>
              </div>
              <?= form_error('phone', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
            </div>

            <!-- Checkbox Primary -->
            <div class="pt-2">
              <label
                class="flex items-start gap-3 p-4 border <?= $address->is_primary ? 'border-indigo-200 bg-indigo-50/50' : 'border-slate-200 bg-white' ?> rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                <div class="flex h-6 items-center">
                  <input id="is_primary" name="is_primary" type="checkbox" value="1"
                    <?= set_value('is_primary', $address->is_primary) == 1 ? 'checked' : '' ?>
                    class="h-5 w-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600 transition duration-150 ease-in-out">
                </div>
                <div>
                  <span class="block text-sm font-bold text-indigo-900">Alamat Utama</span>
                  <?php if ($address->is_primary == 1): ?>
                  <span class="block text-xs text-indigo-600/80 mt-0.5 font-medium">
                    <i data-lucide="info" class="inline w-3 h-3 mr-0.5"></i>
                    Status ini tidak bisa dinonaktifkan secara manual (Set alamat lain sebagai utama untuk mengganti).
                  </span>
                  <?php else: ?>
                  <span class="block text-xs text-slate-500 mt-0.5">Jadikan ini sebagai alamat default saat
                    checkout.</span>
                  <?php endif; ?>
                </div>
              </label>
            </div>
          </div>

          <!-- KOLOM KANAN: Detail Lokasi -->
          <div class="space-y-6">
            <div class="border-b border-slate-100 pb-2 mb-4">
              <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="map" class="w-4 h-4 text-indigo-500"></i> Detail Lokasi
              </h3>
            </div>

            <!-- Alamat Lengkap -->
            <div>
              <label for="address_line_1" class="block text-sm font-bold text-slate-700 mb-2">Alamat Lengkap</label>
              <textarea id="address_line_1" name="address_line_1" rows="4" required
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 leading-relaxed placeholder-slate-400"><?= set_value('address_line_1', $address->address_line_1) ?></textarea>
              <?= form_error('address_line_1', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
            </div>

            <!-- Kota & Kode Pos -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="city" class="block text-sm font-bold text-slate-700 mb-2">Kota / Kab</label>
                <input type="text" id="city" name="city" required value="<?= set_value('city', $address->city) ?>"
                  class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
                <?= form_error('city', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
              </div>
              <div>
                <label for="postal_code" class="block text-sm font-bold text-slate-700 mb-2">Kode Pos</label>
                <input type="text" id="postal_code" name="postal_code" required
                  value="<?= set_value('postal_code', $address->postal_code) ?>"
                  class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
                <?= form_error('postal_code', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
              </div>
            </div>
          </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="mt-10 pt-6 border-t border-slate-100 flex justify-end gap-4">
          <a href="<?= base_url('profile/address') ?>"
            class="inline-flex items-center px-6 py-3 border border-slate-200 text-sm font-bold rounded-xl text-slate-600 bg-white hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm">
            Batal
          </a>
          <button type="submit"
            class="inline-flex items-center px-8 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Update Alamat
          </button>
        </div>

      </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>