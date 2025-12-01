<main class="flex-grow">
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Tentang Kami</h1>
        <p class="text-lg text-gray-600">Mengenal Visi, Misi, dan Komitmen kami.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 bg-white p-8 rounded-2xl shadow-xl border border-gray-100">

        <!-- Gambar About Us -->
        <div class="relative order-1">
          <div class="rounded-2xl overflow-hidden shadow-2xl shadow-brand-100/70 border border-gray-200">
            <img src="<?= base_url('uploads/about/' . ($settings->about_image ?? 'default_about.jpg')) ?>"
              onerror="this.src='https://placehold.co/700x500/94a3b8/ffffff?text=Our+Team'" alt="About Us Image"
              class="w-full h-auto object-cover transform hover:scale-[1.03] transition duration-500 ease-in-out">
          </div>
        </div>

        <!-- Konten About Us (Dynamic) -->
        <div class="order-2 lg:p-4">
          <span
            class="inline-block py-1 px-3 rounded-full bg-brand-50 text-brand-600 text-xs font-semibold tracking-wide mb-3 border border-brand-100">
            Komitmen Kami
          </span>
          <h2 class="text-3xl font-bold text-gray-900 mb-6">
            <?= $settings->about_title ?>
          </h2>
          <div class="text-base text-gray-600 space-y-4 leading-relaxed">
            <?php 
                        // Konten yang disimpan Admin dengan baris baru akan dipecah menjadi paragraf
                        $paragraphs = explode("\n", $settings->about_content);
                        foreach($paragraphs as $p): ?>
            <p><?= trim($p) ?></p>
            <?php endforeach; ?>
          </div>

          <div class="mt-8 pt-6 border-t border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-3">Kontak Cepat</h3>
            <div class="flex items-center gap-4 text-sm text-gray-700">
              <i data-lucide="phone" class="w-5 h-5 text-brand-600"></i> <?= $settings->contact_phone ?>
            </div>
          </div>
        </div>

      </div>

      <!-- Fitur Tambahan (Call to Action) -->
      <div class="mt-16 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Ingin bergabung dengan kami?</h2>
        <a href="<?= base_url('auth/register') ?>"
          class="inline-flex items-center gap-2 px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-brand-600 hover:bg-brand-700 transition shadow-lg shadow-brand-500/30">
          Daftar Akun Pelanggan <i data-lucide="user-plus" class="w-5 h-5"></i>
        </a>
      </div>

    </div>
  </section>
</main>