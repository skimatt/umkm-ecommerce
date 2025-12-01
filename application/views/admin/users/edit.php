<div class="bg-slate-50 min-h-screen py-10 font-sans">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[70vh]">


    <!-- HEADER -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Pengguna</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui detail akun untuk: <span
            class="font-bold text-indigo-600"><?= $user->username ?></span></p>
      </div>

      <a href="<?= base_url('users') ?>"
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
      class="mb-6 p-4 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
      <?= $this->session->flashdata('message'); ?>
    </div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

      <!-- Form Header Visual -->
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
        <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
          <i data-lucide="pencil" class="w-5 h-5"></i>
        </div>
        <h2 class="font-bold text-slate-800">Perbarui Detail Akun</h2>
      </div>

      <?= form_open('users/edit/' . $user->id, ['class' => 'p-6 md:p-8']); ?>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- 1. Nama Lengkap -->
        <div class="md:col-span-2">
          <label for="username" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap <span
              class="text-red-500">*</span></label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
              <i data-lucide="user" class="w-5 h-5"></i>
            </div>
            <input type="text" id="username" name="username" required
              value="<?= set_value('username', $user->username) ?>" placeholder="Contoh: Ahmad Fauzi"
              class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
          </div>
          <?= form_error('username', '<p class="mt-1 text-xs text-red-500 flex items-center"><i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i>', '</p>'); ?>
        </div>

        <!-- 2. Email -->
        <div>
          <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email <span
              class="text-red-500">*</span></label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
              <i data-lucide="mail" class="w-5 h-5"></i>
            </div>
            <input type="email" id="email" name="email" required value="<?= set_value('email', $user->email) ?>"
              placeholder="email@domain.com"
              class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
          </div>
          <?= form_error('email', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
        </div>

        <!-- 3. Role -->
        <div>
          <label for="role" class="block text-sm font-bold text-slate-700 mb-2">Role / Hak Akses <span
              class="text-red-500">*</span></label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
              <i data-lucide="shield" class="w-5 h-5"></i>
            </div>
            <select id="role" name="role" required
              class="w-full pl-11 pr-10 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none appearance-none text-slate-800 font-medium cursor-pointer">
              <option value="admin" <?= set_select('role', 'admin', $user->role == 'admin') ?>>Admin (Super User)
              </option>
              <option value="staff" <?= set_select('role', 'staff', $user->role == 'staff') ?>>Staff (Pengelola Data)
              </option>
              <option value="customer" <?= set_select('role', 'customer', $user->role == 'customer') ?>>Customer
                (Pelanggan)</option>
            </select>
            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
              <i data-lucide="chevron-down" class="w-4 h-4"></i>
            </div>
          </div>
          <?= form_error('role', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
        </div>

        <!-- 4. Password -->
        <div class="md:col-span-2">
          <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password Baru (Kosongkan jika tidak
            diubah)</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
              <i data-lucide="lock" class="w-5 h-5"></i>
            </div>
            <input type="password" id="password" name="password" placeholder="Masukkan password baru jika ingin diubah"
              class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none text-slate-800 font-medium placeholder-slate-400">
          </div>
          <?= form_error('password', '<p class="mt-1 text-xs text-red-500">', '</p>'); ?>
          <p class="mt-2 text-xs text-slate-500 flex items-center gap-1">
            <i data-lucide="alert-triangle" class="w-3 h-3 text-amber-500"></i>
            Hanya isi jika Anda benar-benar ingin mengganti kata sandi pengguna ini.
          </p>
        </div>

      </div>

      <!-- ACTION BUTTONS -->
      <div class="mt-10 pt-6 border-t border-slate-100 flex justify-end gap-4">
        <a href="<?= base_url('users') ?>"
          class="inline-flex items-center px-6 py-3 border border-slate-200 text-sm font-bold rounded-xl text-slate-600 bg-white hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm">
          Batal
        </a>
        <button type="submit"
          class="inline-flex items-center px-8 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
          <i data-lucide="refresh-ccw" class="w-4 h-4 mr-2"></i>
          Update Pengguna
        </button>
      </div>

      <?= form_close(); ?>
    </div>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>