<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title; ?></title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'sans-serif']
        },
        colors: {
          brand: {
            600: '#0284c7',
            700: '#0369a1'
          }
        }
      }
    }
  }
  </script>
</head>

<body class="bg-gray-50 h-screen flex items-center justify-center">

  <div class="w-full max-w-md">
    <div class="bg-white p-8 rounded-xl shadow-2xl border border-gray-100">

      <div class="text-center mb-8">
        <h1 class="font-bold text-2xl text-gray-900">Reset Password</h1>
        <p class="mt-2 text-gray-500">Masukkan password baru untuk akun **<?= htmlspecialchars($email) ?>**.</p>
      </div>

      <!-- Pastikan form action kembali ke reset_password dengan token dan email yang sama -->
      <form action="<?= base_url('auth/reset_password?email=' . urlencode($email) . '&token=' . urlencode($token)); ?>"
        method="POST" class="space-y-6">

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
          <input id="password" name="password" type="password" required
            class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-brand-600 focus:border-brand-600 sm:text-sm transition"
            placeholder="Minimal 6 karakter">
          <?= form_error('password', '<small class="text-red-600 pl-1">', '</small>'); ?>
        </div>

        <div>
          <label for="pass_conf" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
          <input id="pass_conf" name="pass_conf" type="password" required
            class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-brand-600 focus:border-brand-600 sm:text-sm transition"
            placeholder="Ulangi password">
          <?= form_error('pass_conf', '<small class="text-red-600 pl-1">', '</small>'); ?>
        </div>

        <div>
          <button type="submit"
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-600 transition duration-150 ease-in-out">
            Ubah Password
          </button>
        </div>
      </form>

      <div class="mt-6 text-center">
        <a href="<?= base_url('auth/login'); ?>" class="text-sm text-gray-400 hover:text-gray-600">&larr; Kembali ke
          Login</a>
      </div>
    </div>
  </div>

</body>

</html>