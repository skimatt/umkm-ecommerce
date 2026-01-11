<div class="bg-stone-50 min-h-screen font-sans pb-24">
  <div class="max-w-full mx-auto">

    <div class="mb-8">
      <h1 class="font-display text-3xl font-bold text-stone-800 tracking-tight flex items-center gap-3">
        <div class="p-2.5 bg-stone-900 rounded-xl text-white shadow-lg">
          <i data-lucide="settings-2" class="w-6 h-6"></i>
        </div>
        Konfigurasi Warung
      </h1>
      <p class="text-stone-500 mt-2 ml-1 max-w-2xl font-medium text-sm">
        Atur identitas, tampilan depan, kontak, dan rekening bank warung kamu di sini.
      </p>
    </div>

    <?php if ($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-100 text-green-700 font-bold flex items-center gap-3 shadow-sm animate-fade-in">
      <div class="p-1 bg-white rounded-full"><i data-lucide="check" class="w-4 h-4"></i></div>
      <?= $this->session->flashdata('message'); ?>
    </div>
    <?php endif; ?>

    <?php echo form_open_multipart('settings', ['class' => 'space-y-8']); ?>

    <div class="bg-white rounded-[2rem] shadow-sm border border-stone-100 overflow-hidden">
      <div class="px-8 py-5 border-b border-stone-100 bg-stone-50/30 flex items-center gap-2">
        <div class="p-2 bg-orange-100 rounded-lg text-orange-600"><i data-lucide="store" class="w-5 h-5"></i></div>
        <h2 class="font-bold text-stone-800 text-lg">Identitas & Banner Depan</h2>
      </div>

      <div class="p-8 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Nama
              Warung</label>
            <input type="text" name="store_name" value="<?= set_value('store_name', $settings->store_name) ?>"
              class="w-full px-5 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
            <?= form_error('store_name', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>') ?>
          </div>
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Slogan /
              Tagline</label>
            <input type="text" name="tagline" value="<?= set_value('tagline', $settings->tagline) ?>"
              class="w-full px-5 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-medium placeholder-stone-300">
            <?= form_error('tagline', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>') ?>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Teks Banner
              Baris 1 (Hitam)</label>
            <input type="text" name="hero_heading_1"
              value="<?= set_value('hero_heading_1', $settings->hero_heading_1) ?>"
              class="w-full px-5 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-900 font-display font-bold">
          </div>
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Teks Banner
              Baris 2 (Oranye)</label>
            <input type="text" name="hero_heading_2"
              value="<?= set_value('hero_heading_2', $settings->hero_heading_2) ?>"
              class="w-full px-5 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-orange-600 font-display font-bold">
          </div>
        </div>

        <div class="pt-6 border-t border-dashed border-stone-100">
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-4 ml-1">Foto Banner
            Utama</label>
          <div class="flex flex-col md:flex-row gap-6 items-start">
            <div
              class="w-full md:w-1/3 aspect-video bg-stone-100 rounded-2xl overflow-hidden border-2 border-white shadow-md relative group">
              <img src="<?= base_url('uploads/banners/' . $settings->hero_image) ?>"
                class="w-full h-full object-cover transition-transform group-hover:scale-105"
                onerror="this.src='https://placehold.co/600x400/f5f5f4/d6d3d1?text=No+Image'">
              <div
                class="absolute bottom-2 right-2 bg-black/60 backdrop-blur px-3 py-1 rounded-lg text-white text-[10px] font-bold uppercase tracking-wider">
                Preview Aktif
              </div>
            </div>

            <div class="flex-1 w-full">
              <div
                class="relative w-full aspect-[4/1] md:aspect-auto md:h-full rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 hover:bg-white hover:border-orange-400 transition-all flex flex-col items-center justify-center text-center p-6 group cursor-pointer">
                <div
                  class="p-3 bg-white text-orange-500 rounded-full mb-2 shadow-sm group-hover:scale-110 transition-transform">
                  <i data-lucide="image-plus" class="w-6 h-6"></i>
                </div>
                <p class="text-sm font-bold text-stone-600 group-hover:text-orange-600 transition-colors">Klik untuk
                  ganti banner</p>
                <p class="text-[10px] text-stone-400 mt-1">Disarankan Landscape (1920x1080)</p>
                <input type="file" name="hero_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
              </div>
              <input type="hidden" name="old_hero_image" value="<?= $settings->hero_image ?>">
              <?= form_error('hero_image', '<p class="mt-2 text-xs text-red-500 font-bold">', '</p>') ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-stone-100 overflow-hidden">
      <div class="px-8 py-5 border-b border-stone-100 bg-stone-50/30 flex items-center gap-2">
        <div class="p-2 bg-orange-100 rounded-lg text-orange-600"><i data-lucide="book-open" class="w-5 h-5"></i></div>
        <h2 class="font-bold text-stone-800 text-lg">Cerita Warung (About Us)</h2>
      </div>

      <div class="p-8 space-y-8">
        <div>
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Judul
            Cerita</label>
          <input type="text" name="about_title" value="<?= set_value('about_title', $settings->about_title) ?>"
            class="w-full px-5 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold">
        </div>

        <div>
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Isi
            Cerita</label>
          <textarea name="about_content" rows="6"
            class="w-full px-5 py-4 bg-white border-2 border-stone-100 rounded-[1.5rem] focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-600 leading-relaxed font-medium placeholder-stone-300"><?= set_value('about_content', $settings->about_content) ?></textarea>
        </div>

        <div class="pt-6 border-t border-dashed border-stone-100">
          <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-4 ml-1">Foto Ilustrasi
            Dapur</label>
          <div class="flex flex-col md:flex-row gap-6 items-center bg-stone-50 p-4 rounded-2xl border border-stone-100">
            <div class="w-24 h-24 bg-white rounded-2xl overflow-hidden border-2 border-white shadow-md flex-shrink-0">
              <img src="<?= base_url('uploads/about/' . $settings->about_image) ?>" class="w-full h-full object-cover"
                onerror="this.src='https://placehold.co/200x200?text=IMG'">
            </div>
            <div class="flex-1 w-full">
              <input type="file" name="about_image"
                class="block w-full text-sm font-bold text-stone-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:bg-stone-800 file:text-white hover:file:bg-orange-600 transition-all cursor-pointer bg-white border border-stone-200 rounded-xl p-1">
              <p class="text-[10px] text-stone-400 mt-2 ml-1">Disarankan rasio Portrait (4:5) atau Persegi.</p>
            </div>
            <input type="hidden" name="old_about_image" value="<?= $settings->about_image ?>">
          </div>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-stone-100 overflow-hidden">
      <div class="px-8 py-5 border-b border-stone-100 bg-stone-50/30 flex items-center gap-2">
        <div class="p-2 bg-orange-100 rounded-lg text-orange-600"><i data-lucide="phone" class="w-5 h-5"></i></div>
        <h2 class="font-bold text-stone-800 text-lg">Kontak & Pembayaran</h2>
      </div>

      <div class="p-8 space-y-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">No.
              WhatsApp</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i data-lucide="message-circle" class="h-4 w-4 text-green-500"></i>
              </div>
              <input type="text" name="contact_phone"
                value="<?= set_value('contact_phone', $settings->contact_phone) ?>"
                class="w-full pl-11 pr-4 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
            </div>
          </div>
          <div>
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i data-lucide="at-sign" class="h-4 w-4 text-stone-400"></i>
              </div>
              <input type="email" name="contact_email"
                value="<?= set_value('contact_email', $settings->contact_email) ?>"
                class="w-full pl-11 pr-4 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-800 font-bold placeholder-stone-300">
            </div>
          </div>
          <div class="md:col-span-2">
            <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 ml-1">Alamat
              Fisik</label>
            <textarea name="contact_address" rows="3"
              class="w-full px-5 py-4 bg-white border-2 border-stone-100 rounded-[1.5rem] focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all outline-none text-stone-600 font-medium leading-relaxed"><?= set_value('contact_address', $settings->contact_address) ?></textarea>
          </div>
        </div>

        <div class="border-t border-dashed border-stone-200"></div>

        <div>
          <h3 class="text-sm font-bold text-stone-900 uppercase tracking-widest mb-4 flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4 text-orange-500"></i> Rekening Utama
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 bg-stone-50 p-6 rounded-3xl border border-stone-200">
            <div>
              <label class="block text-[10px] font-black text-stone-400 uppercase mb-2">Bank</label>
              <input type="text" name="bank_name" value="<?= set_value('bank_name', $settings->bank_name) ?>"
                placeholder="BCA"
                class="w-full px-4 py-2.5 bg-white border border-stone-200 rounded-xl text-sm font-bold focus:border-orange-500 focus:ring-orange-500 outline-none">
            </div>
            <div>
              <label class="block text-[10px] font-black text-stone-400 uppercase mb-2">No. Rekening</label>
              <input type="text" name="bank_account" value="<?= set_value('bank_account', $settings->bank_account) ?>"
                placeholder="1234567890"
                class="w-full px-4 py-2.5 bg-white border border-stone-200 rounded-xl text-sm font-mono font-bold focus:border-orange-500 focus:ring-orange-500 outline-none">
            </div>
            <div>
              <label class="block text-[10px] font-black text-stone-400 uppercase mb-2">Atas Nama</label>
              <input type="text" name="bank_owner" value="<?= set_value('bank_owner', $settings->bank_owner) ?>"
                placeholder="Pemilik"
                class="w-full px-4 py-2.5 bg-white border border-stone-200 rounded-xl text-sm font-bold focus:border-orange-500 focus:ring-orange-500 outline-none">
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="fixed bottom-6 right-6 z-40">
      <button type="submit"
        class="inline-flex items-center justify-center px-8 py-4 bg-stone-900 text-white font-bold rounded-full hover:bg-orange-600 transition-all shadow-2xl shadow-stone-900/40 hover:shadow-orange-500/50 hover:-translate-y-1 transform backdrop-blur-md group">
        <i data-lucide="save" class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform"></i>
        Simpan Perubahan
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