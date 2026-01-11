<div class="relative">
  <div class="flex items-center gap-3 mb-8">
    <div class="p-2.5 bg-orange-100 rounded-xl text-orange-600 shadow-sm">
      <i data-lucide="user-cog" class="w-5 h-5"></i>
    </div>
    <h2 class="font-display text-2xl font-bold text-stone-800">Edit Profil Kamu</h2>
  </div>

  <form action="<?= base_url('profile') ?>" method="post">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <div class="md:col-span-2">
        <label for="username" class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Nama
          Lengkap</label>
        <div class="relative group">
          <div
            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400 group-focus-within:text-orange-500 transition-colors">
            <i data-lucide="user" class="w-5 h-5"></i>
          </div>
          <input type="text" id="username" name="username" value="<?= set_value('username', $user->username) ?>"
            class="block w-full pl-12 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all font-bold text-stone-700 placeholder:font-normal"
            placeholder="Siapa namamu?">
        </div>
        <?php if(form_error('username')): ?>
        <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1"><i data-lucide="alert-circle"
            class="w-3 h-3"></i> <?= form_error('username') ?></p>
        <?php endif; ?>
      </div>

      <div class="md:col-span-1">
        <label for="email" class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Alamat
          Email</label>
        <div class="relative group">
          <div
            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400 group-focus-within:text-orange-500 transition-colors">
            <i data-lucide="mail" class="w-5 h-5"></i>
          </div>
          <input type="email" id="email" name="email" value="<?= set_value('email', $user->email) ?>"
            class="block w-full pl-12 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all font-bold text-stone-700 placeholder:font-normal"
            placeholder="emailkamu@mail.com">
        </div>
        <?php if(form_error('email')): ?>
        <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1"><i data-lucide="alert-circle"
            class="w-3 h-3"></i> <?= form_error('email') ?></p>
        <?php endif; ?>
      </div>

      <div class="md:col-span-1">
        <label for="password" class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Password
          Baru</label>
        <div class="relative group">
          <div
            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400 group-focus-within:text-orange-500 transition-colors">
            <i data-lucide="key-round" class="w-5 h-5"></i>
          </div>
          <input type="password" id="password" name="password"
            class="block w-full pl-12 pr-4 py-3.5 bg-stone-50 border-2 border-stone-100 rounded-2xl focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all font-bold text-stone-700 placeholder:font-normal"
            placeholder="••••••••">
        </div>
        <p class="text-[10px] text-stone-400 mt-2 font-bold italic tracking-wide">*Kosongkan jika tidak ingin diubah</p>
        <?php if(form_error('password')): ?>
        <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1"><i data-lucide="alert-circle"
            class="w-3 h-3"></i> <?= form_error('password') ?></p>
        <?php endif; ?>
      </div>

    </div>

    <div class="mt-10 pt-6 border-t border-dashed border-stone-100 flex flex-col sm:flex-row items-center gap-4">
      <button type="submit"
        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 py-4 px-10 bg-stone-800 text-white text-base font-bold rounded-2xl hover:bg-orange-600 shadow-lg shadow-stone-200 hover:shadow-orange-200 transition-all duration-300 hover:-translate-y-1 active:scale-95">
        <i data-lucide="save" class="w-5 h-5"></i>
        Simpan Perubahan
      </button>
      <p class="text-xs text-stone-400 font-medium">Data kamu aman & terenkripsi oleh sistem kami.</p>
    </div>
  </form>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>