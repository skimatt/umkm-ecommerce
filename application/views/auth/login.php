<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Login - TokoMVP'; ?></title>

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
          'float': 'float 6s ease-in-out infinite',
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
  /* Custom scrollbar hide for cleaner look */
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

  <!-- LEFT SIDE: BRANDING IMAGE (Desktop Only) -->
  <div class="hidden lg:flex w-1/2 bg-brand-600 relative overflow-hidden items-center justify-center">

    <!-- Background Pattern/Gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-brand-600 to-brand-900"></div>
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

    <!-- Abstract Shapes (Blurry Blobs) -->
    <div
      class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-float">
    </div>
    <div
      class="absolute bottom-[-10%] left-[-10%] w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-float"
      style="animation-delay: 2s;"></div>

    <!-- Content -->
    <div class="relative z-10 text-white px-16 text-center max-w-xl">
      <div class="mb-8 flex justify-center">
        <div class="p-4 bg-white/10 backdrop-blur-sm rounded-3xl border border-white/20 shadow-2xl">
          <i data-lucide="shopping-bag" class="w-16 h-16 text-white"></i>
        </div>
      </div>
      <h2 class="text-4xl font-extrabold mb-6 tracking-tight leading-tight">
        Selamat Datang Kembali, <br>Partner Sukses!
      </h2>
      <p class="text-brand-100 text-lg leading-relaxed font-medium">
        Kelola toko, pantau pesanan, dan tingkatkan penjualan Anda dalam satu dashboard yang terintegrasi.
      </p>

      <!-- Stats Mini (Optional Decoration) -->
      <div class="mt-12 flex justify-center gap-8 border-t border-white/20 pt-8">
        <div>
          <p class="text-3xl font-bold">10k+</p>
          <p class="text-sm text-brand-200">Produk Terjual</p>
        </div>
        <div>
          <p class="text-3xl font-bold">24/7</p>
          <p class="text-sm text-brand-200">Support Sistem</p>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT SIDE: LOGIN FORM -->
  <div class="flex-1 flex items-center justify-center bg-white px-6 sm:px-12 lg:px-20 xl:px-24 relative">
    <!-- Mobile Decoration -->
    <div class="absolute top-0 left-0 w-full h-2 bg-brand-600 lg:hidden"></div>

    <div class="w-full max-w-md space-y-8">

      <!-- Header Mobile -->
      <div class="text-center">
        <div class="inline-flex lg:hidden p-3 bg-brand-50 rounded-xl text-brand-600 mb-4">
          <i data-lucide="shopping-bag" class="w-8 h-8"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun</h1>
        <p class="mt-2 text-slate-500">Silakan masukkan detail akun Anda.</p>
      </div>

      <!-- Flash Message -->
      <?php if($this->session->flashdata('message')): ?>
      <div
        class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm flex items-center gap-3 animate-pulse">
        <i data-lucide="alert-circle" class="w-5 h-5"></i>
        <?= $this->session->flashdata('message'); ?>
      </div>
      <?php endif; ?>

      <!-- GOOGLE SIGN IN -->
      <div>
        <div id="google-sign-in-container" class="w-full h-[44px]"></div>
      </div>

      <!-- DIVIDER -->
      <div class="relative">
        <div class="absolute inset-0 flex items-center">
          <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
          <span class="px-4 bg-white text-slate-400 font-medium">atau dengan email</span>
        </div>
      </div>

      <!-- TRADITIONAL FORM -->
      <form action="<?= base_url('auth/login'); ?>" method="POST" class="space-y-6">

        <div>
          <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-600 transition-colors">
              <i data-lucide="mail" class="w-5 h-5"></i>
            </div>
            <input id="email" name="email" type="email" required value="<?= set_value('email'); ?>"
              class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none text-slate-900 font-medium placeholder-slate-400"
              placeholder="nama@email.com">
          </div>
          <?= form_error('email', '<p class="mt-1 text-xs text-red-500 font-medium">', '</p>'); ?>
        </div>

        <div>
          <div class="flex items-center justify-between mb-2">
            <label for="password" class="block text-sm font-bold text-slate-700">Kata Sandi</label>
            <a href="javascript:void(0)" onclick="submitForgotPassword()"
              class="text-sm font-semibold text-brand-600 hover:text-brand-700 hover:underline">
              Lupa Password?
            </a>
          </div>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-600 transition-colors">
              <i data-lucide="lock" class="w-5 h-5"></i>
            </div>
            <input id="password" name="password" type="password" required
              class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none text-slate-900 placeholder-slate-400"
              placeholder="••••••••">
          </div>
          <?= form_error('password', '<p class="mt-1 text-xs text-red-500 font-medium">', '</p>'); ?>
        </div>

        <button type="submit"
          class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-brand-500/30 text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-all transform hover:-translate-y-0.5">
          Masuk Sekarang
          <i data-lucide="arrow-right" class="ml-2 w-4 h-4"></i>
        </button>

      </form>

      <!-- Hidden Form for Forgot Password -->
      <form action="<?= base_url('auth/forgot_password'); ?>" method="POST" id="forgot-form" class="hidden">
        <input type="hidden" name="email" id="forgot_email_input" value="">
      </form>

      <!-- Footer -->
      <div class="text-center pt-2">
        <p class="text-sm text-slate-500">
          Belum punya akun?
          <a href="<?= base_url('auth/register'); ?>" class="font-bold text-brand-600 hover:text-brand-700 transition">
            Daftar Gratis
          </a>
        </p>
        <div class="mt-8">
          <a href="<?= base_url(); ?>"
            class="inline-flex items-center text-xs font-medium text-slate-400 hover:text-slate-600 transition">
            <i data-lucide="arrow-left" class="w-3 h-3 mr-1"></i> Kembali ke Halaman Utama
          </a>
        </div>
      </div>

    </div>
  </div>

  <!-- SCRIPTS -->
  <script>
  // Init Icons
  lucide.createIcons();

  // Google Auth Config
  const CLIENT_ID = "402013717150-qkle8r66bpuukpmv5cc6u3sbtv1jhi7p.apps.googleusercontent.com";

  function handleCredentialResponse(response) {
    const idToken = response.credential;
    const payload = JSON.parse(atob(idToken.split('.')[1]));
    console.log("Google Auth Success for: " + payload.email);

    // Kirim ke Backend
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
          alert('Gagal login dengan Google. Silakan coba lagi.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan koneksi.');
      });
  }

  // Forgot Password Logic
  function submitForgotPassword() {
    const emailInput = document.getElementById('email');
    const forgotEmailInput = document.getElementById('forgot_email_input');
    const forgotForm = document.getElementById('forgot-form');

    forgotEmailInput.value = emailInput.value;

    if (emailInput.value.includes('@') && emailInput.value.length > 5) {
      if (confirm('Kirim link reset password ke ' + emailInput.value + '?')) {
        forgotForm.submit();
      }
    } else {
      alert('Mohon isi kolom Email terlebih dahulu untuk mereset password.');
      emailInput.focus();
    }
  }

  // Load Google Button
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
          width: "400", // Width disesuaikan container
          text: "signin_with",
          shape: "rectangular",
          logo_alignment: "left"
        }
      );
    }
  };
  </script>
</body>

</html>