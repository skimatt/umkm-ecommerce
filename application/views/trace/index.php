<div class="bg-slate-50 min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-sans">

  <div class="sm:mx-auto sm:w-full sm:max-w-md">

    <!-- Header Visual -->
    <div class="mx-auto h-20 w-20 bg-indigo-100 rounded-full flex items-center justify-center mb-6 shadow-inner">
      <i data-lucide="search" class="h-10 w-10 text-indigo-600"></i>
    </div>

    <h2 class="text-center text-3xl font-extrabold text-slate-900 tracking-tight">
      Lacak Pesanan
    </h2>
    <p class="mt-2 text-center text-sm text-slate-600 max-w-xs mx-auto">
      Masukkan Nomor Invoice dan Email yang Anda gunakan saat checkout untuk melihat status terkini.
    </p>
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div
      class="bg-white py-8 px-4 shadow-xl shadow-slate-200/50 border border-slate-100 sm:rounded-2xl sm:px-10 relative overflow-hidden">

      <!-- Dekorasi Latar Belakang Halus -->
      <div
        class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 blur-xl pointer-events-none">
      </div>

      <!-- Flash Message -->
      <?php if($this->session->flashdata('message')): ?>
      <div
        class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-start gap-3 shadow-sm relative z-10">
        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
        <div class="text-sm font-medium"><?= $this->session->flashdata('message'); ?></div>
      </div>
      <?php endif; ?>

      <form class="space-y-6 relative z-10" action="<?= base_url('trace') ?>" method="POST">

        <!-- Input Order Number -->
        <div>
          <label for="order_number" class="block text-sm font-bold text-slate-700 mb-1">Nomor Pesanan</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <i data-lucide="hash" class="h-5 w-5 text-slate-400"></i>
            </div>
            <input type="text" name="order_number" id="order_number" required value="<?= set_value('order_number') ?>"
              class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all font-mono uppercase"
              placeholder="INV-20230101-XXXX">
          </div>
          <?= form_error('order_number', '<p class="mt-1 text-xs text-red-500 flex items-center"><i data-lucide="x" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
        </div>

        <!-- Input Email -->
        <div>
          <label for="customer_email" class="block text-sm font-bold text-slate-700 mb-1">Email Pemesan</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <i data-lucide="mail" class="h-5 w-5 text-slate-400"></i>
            </div>
            <input type="email" name="customer_email" id="customer_email" required
              value="<?= set_value('customer_email') ?>"
              class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all"
              placeholder="contoh@email.com">
          </div>
          <?= form_error('customer_email', '<p class="mt-1 text-xs text-red-500 flex items-center"><i data-lucide="x" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
        </div>

        <!-- Submit Button -->
        <div>
          <button type="submit"
            class="w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-500/30 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all hover:-translate-y-0.5">
            <i data-lucide="radar" class="w-4 h-4"></i>
            Lacak Sekarang
          </button>
        </div>
      </form>

      <!-- Footer Links -->
      <div class="mt-8 pt-6 border-t border-slate-100">
        <div class="relative flex justify-center text-sm">
          <span class="px-2 bg-white text-slate-500">Atau</span>
        </div>
        <div class="mt-4 grid grid-cols-1 gap-3">
          <a href="<?= base_url('profile/orders') ?>"
            class="w-full flex items-center justify-center px-4 py-2 border border-slate-200 rounded-xl shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
            <i data-lucide="user" class="h-4 w-4 mr-2 text-slate-400"></i>
            Login untuk melihat riwayat
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>