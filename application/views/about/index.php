<main class="flex-grow bg-[#FFFCF8] font-sans text-neutral-800 selection:bg-primary-100 selection:text-primary-900">

  <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 py-16 relative overflow-hidden">

    <div
      class="absolute top-0 left-10 w-96 h-96 bg-primary-200/30 rounded-full blur-[100px] -z-10 pointer-events-none mix-blend-multiply">
    </div>
    <div
      class="absolute bottom-0 right-10 w-80 h-80 bg-spicy-100/30 rounded-full blur-[80px] -z-10 pointer-events-none mix-blend-multiply">
    </div>

    <div class="text-center mb-20 relative z-10">
      <div
        class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-50 rounded-full border border-primary-100 mb-6 shadow-sm">
        <i data-lucide="sparkles" class="w-4 h-4 text-primary-500"></i>
        <span class="text-[10px] font-black text-primary-600 uppercase tracking-[0.2em]">Warisan Rasa</span>
      </div>

      <h1 class="font-display text-4xl md:text-6xl font-black text-neutral-900 mb-6 leading-tight tracking-tight">
        Kisah Di Balik <span class="text-primary-600"><?= $settings->store_name ?? 'Keripik Kami' ?></span>
      </h1>
      <p class="text-lg text-neutral-500 font-medium max-w-2xl mx-auto leading-relaxed">
        Berawal dari dapur sederhana, kami membawa singkong lokal naik kelas dengan bumbu rempah autentik dan kerenyahan
        yang tak tertandingi.
      </p>
    </div>

    <div class="bg-white rounded-[3rem] shadow-card border border-neutral-100 p-6 md:p-12 relative overflow-hidden">

      <div class="absolute -top-6 -right-6 hidden lg:block animate-bounce" style="animation-duration: 4s;">
        <div class="bg-primary-500 text-white p-6 rounded-full shadow-2xl border-8 border-white">
          <i data-lucide="award" class="w-10 h-10"></i>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

        <div class="relative order-1 group">
          <div
            class="absolute -left-4 -top-4 w-full h-full border-4 border-dashed border-primary-200 rounded-[3rem] -z-10 opacity-50 group-hover:rotate-3 transition-transform duration-700">
          </div>

          <div
            class="rounded-[2.5rem] overflow-hidden shadow-2xl aspect-[4/5] relative transform -rotate-1 group-hover:rotate-0 transition-all duration-700 ease-out border-8 border-white">
            <img src="<?= base_url('uploads/about/' . ($settings->about_image ?? 'default_about.jpg')) ?>"
              onerror="this.src='https://images.unsplash.com/photo-1621447509323-5705b2df6f9b?q=80&w=1000&auto=format&fit=crop'"
              alt="Produksi Keripik"
              class="w-full h-full object-cover transform group-hover:scale-110 transition duration-[2s] ease-in-out">

            <div
              class="absolute inset-0 bg-gradient-to-t from-neutral-900/60 via-transparent to-transparent pointer-events-none">
            </div>

            <div
              class="absolute bottom-8 left-8 bg-white/95 backdrop-blur-md px-6 py-3 rounded-2xl shadow-xl flex items-center gap-3 border border-primary-100">
              <div class="bg-primary-100 p-2 rounded-lg text-primary-600">
                <i data-lucide="check-check" class="w-5 h-5"></i>
              </div>
              <p class="font-display font-black text-neutral-900 text-sm tracking-tight">Kualitas Premium UMKM</p>
            </div>
          </div>
        </div>

        <div class="order-2">
          <div
            class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-spicy-50 text-spicy-600 text-[10px] font-black tracking-widest uppercase mb-6 border border-spicy-100 shadow-sm">
            <i data-lucide="flame" class="w-3.5 h-3.5 fill-current"></i> Nilai Kami
          </div>

          <h2 class="font-display text-3xl md:text-5xl font-black text-neutral-900 mb-8 leading-tight tracking-tight">
            <?= $settings->about_title ?? 'Merawat Tradisi, Menciptakan Sensasi.' ?>
          </h2>

          <div class="text-neutral-600 font-medium space-y-6 leading-relaxed text-base md:text-lg opacity-90">
            <?php 
              $content = $settings->about_content ?? "Kami percaya bahwa kualitas tidak bisa dikompromi. Itulah mengapa setiap irisan singkong kami diolah dengan penuh ketelitian.";
              $paragraphs = explode("\n", $content);
              foreach($paragraphs as $p): 
                if(trim($p) != ''):
            ?>
            <p
              class="relative pl-6 before:content-[''] before:absolute before:left-0 before:top-3 before:w-2 before:h-2 before:bg-primary-400 before:rounded-full">
              <?= trim($p) ?></p>
            <?php endif; endforeach; ?>
          </div>

          <div class="mt-12 pt-10 border-t border-neutral-100">
            <h3 class="font-display text-xl font-black text-neutral-900 mb-6 flex items-center gap-3">
              Mari Berjejaring
              <span class="w-16 h-1.5 bg-primary-500 rounded-full"></span>
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings->contact_phone ?? ''); ?>"
                target="_blank"
                class="flex items-center gap-4 p-4 rounded-2xl bg-neutral-50 hover:bg-white hover:shadow-xl hover:shadow-primary-100 transition-all group border border-transparent hover:border-primary-200">
                <div
                  class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center text-neutral-400 group-hover:bg-primary-500 group-hover:text-white transition-all">
                  <i data-lucide="phone" class="w-6 h-6"></i>
                </div>
                <div>
                  <p class="text-[10px] text-neutral-400 font-black uppercase tracking-widest">WhatsApp</p>
                  <span
                    class="font-black text-sm text-neutral-800"><?= $settings->contact_phone ?? '+62 812 3456 7890' ?></span>
                </div>
              </a>

              <div class="flex items-center gap-4 p-4 rounded-2xl bg-neutral-50 group border border-transparent">
                <div
                  class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center text-neutral-400 group-hover:bg-primary-500 group-hover:text-white transition-all">
                  <i data-lucide="mail" class="w-6 h-6"></i>
                </div>
                <div>
                  <p class="text-[10px] text-neutral-400 font-black uppercase tracking-widest">Email Resmi</p>
                  <span
                    class="font-black text-sm text-neutral-800"><?= $settings->contact_email ?? 'admin@keripik.com' ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="mt-24 text-center relative z-10">
      <div
        class="bg-neutral-900 rounded-[3rem] p-10 md:p-16 max-w-5xl mx-auto shadow-2xl relative overflow-hidden group">

        <div
          class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/food.png')] group-hover:scale-110 transition-transform duration-[10s]">
        </div>

        <div class="absolute -top-24 -left-24 w-64 h-64 bg-primary-600/20 rounded-full blur-[80px]"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-spicy-600/20 rounded-full blur-[80px]"></div>

        <h2 class="font-display text-3xl md:text-5xl font-black text-white mb-6 relative z-10 tracking-tight">
          Ingin Menjadi <span class="text-primary-400">Reseller?</span>
        </h2>
        <p class="text-neutral-400 font-medium mb-10 max-w-xl mx-auto relative z-10 text-lg leading-relaxed">
          Dapatkan harga khusus grosir dan dukungan pemasaran langsung dari tim kami. Mari sukses bersama brand lokal
          terbaik!
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center relative z-10">
          <a href="<?= base_url('auth/register') ?>"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-5 bg-primary-600 text-white text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-primary-700 hover:shadow-2xl hover:shadow-primary-500/30 transition-all hover:-translate-y-1">
            <i data-lucide="user-plus" class="w-5 h-5"></i>
            Daftar Sekarang
          </a>
          <a href="<?= base_url('search') ?>"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-5 bg-white/10 text-white text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-white/20 transition-all border border-white/10 backdrop-blur-sm">
            Lihat Katalog
          </a>
        </div>
      </div>
    </div>

  </div>
</main>

<script>
// Pastikan Lucide diinisialisasi
document.addEventListener("DOMContentLoaded", function() {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});
</script>