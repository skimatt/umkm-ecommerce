<h2 class="text-2xl font-bold text-gray-700 mb-6">Edit Data Diri</h2>

<form action="<?= base_url('profile') ?>" method="post">
  <div class="space-y-6">
    <div>
      <label for="username" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
      <input type="text" id="username" name="username" value="<?= set_value('username', $user->username) ?>"
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
      <small class="text-red-500"><?= form_error('username') ?></small>
    </div>

    <div>
      <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
      <input type="email" id="email" name="email" value="<?= set_value('email', $user->email) ?>"
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
      <small class="text-red-500"><?= form_error('email') ?></small>
    </div>

    <div>
      <label for="password" class="block text-sm font-medium text-gray-700">Password Baru (Kosongkan jika tidak ingin
        diubah)</label>
      <input type="password" id="password" name="password"
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
      <small class="text-red-500"><?= form_error('password') ?></small>
    </div>
  </div>

  <div class="mt-8">
    <button type="submit"
      class="w-full sm:w-auto inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
      Simpan Perubahan
    </button>
  </div>
</form>