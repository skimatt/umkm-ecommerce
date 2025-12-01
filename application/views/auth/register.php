<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Daftar Akun - TokoMVP'; ?></title>

  <!-- Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Google Identity Services -->
  <script src="https://accounts.google.com/gsi/client" async defer></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'sans-serif'],
        },
        colors: {
          brand: {
            50: '#f0f9ff',
            100: '#e0f2fe',
            500: '#0ea5e9',
            600: '#0284c7', // Warna Utama
            700: '#0369a1',
            900: '#0c4a6e',
          }
        },
        animation: {
          'float': 'float 7s ease-in-out infinite',
          'float-delayed': 'float 7s ease-in-out 3s infinite',
        },
        keyframes: {
          float: {
            '0%, 100%': {
              transform: 'translateY(0)'
            },
            '50%': {
              transform: 'translateY(-20px)'
            },
          }
        }
      }
    }
  }
  </script>
  <style>
  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }

  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  </style>
</head>

<body class="bg-white h-screen w-full flex overflow-hidden font-sans text-slate-600">

  <!-- LEFT SIDE: BRANDING (Desktop Only) -->
  <div class="hidden lg:flex w-1/2 bg-brand-900 relative overflow-hidden items-center justify-center">

    <!-- Background Gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 to-brand-900"></div>
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

    <!-- Abstract Shapes -->
    <div
      class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-brand-500 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-float">
    </div>
    <div
      class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-emerald-500 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-float-delayed">
    </div>

    <!-- Content -->
    <div class="relative z-10 text-white px-16 text-center max-w-xl">
      <div class="mb-8 flex justify-center">
        <div class="p-4 bg-white/5 backdrop-blur-md rounded-3xl border border-white/10 shadow-2xl">
          <i data-lucide="users" class="w-16 h-16 text-brand-200"></i>
        </div>
      </div>
      <h2 class="text-4xl font-extrabold mb-6 tracking-tight leading-tight">
        Mulai Perjalanan <br>Digital Anda
      </h2>
      <p class="text-brand-100 text-lg leading-relaxed font-medium opacity-90">
        Bergabunglah dengan ribuan pengguna lain yang telah merasakan kemudahan berbelanja dan mengelola transaksi di
        TokoMVP.
      </p>

      <!-- Features List -->
      <div class="mt-10 text-left space-y-4 max-w-xs mx-auto">
        <div class="flex items-center gap-3">
          <div class="p-1 bg-green-500/20 rounded-full"><i data-lucide="check" class="w-4 h-4 text-green-400"></i></div>
          <span class="text-sm font-medium text-brand-50">Akun Gratis Selamanya</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="p-1 bg-green-500/20 rounded-full"><i data-lucide="check" class="w-4 h-4 text-green-400"></i></div>
          <span class="text-sm font-medium text-brand-50">Akses Katalog Lengkap</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="p-1 bg-green-500/20 rounded-full"><i data-lucide="check" class="w-4 h-4 text-green-400"></i></div>
          <span class="text-sm font-medium text-brand-50">Promo & Diskon Eksklusif</span>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT SIDE: REGISTER FORM -->
  <div
    class="flex-1 flex items-center justify-center bg-white px-6 sm:px-12 lg:px-20 overflow-y-auto py-10 custom-scrollbar">

    <div class="w-full max-w-md space-y-6">

      <!-- Header Mobile -->
      <div class="text-center">
        <div class="inline-flex lg:hidden p-3 bg-brand-50 rounded-xl text-brand-600 mb-4">
          <i data-lucide="user-plus" class="w-8 h-8"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Buat Akun Baru</h1>
        <p class="mt-2 text-slate-500">Lengkapi data diri untuk mendaftar.</p>
      </div>

      <!-- Google Sign Up -->
      <div>
        <div id="google-sign-in-container" class="w-full h-[44px]"></div>
      </div>

      <!-- Divider -->
      <div class="relative">
        <div class="absolute inset-0 flex items-center">
          <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
          <span class="px-4 bg-white text-slate-400 font-medium">atau daftar manual</span>
        </div>
      </div>

      <!-- Form Register -->
      <form action="<?= base_url('auth/register'); ?>" method="POST" class="space-y-5">

        <!-- Nama Lengkap -->
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-600 transition-colors">
              <i data-lucide="user" class="w-5 h-5"></i>
            </div>
            <input type="text" name="username" required value="<?= set_value('username'); ?>"
              class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none text-slate-900 font-medium placeholder-slate-400"
              placeholder="John Doe">
          </div>
          <?= form_error('username', '<p class="mt-1 text-xs text-red-500 font-medium">', '</p>'); ?>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Email</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-600 transition-colors">
              <i data-lucide="mail" class="w-5 h-5"></i>
            </div>
            <input type="email" name="email" required value="<?= set_value('email'); ?>"
              class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none text-slate-900 font-medium placeholder-slate-400"
              placeholder="nama@email.com">
          </div>
          <?= form_error('email', '<p class="mt-1 text-xs text-red-500 font-medium">', '</p>'); ?>
        </div>

        <!-- Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative group">
              <div
                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-600 transition-colors">
                <i data-lucide="lock" class="w-5 h-5"></i>
              </div>
              <input type="password" name="password" required
                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none text-slate-900 placeholder-slate-400"
                placeholder="******">
            </div>
            <?= form_error('password', '<p class="mt-1 text-xs text-red-500 font-medium">', '</p>'); ?>
          </div>

          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1.5">Konfirmasi</label>
            <div class="relative group">
              <div
                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-600 transition-colors">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
              </div>
              <input type="password" name="pass_conf" required
                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none text-slate-900 placeholder-slate-400"
                placeholder="******">
            </div>
            <?= form_error('pass_conf', '<p class="mt-1 text-xs text-red-500 font-medium">', '</p>'); ?>
          </div>
        </div>

        <!-- Term Check (Optional but good for UI) -->
        <div class="flex items-start">
          <div class="flex h-5 items-center">
            <input id="terms" name="terms" type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-600" required>
          </div>
          <div class="ml-3 text-sm">
            <label for="terms" class="font-medium text-slate-600">Saya menyetujui <a href="#"
                class="text-brand-600 hover:underline">Syarat & Ketentuan</a></label>
          </div>
        </div>

        <button type="submit"
          class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-brand-500/30 text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-all transform hover:-translate-y-0.5">
          Daftar Sekarang
          <i data-lucide="arrow-right" class="ml-2 w-4 h-4"></i>
        </button>

      </form>

      <!-- Footer -->
      <div class="text-center pt-4">
        <p class="text-sm text-slate-500">
          Sudah punya akun?
          <a href="<?= base_url('auth/login'); ?>" class="font-bold text-brand-600 hover:text-brand-700 transition">
            Masuk disini
          </a>
        </p>
      </div>

    </div>
  </div>

  <!-- SCRIPTS -->
  <script>
  // Init Icons
  lucide.createIcons();

  // Google Auth Config (Reused from Login)
  const CLIENT_ID = "402013717150-qkle8r66bpuukpmv5cc6u3sbtv1jhi7p.apps.googleusercontent.com";

  function handleCredentialResponse(response) {
    const idToken = response.credential;
    const payload = JSON.parse(atob(idToken.split('.')[1]));
    console.log("Google Auth Success for: " + payload.email);

    fetch('<?= base_url('auth/google_auth'); ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
          google_id: payload.sub,
          email: payload.email,
          name: payload.name,
          picture: payload.picture,
          id_token: idToken
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.href = '<?= base_url('home'); ?>';
        } else {
          alert('Registrasi dengan Google gagal.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan koneksi.');
      });
  }

  window.onload = function() {
    if (typeof google !== 'undefined') {
      google.accounts.id.initialize({
        client_id: CLIENT_ID,
        callback: handleCredentialResponse,
        auto_select: false,
      });
      google.accounts.id.renderButton(
        document.getElementById("google-sign-in-container"), {
          theme: "outline",
          size: "large",
          type: "standard",
          width: "400",
          text: "signup_with", // Changed text for register page
          shape: "rectangular",
          logo_alignment: "left"
        }
      );
    }
  };
  </script>
</body>

</html>