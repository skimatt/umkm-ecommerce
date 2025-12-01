<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 min-h-[70vh]">


    <!-- HEADER -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
        <div class="p-2 bg-indigo-600 rounded-lg text-white shadow-lg shadow-indigo-500/30">
          <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
        </div>
        Pengaturan Tampilan
      </h1>
      <p class="text-slate-500 mt-2 ml-1 max-w-2xl">
        Sesuaikan identitas toko, banner halaman depan, informasi kontak, dan metode pembayaran.
      </p>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if ($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
      <?= $this->session->flashdata('message'); ?>
    </div>
    <?php endif; ?>

    <?php echo form_open_multipart('settings', ['class' => 'space-y-8']); ?>

    <!-- CARD 1: IDENTITAS & HERO -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
        <i data-lucide="store" class="w-5 h-5 text-indigo-500"></i>
        <h2 class="font-bold text-slate-800">Identitas Toko & Hero Banner</h2>
      </div>

      <div class="p-6 md:p-8 space-y-6">
        <!-- Nama & Tagline -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Toko</label>
            <input type="text" name="store_name" value="<?= set_value('store_name', $settings->store_name) ?>"
              class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 placeholder-slate-400">
            <?= form_error('store_name', '<p class="mt-1 text-xs text-red-500">', '</p>') ?>
          </div>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Tagline / Slogan</label>
            <input type="text" name="tagline" value="<?= set_value('tagline', $settings->tagline) ?>"
              class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 placeholder-slate-400">
            <?= form_error('tagline', '<p class="mt-1 text-xs text-red-500">', '</p>') ?>
          </div>
        </div>

        <!-- Hero Headings -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Heading Baris 1 (Hitam)</label>
            <input type="text" name="hero_heading_1"
              value="<?= set_value('hero_heading_1', $settings->hero_heading_1) ?>"
              class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-bold">
          </div>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Heading Baris 2 (Warna Utama)</label>
            <input type="text" name="hero_heading_2"
              value="<?= set_value('hero_heading_2', $settings->hero_heading_2) ?>"
              class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-indigo-600 font-bold">
          </div>
        </div>

        <!-- Hero Image Upload -->
        <div class="pt-4 border-t border-slate-100">
          <label class="block text-sm font-bold text-slate-700 mb-4">Gambar Hero Banner</label>
          <div class="flex flex-col md:flex-row gap-6 items-start">
            <!-- Preview -->
            <div
              class="w-full md:w-1/3 aspect-video bg-slate-100 rounded-xl overflow-hidden border border-slate-200 relative group">
              <img src="<?= base_url('uploads/banners/' . $settings->hero_image) ?>" class="w-full h-full object-cover"
                onerror="this.src='https://placehold.co/600x400/f1f5f9/94a3b8?text=No+Image'">
              <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-[10px] px-2 py-1 text-center">
                Preview Saat Ini
              </div>
            </div>

            <!-- Input -->
            <div class="flex-1">
              <div
                class="relative border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-slate-50 transition-colors">
                <i data-lucide="image-plus" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                <p class="text-sm text-slate-600 mb-1">Klik untuk ganti gambar</p>
                <p class="text-xs text-slate-400">Format JPG/PNG, Max 5MB</p>
                <input type="file" name="hero_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
              </div>
              <input type="hidden" name="old_hero_image" value="<?= $settings->hero_image ?>">
              <?= form_error('hero_image', '<p class="mt-1 text-xs text-red-500">', '</p>') ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 2: ABOUT US -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
        <i data-lucide="info" class="w-5 h-5 text-indigo-500"></i>
        <h2 class="font-bold text-slate-800">Konten "Tentang Kami"</h2>
      </div>

      <div class="p-6 md:p-8 space-y-6">
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">Judul Bagian</label>
          <input type="text" name="about_title" value="<?= set_value('about_title', $settings->about_title) ?>"
            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800">
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Lengkap</label>
          <textarea name="about_content" rows="5"
            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-600 leading-relaxed"><?= set_value('about_content', $settings->about_content) ?></textarea>
        </div>

        <!-- About Image Upload -->
        <div class="pt-4 border-t border-slate-100">
          <label class="block text-sm font-bold text-slate-700 mb-4">Gambar Ilustrasi About</label>
          <div class="flex flex-col md:flex-row gap-6 items-center">
            <div class="w-24 h-24 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex-shrink-0">
              <img src="<?= base_url('uploads/about/' . $settings->about_image) ?>" class="w-full h-full object-cover"
                onerror="this.src='https://placehold.co/200x200?text=IMG'">
            </div>
            <div class="flex-1 w-full">
              <input type="file" name="about_image"
                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all cursor-pointer border border-slate-200 rounded-xl bg-white">
              <p class="text-xs text-slate-400 mt-2">Disarankan gambar rasio 4:3 atau persegi.</p>
            </div>
            <input type="hidden" name="old_about_image" value="<?= $settings->about_image ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 3: KONTAK & PEMBAYARAN -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
        <i data-lucide="contact" class="w-5 h-5 text-indigo-500"></i>
        <h2 class="font-bold text-slate-800">Kontak & Pembayaran</h2>
      </div>

      <div class="p-6 md:p-8 space-y-8">

        <!-- Kontak -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">WhatsApp / Telepon</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="phone" class="h-4 w-4 text-slate-400"></i>
              </div>
              <input type="text" name="contact_phone"
                value="<?= set_value('contact_phone', $settings->contact_phone) ?>"
                class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800">
            </div>
          </div>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Email Resmi</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="mail" class="h-4 w-4 text-slate-400"></i>
              </div>
              <input type="email" name="contact_email"
                value="<?= set_value('contact_email', $settings->contact_email) ?>"
                class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800">
            </div>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Fisik</label>
            <textarea name="contact_address" rows="2"
              class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-600"><?= set_value('contact_address', $settings->contact_address) ?></textarea>
          </div>
        </div>

        <div class="border-t border-slate-100 my-4"></div>

        <!-- Bank -->
        <div>
          <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4 text-indigo-500"></i> Rekening Bank Utama
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 bg-slate-50 p-5 rounded-xl border border-slate-200">
            <div>
              <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Bank</label>
              <input type="text" name="bank_name" value="<?= set_value('bank_name', $settings->bank_name) ?>"
                placeholder="Contoh: BCA"
                class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500 outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nomor Rekening</label>
              <input type="text" name="bank_account" value="<?= set_value('bank_account', $settings->bank_account) ?>"
                placeholder="1234567890"
                class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm font-mono focus:border-indigo-500 focus:ring-indigo-500 outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Atas Nama</label>
              <input type="text" name="bank_owner" value="<?= set_value('bank_owner', $settings->bank_owner) ?>"
                placeholder="Nama Pemilik"
                class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500 outline-none">
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- FOOTER ACTION -->
    <div class="sticky bottom-6 z-10 flex justify-end">
      <button type="submit"
        class="inline-flex items-center justify-center px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-indigo-600 transition-all shadow-2xl shadow-slate-900/30 hover:shadow-indigo-500/40 hover:-translate-y-1 transform backdrop-blur-md">
        <i data-lucide="save" class="w-5 h-5 mr-2"></i>
        Simpan Semua Perubahan
      </button>
    </div>

    <?php echo form_close(); ?>

  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>