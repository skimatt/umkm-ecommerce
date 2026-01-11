<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Reset Password'; ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          display: ['"Fredoka"', 'sans-serif'],
        },
        colors: {
          brand: {
            50: '#fff7ed',
            100: '#ffedd5',
            500: '#f97316', // Orange Utama
            600: '#ea580c',
            800: '#9a3412',
          },
          stone: {
            50: '#fafaf9',
            100: '#f5f5f4',
            800: '#292524',
            900: '#1c1917',
          }
        },
        animation: {
          'fade-in': 'fadeIn 0.8s ease-out',
        },
        keyframes: {
          fadeIn: {
            '0%': {
              opacity: '0',
              transform: 'translateY(10px)'
            },
            '100%': {
              opacity: '1',
              transform: 'translateY(0)'
            },
          }
        }
      }
    }
  }
  </script>
</head>

<body class="bg-[#FFFBF7] h-screen w-full flex overflow-hidden font-sans text-stone-600">

  <div class="hidden lg:flex w-1/2 relative overflow-hidden bg-stone-200">
    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1000&auto=format&fit=crop"
      alt="Kopi Hangat" class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-gradient-to-br from-stone-900/60 via-orange-900/20 to-transparent"></div>

    <div class="absolute top-0 left-0 w-full h-full flex flex-col justify-center px-16 text-white z-10">
      <div class="mb-8 flex justify-start">
        <div class="p-4 bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 shadow-lg">
          <i data-lucide="shield-check" class="w-10 h-10 text-orange-100"></i>
        </div>
      </div>
      <h2 class="font-display text-5xl font-bold mb-6 leading-tight drop-shadow-sm">
        Mulai Lembaran <br>Baru.
      </h2>
      <p class="text-stone-100 text-lg font-medium max-w-md leading-relaxed border-l-4 border-orange-500 pl-6">
        Lupa password itu manusiawi. Tenang, amankan akunmu dengan kata sandi baru sekarang.
      </p>
    </div>
  </div>

  <div class="flex-1 flex items-center justify-center bg-[#FFFBF7] px-6 sm:px-12 lg:px-20 relative">

    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-100/40 rounded-full blur-[80px] -z-10 pointer-events-none">
    </div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-stone-200/40 rounded-full blur-[80px] -z-10 pointer-events-none">
    </div>

    <div class="w-full max-w-[420px] space-y-8 animate-fade-in">

      <div class="text-center pt-4 lg:pt-0">
        <div
          class="inline-flex lg:hidden p-3 bg-white border border-stone-100 rounded-2xl text-orange-500 mb-6 shadow-md shadow-orange-100">
          <i data-lucide="key-round" class="w-8 h-8"></i>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-stone-800 tracking-tight mb-2">Reset Password</h1>
        <p class="text-stone-500 font-medium">
          Buat password baru untuk akun <br>
          <span
            class="text-stone-800 font-bold bg-orange-100 px-2 rounded font-mono text-sm"><?= htmlspecialchars($email) ?></span>
        </p>
      </div>

      <form action="<?= base_url('auth/reset_password?email=' . urlencode($email) . '&token=' . urlencode($token)); ?>"
        method="POST" class="space-y-6">

        <div>
          <label for="password"
            class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Password Baru</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400 group-focus-within:text-orange-500 transition-colors">
              <i data-lucide="lock" class="w-5 h-5 stroke-[2]"></i>
            </div>
            <input id="password" name="password" type="password" required
              class="block w-full pl-12 pr-4 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:outline-none focus:border-orange-300 focus:ring-4 focus:ring-orange-100 transition-all text-stone-800 font-bold placeholder-stone-300 shadow-sm"
              placeholder="Minimal 6 karakter">
          </div>
          <?= form_error('password', '<p class="mt-2 text-xs text-red-500 font-bold ml-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
        </div>

        <div>
          <label for="pass_conf"
            class="block text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi
            Password</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400 group-focus-within:text-orange-500 transition-colors">
              <i data-lucide="check-circle-2" class="w-5 h-5 stroke-[2]"></i>
            </div>
            <input id="pass_conf" name="pass_conf" type="password" required
              class="block w-full pl-12 pr-4 py-3.5 bg-white border-2 border-stone-100 rounded-2xl focus:outline-none focus:border-orange-300 focus:ring-4 focus:ring-orange-100 transition-all text-stone-800 font-bold placeholder-stone-300 shadow-sm"
              placeholder="Ulangi password tadi">
          </div>
          <?= form_error('pass_conf', '<p class="mt-2 text-xs text-red-500 font-bold ml-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
        </div>

        <button type="submit"
          class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-2xl shadow-lg shadow-stone-300 text-sm font-bold text-white bg-stone-900 hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-stone-200 transition-all transform hover:-translate-y-1 tracking-wide active:scale-95">
          <i data-lucide="save" class="mr-2 w-5 h-5"></i>
          Simpan Password Baru
        </button>

      </form>

      <div class="text-center pt-2">
        <a href="<?= base_url('auth/login'); ?>"
          class="inline-flex items-center text-sm font-bold text-stone-400 hover:text-stone-800 transition group">
          <i data-lucide="arrow-left" class="w-4 h-4 mr-1 transition-transform group-hover:-translate-x-1"></i>
          Batal, kembali ke Login
        </a>
      </div>

    </div>
  </div>

  <script>
  // Init Icons
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
  </script>
</body>

</html>