<footer class="bg-neutral-900 text-neutral-300 border-t border-primary-900/50 relative overflow-hidden mt-auto">

  <div
    class="absolute top-0 left-1/4 -translate-x-1/2 w-[600px] h-[600px] bg-primary-600/10 rounded-full blur-[120px] pointer-events-none">
  </div>
  <div
    class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-yellow-600/5 rounded-full blur-[100px] pointer-events-none">
  </div>

  <div class="max-w-7xl mx-auto pt-16 pb-10 px-6 lg:px-8 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">

      <div class="space-y-6 lg:col-span-1">
        <div class="flex items-center gap-3">
          <div
            class="bg-gradient-to-br from-primary-500 to-primary-700 p-2.5 rounded-xl text-white shadow-lg shadow-primary-900/50 border border-primary-400/20 transform rotate-3">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z" fill="#FDBF71" fill-opacity="0.2" stroke="none" />
              <path d="M7 6c.5-1 2.5-1 4 0 2.5 1.5 4 1 5-.5" />
              <path d="M15.5 12c.5-1 2.5-1 4 0" />
              <path d="M5.5 14c.5-1 2.5-1 4 0" />
              <circle cx="12" cy="12" r="9" />
            </svg>
          </div>
          <span class="font-display text-2xl font-black text-neutral-50 tracking-tight">
            <?= $settings->store_name ?? 'Keripik' ?><span class="text-primary-500">.</span>
          </span>
        </div>

        <p class="text-neutral-400 text-sm leading-relaxed font-medium">
          <?= $settings->tagline ?? 'Renyah di setiap gigitan, gurih di setiap momen. Oleh-oleh khas nusantara pilihan keluarga.' ?>
        </p>

        <div
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-neutral-800/80 border border-neutral-700 backdrop-blur-sm group hover:border-green-500/50 transition-colors cursor-default">
          <span class="relative flex h-2.5 w-2.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
          </span>
          <span
            class="text-xs font-bold text-neutral-300 uppercase tracking-wide group-hover:text-green-400 transition-colors">Order
            Sekarang</span>
        </div>
      </div>

      <div>
        <h3 class="font-display text-base font-bold text-white mb-6 flex items-center gap-2">
          Jelajahi
          <span class="block w-8 h-1 bg-primary-500 rounded-full"></span>
        </h3>
        <ul class="space-y-3">
          <li>
            <a href="<?= base_url() ?>"
              class="group flex items-center gap-2 text-neutral-400 hover:text-primary-400 transition-all duration-300">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-neutral-600 group-hover:text-primary-500 transition-colors"></i>
              Beranda
            </a>
          </li>
          <li>
            <a href="<?= base_url('search') ?>"
              class="group flex items-center gap-2 text-neutral-400 hover:text-primary-400 transition-all duration-300">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-neutral-600 group-hover:text-primary-500 transition-colors"></i>
              Varian Rasa
            </a>
          </li>
          <li>
            <a href="<?= base_url('home/promo') ?>"
              class="group flex items-center gap-2 text-neutral-400 hover:text-primary-400 transition-all duration-300">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-neutral-600 group-hover:text-primary-500 transition-colors"></i>
              Promo Spesial
            </a>
          </li>
          <li>
            <a href="<?= base_url('trace') ?>"
              class="group flex items-center gap-2 text-neutral-400 hover:text-primary-400 transition-all duration-300">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-neutral-600 group-hover:text-primary-500 transition-colors"></i>
              Lacak Paket
            </a>
          </li>
        </ul>
      </div>

      <div class="lg:col-span-2">
        <h3 class="font-display text-base font-bold text-white mb-6 flex items-center gap-2">
          Pusat Bantuan & Lokasi
          <span class="block w-8 h-1 bg-primary-500 rounded-full"></span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

          <ul class="space-y-4">
            <li class="flex items-start gap-4 group">
              <div
                class="mt-1 p-2 rounded-lg bg-neutral-800 text-primary-500 group-hover:bg-primary-600 group-hover:text-white transition-all duration-300 shrink-0 ring-1 ring-white/10">
                <i data-lucide="map-pin" class="w-4 h-4"></i>
              </div>
              <span class="text-sm text-neutral-400 leading-relaxed group-hover:text-neutral-200 transition-colors">
                <?= nl2br($settings->contact_address ?? 'Jl. Singkong Makmur No. 88, Jawa Barat, Indonesia') ?>
              </span>
            </li>
            <li class="flex items-center gap-4 group">
              <div
                class="p-2 rounded-lg bg-neutral-800 text-primary-500 group-hover:bg-primary-600 group-hover:text-white transition-all duration-300 shrink-0 ring-1 ring-white/10">
                <i data-lucide="phone" class="w-4 h-4"></i>
              </div>
              <span
                class="text-sm text-neutral-400 font-bold group-hover:text-neutral-200 transition-colors tracking-wide">
                <?= $settings->contact_phone ?? '+62 812-3456-7890' ?>
              </span>
            </li>
            <li class="flex items-center gap-4 group">
              <div
                class="p-2 rounded-lg bg-neutral-800 text-primary-500 group-hover:bg-primary-600 group-hover:text-white transition-all duration-300 shrink-0 ring-1 ring-white/10">
                <i data-lucide="mail" class="w-4 h-4"></i>
              </div>
              <span class="text-sm text-neutral-400 group-hover:text-neutral-200 transition-colors">
                <?= $settings->contact_email ?? 'admin@keripikstore.com' ?>
              </span>
            </li>
          </ul>

          <div
            class="bg-neutral-800/40 p-5 rounded-2xl border border-neutral-700/50 flex flex-col items-center justify-center text-center hover:border-primary-500/50 hover:bg-neutral-800/80 transition-all duration-300 group cursor-pointer relative overflow-hidden backdrop-blur-sm">
            <div
              class="absolute inset-0 bg-gradient-to-br from-primary-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            </div>

            <div
              class="w-10 h-10 bg-neutral-700 rounded-full flex items-center justify-center mb-3 group-hover:bg-primary-500 group-hover:text-white transition-all duration-300 text-neutral-400 relative z-10">
              <i data-lucide="map" class="w-5 h-5"></i>
            </div>
            <p class="text-xs text-neutral-400 mb-1 relative z-10 group-hover:text-neutral-300">Mau ambil langsung?</p>
            <a href="https://maps.google.com" target="_blank"
              class="text-sm font-bold text-primary-400 group-hover:text-primary-300 underline decoration-primary-500/30 underline-offset-4 relative z-10">
              Lihat di Google Maps
            </a>
          </div>

        </div>
      </div>

    </div>

    <div class="mt-16 pt-8 border-t border-neutral-800 flex flex-col md:flex-row justify-between items-center gap-6">

      <p class="text-xs text-neutral-500 font-medium text-center md:text-left">
        © <?= date('Y') ?> <strong class="text-neutral-200"><?= $settings->store_name ?? 'Keripik Store' ?></strong>.
        <span class="hidden sm:inline px-1 text-neutral-700">|</span>
        <span class="block sm:inline mt-1 sm:mt-0">
          Dibuat dengan <span class="text-primary-500 animate-pulse">❤</span> dan Singkong Terbaik.
        </span>
      </p>

      <div class="flex items-center gap-3">
        <a href="#"
          class="w-9 h-9 rounded-full bg-neutral-800 border border-neutral-700 flex items-center justify-center text-neutral-400 hover:bg-gradient-to-br hover:from-purple-600 hover:to-pink-500 hover:border-transparent hover:text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
          <i data-lucide="instagram" class="w-4 h-4"></i>
        </a>
        <a href="#"
          class="w-9 h-9 rounded-full bg-neutral-800 border border-neutral-700 flex items-center justify-center text-neutral-400 hover:bg-blue-600 hover:border-transparent hover:text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
          <i data-lucide="facebook" class="w-4 h-4"></i>
        </a>
        <a href="#"
          class="w-9 h-9 rounded-full bg-neutral-800 border border-neutral-700 flex items-center justify-center text-neutral-400 hover:bg-green-500 hover:border-transparent hover:text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
          <i data-lucide="message-circle" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </div>
</footer>

<script>
// Pastikan Lucide di-load
document.addEventListener("DOMContentLoaded", function() {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});
</script>

</body>

</html>