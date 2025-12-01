<footer class="bg-slate-950 text-slate-300 border-t border-slate-900 relative overflow-hidden">

  <div
    class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent opacity-50">
  </div>
  <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-900/20 rounded-full blur-[80px] pointer-events-none"></div>

  <div class="max-w-7xl mx-auto pt-16 pb-8 px-6 lg:px-8 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16">

      <div class="space-y-6">
        <div class="flex items-center gap-3">
          <div class="bg-indigo-600 p-2 rounded-lg text-white shadow-lg shadow-indigo-900/50">
            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
          </div>
          <span class="text-2xl font-extrabold text-white tracking-tight">
            <?= $settings->store_name ?? 'TokoMVP' ?><span class="text-indigo-500">.</span>
          </span>
        </div>
        <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
          <?= $settings->tagline ?? 'Platform e-commerce terpercaya untuk mendukung UMKM Indonesia. Belanja aman, nyaman, dan transparan.' ?>
        </p>
      </div>

      <div>
        <h3 class="text-sm font-bold text-white tracking-wider uppercase mb-6 relative inline-block">
          Menu Pintar
          <span class="absolute -bottom-2 left-0 w-8 h-0.5 bg-indigo-500 rounded-full"></span>
        </h3>
        <ul class="space-y-4">
          <li>
            <a href="<?= base_url() ?>"
              class="group flex items-center gap-2 text-slate-400 hover:text-white transition-all duration-300 hover:pl-2">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
              Beranda
            </a>
          </li>
          <li>
            <a href="<?= base_url('search') ?>"
              class="group flex items-center gap-2 text-slate-400 hover:text-white transition-all duration-300 hover:pl-2">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
              Katalog Produk
            </a>
          </li>
          <li>
            <a href="<?= base_url('cart') ?>"
              class="group flex items-center gap-2 text-slate-400 hover:text-white transition-all duration-300 hover:pl-2">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
              Keranjang Belanja
            </a>
          </li>
          <li>
            <a href="<?= base_url('trace') ?>"
              class="group flex items-center gap-2 text-slate-400 hover:text-white transition-all duration-300 hover:pl-2">
              <i data-lucide="chevron-right"
                class="w-4 h-4 text-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
              Lacak Pesanan
            </a>
          </li>
        </ul>
      </div>

      <div>
        <h3 class="text-sm font-bold text-white tracking-wider uppercase mb-6 relative inline-block">
          Butuh Bantuan?
          <span class="absolute -bottom-2 left-0 w-8 h-0.5 bg-indigo-500 rounded-full"></span>
        </h3>
        <ul class="space-y-5">
          <li class="flex items-start gap-4 text-slate-400 text-sm group">
            <div
              class="p-2 rounded-full bg-slate-900 border border-slate-800 group-hover:border-indigo-500/50 group-hover:bg-indigo-500/10 transition-colors">
              <i data-lucide="map-pin" class="w-5 h-5 text-indigo-400"></i>
            </div>
            <span class="mt-1 leading-relaxed"><?= nl2br($settings->contact_address) ?? 'Alamat belum diatur.' ?></span>
          </li>

          <li class="flex items-center gap-4 text-slate-400 text-sm group">
            <div
              class="p-2 rounded-full bg-slate-900 border border-slate-800 group-hover:border-indigo-500/50 group-hover:bg-indigo-500/10 transition-colors">
              <i data-lucide="mail" class="w-5 h-5 text-indigo-400"></i>
            </div>
            <span
              class="group-hover:text-white transition-colors"><?= $settings->contact_email ?? 'email@kontak.com' ?></span>
          </li>

          <li class="flex items-center gap-4 text-slate-400 text-sm group">
            <div
              class="p-2 rounded-full bg-slate-900 border border-slate-800 group-hover:border-indigo-500/50 group-hover:bg-indigo-500/10 transition-colors">
              <i data-lucide="phone" class="w-5 h-5 text-indigo-400"></i>
            </div>
            <span
              class="group-hover:text-white transition-colors"><?= $settings->contact_phone ?? '+62 xxxx xxxx' ?></span>
          </li>
        </ul>
      </div>

    </div>

    <div class="mt-16 border-t border-slate-900/80 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
      <p class="text-xs text-slate-500 text-center md:text-left font-medium">
        &copy; <?= date('Y') ?> <strong class="text-slate-300"><?= $settings->store_name ?? 'TokoMVP' ?></strong>.
        Designed with ❤️ for Local Business.
      </p>

      <div class="flex space-x-4">
        <a href="https://instagram.com" target="_blank"
          class="p-2 rounded-full bg-slate-900 text-slate-400 hover:bg-indigo-600 hover:text-white hover:-translate-y-1 transition-all duration-300 shadow-sm">
          <i data-lucide="instagram" class="w-4 h-4"></i>
        </a>
        <a href="https://facebook.com" target="_blank"
          class="p-2 rounded-full bg-slate-900 text-slate-400 hover:bg-blue-600 hover:text-white hover:-translate-y-1 transition-all duration-300 shadow-sm">
          <i data-lucide="facebook" class="w-4 h-4"></i>
        </a>
        <a href="https://twitter.com" target="_blank"
          class="p-2 rounded-full bg-slate-900 text-slate-400 hover:bg-sky-500 hover:text-white hover:-translate-y-1 transition-all duration-300 shadow-sm">
          <i data-lucide="twitter" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </div>
</footer>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>

</body>

</html>