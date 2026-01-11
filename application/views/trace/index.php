<div
  class="bg-[#FFFCF8] min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-sans selection:bg-primary-100 selection:text-primary-900">

  <div class="sm:mx-auto sm:w-full sm:max-w-md relative">
    <div class="absolute -top-10 -left-10 w-32 h-32 bg-primary-100/50 rounded-full blur-3xl pointer-events-none"></div>

    <div
      class="relative mx-auto h-24 w-24 bg-white rounded-[2rem] shadow-xl border border-primary-100 flex items-center justify-center mb-8 transform rotate-3">
      <i data-lucide="truck" class="h-10 w-10 text-primary-600 stroke-[2.5px]"></i>
      <div class="absolute -top-2 -right-2 bg-spicy-600 text-white p-1.5 rounded-lg shadow-lg">
        <i data-lucide="search" class="w-4 h-4"></i>
      </div>
    </div>

    <h2 class="text-center text-4xl font-black text-neutral-900 tracking-tight">
      Lacak Pesanan
    </h2>
    <p class="mt-3 text-center text-sm text-neutral-500 max-w-xs mx-auto font-medium leading-relaxed">
      Masukkan nomor invoice dan email kamu untuk memantau perjalanan keripikmu!
    </p>
  </div>

  <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
    <div
      class="bg-white py-10 px-6 shadow-card border border-neutral-100 rounded-[2.5rem] sm:px-12 relative overflow-hidden">

      <div class="absolute top-0 right-0 p-4 opacity-[0.03] pointer-events-none">
        <i data-lucide="package" class="w-32 h-32 text-neutral-900"></i>
      </div>

      <?php if($this->session->flashdata('message')): ?>
      <div
        class="mb-8 p-4 rounded-2xl bg-spicy-50 border border-spicy-100 text-spicy-700 flex items-start gap-3 shadow-sm relative z-10 animate-fade-in">
        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
        <div class="text-xs font-black uppercase tracking-widest"><?= $this->session->flashdata('message'); ?></div>
      </div>
      <?php endif; ?>

      <form class="space-y-6 relative z-10" action="<?= base_url('trace') ?>" method="POST">

        <div>
          <label for="order_number"
            class="block text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] mb-2 ml-1">Nomor
            Pesanan</label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <i data-lucide="hash"
                class="h-5 w-5 text-neutral-300 group-focus-within:text-primary-500 transition-colors"></i>
            </div>
            <input type="text" name="order_number" id="order_number" required value="<?= set_value('order_number') ?>"
              class="block w-full pl-12 pr-4 py-4 border-2 border-neutral-50 rounded-2xl leading-5 bg-neutral-50 placeholder-neutral-300 focus:outline-none focus:bg-white focus:ring-4 focus:ring-primary-50 focus:border-primary-400 sm:text-sm transition-all font-mono font-bold uppercase tracking-wider"
              placeholder="INV-XXXXXXX">
          </div>
          <?= form_error('order_number', '<p class="mt-2 text-[10px] font-black text-spicy-600 uppercase tracking-widest flex items-center"><i data-lucide="x" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
        </div>

        <div>
          <label for="customer_email"
            class="block text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em] mb-2 ml-1">Email
            Pemesan</label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <i data-lucide="mail"
                class="h-5 w-5 text-neutral-300 group-focus-within:text-primary-500 transition-colors"></i>
            </div>
            <input type="email" name="customer_email" id="customer_email" required
              value="<?= set_value('customer_email') ?>"
              class="block w-full pl-12 pr-4 py-4 border-2 border-neutral-50 rounded-2xl leading-5 bg-neutral-50 placeholder-neutral-300 focus:outline-none focus:bg-white focus:ring-4 focus:ring-primary-50 focus:border-primary-400 sm:text-sm transition-all font-bold"
              placeholder="email@kamu.com">
          </div>
          <?= form_error('customer_email', '<p class="mt-2 text-[10px] font-black text-spicy-600 uppercase tracking-widest flex items-center"><i data-lucide="x" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
        </div>

        <div class="pt-2">
          <button type="submit"
            class="w-full flex justify-center items-center gap-3 py-4 px-6 rounded-2xl shadow-xl shadow-primary-200 text-xs font-black uppercase tracking-[0.2em] text-white bg-primary-600 hover:bg-neutral-900 focus:outline-none transition-all hover:-translate-y-1 active:scale-95">
            <i data-lucide="radar" class="w-5 h-5"></i>
            Lacak Pesanan
          </button>
        </div>
      </form>

      <div class="mt-10 pt-8 border-t border-neutral-50">
        <div class="relative flex justify-center text-[10px] font-black uppercase tracking-[0.3em]">
          <span class="px-4 bg-white text-neutral-300">Atau</span>
        </div>
        <div class="mt-6">
          <a href="<?= base_url('profile/orders') ?>"
            class="w-full flex items-center justify-center px-6 py-4 border-2 border-neutral-100 rounded-2xl text-[10px] font-black uppercase tracking-widest text-neutral-600 bg-white hover:bg-neutral-50 hover:border-primary-200 hover:text-primary-600 transition-all shadow-sm">
            <i data-lucide="history" class="h-4 w-4 mr-3"></i>
            Lihat Riwayat di Profil
          </a>
        </div>
      </div>

    </div>

    <div class="mt-10 text-center">
      <a href="<?= base_url() ?>"
        class="text-[10px] font-black uppercase tracking-[0.2em] text-neutral-400 hover:text-primary-600 transition-colors flex items-center justify-center gap-2 group">
        <i data-lucide="arrow-left" class="w-4 h-4 transition-transform group-hover:-translate-x-1"></i>
        Kembali Belanja
      </a>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});
</script>