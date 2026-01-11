<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Daftar - Keripik Premium'; ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap"
    rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://accounts.google.com/gsi/client" async defer></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Inter"', 'sans-serif'],
          display: ['"Poppins"', 'sans-serif'],
        },
        colors: {
          primary: {
            50: '#fff8ed',
            100: '#ffefd6',
            500: '#f97316', // Golden Orange
            600: '#ea580c',
            700: '#c2410c',
            900: '#7c2d12',
          },
          spicy: {
            500: '#dc2626',
            600: '#b91c1c',
          },
          neutral: {
            50: '#fffbf7',
            100: '#fdf6e9',
            200: '#f5eadd',
            800: '#432c25',
            900: '#2d1a15',
          }
        },
        animation: {
          'fade-in': 'fadeIn 0.6s ease-out',
          'float': 'float 6s ease-in-out infinite',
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
          },
          float: {
            '0%, 100%': {
              transform: 'translateY(0)'
            },
            '50%': {
              transform: 'translateY(-15px)'
            },
          }
        }
      }
    }
  }
  </script>
  <style>
  .bg-texture {
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
  }

  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }

  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  </style>
</head>

<body class="bg-neutral-50 h-screen w-full flex overflow-hidden font-sans text-neutral-800">

  <div class="hidden lg:flex w-1/2 relative overflow-hidden bg-neutral-900">
    <img src="https://i.pinimg.com/736x/d5/dc/12/d5dc1202c4e04cabb652ebe2fe34ced2.jpg" alt="Camilan Keripik"
      class="absolute inset-0 w-full h-full object-cover opacity-70">

    <div class="absolute inset-0 bg-gradient-to-br from-neutral-900/90 via-primary-900/40 to-transparent"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

    <div class="absolute top-0 left-0 w-full h-full flex flex-col justify-center px-16 text-white z-10">
      <div class="mb-8 flex justify-start">
        <div class="p-5 bg-white/10 backdrop-blur-xl rounded-[2rem] border border-white/20 shadow-2xl animate-float">
          <i data-lucide="chef-hat" class="w-12 h-12 text-primary-400 stroke-[2.5]"></i>
        </div>
      </div>

      <h2 class="font-display text-6xl font-black mb-6 leading-[1.1] tracking-tight">
        Gabung Member, <br><span class="text-primary-400 italic">Makin Untung.</span>
      </h2>
      <p
        class="text-neutral-300 text-xl font-medium max-w-md leading-relaxed border-l-4 border-primary-500 pl-8 mb-12 opacity-90">
        Nikmati akses ke rasa-rasa rahasia, pengiriman prioritas, dan voucher spesial setiap bulan.
      </p>

      <div class="space-y-6">
        <div class="flex items-center gap-5 group">
          <div
            class="w-10 h-10 rounded-2xl bg-primary-500 flex items-center justify-center shadow-xl shadow-primary-500/20 group-hover:scale-110 transition-transform">
            <i data-lucide="check" class="w-6 h-6 text-white font-bold stroke-[4]"></i>
          </div>
          <span class="text-lg font-black tracking-tight uppercase tracking-widest text-xs">Gratis Daftar
            Selamanya</span>
        </div>
        <div class="flex items-center gap-5 group">
          <div
            class="w-10 h-10 rounded-2xl bg-primary-500 flex items-center justify-center shadow-xl shadow-primary-500/20 group-hover:scale-110 transition-transform">
            <i data-lucide="zap" class="w-6 h-6 text-white font-bold stroke-[4]"></i>
          </div>
          <span class="text-lg font-black tracking-tight uppercase tracking-widest text-xs">Akses Promo Lebih
            Awal</span>
        </div>
        <div class="flex items-center gap-5 group">
          <div
            class="w-10 h-10 rounded-2xl bg-primary-500 flex items-center justify-center shadow-xl shadow-primary-500/20 group-hover:scale-110 transition-transform">
            <i data-lucide="gift" class="w-6 h-6 text-white font-bold stroke-[4]"></i>
          </div>
          <span class="text-lg font-black tracking-tight uppercase tracking-widest text-xs">Voucher Ulang Tahun</span>
        </div>
      </div>
    </div>
  </div>

  <div
    class="flex-1 flex items-center justify-center bg-white px-6 sm:px-12 lg:px-20 overflow-y-auto no-scrollbar py-12 relative bg-texture">

    <div class="absolute top-0 right-0 w-80 h-80 bg-primary-100/50 rounded-full blur-[100px] -z-10 pointer-events-none">
    </div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-primary-50 rounded-full blur-[100px] -z-10 pointer-events-none">
    </div>

    <div class="w-full max-w-[480px] space-y-8 animate-fade-in my-auto">

      <div class="text-center">
        <a href="<?= base_url() ?>" class="inline-flex lg:hidden items-center gap-3 mb-8 group">
          <div
            class="w-12 h-12 bg-primary-600 text-white rounded-2xl flex items-center justify-center shadow-xl shadow-primary-200 rotate-6 group-hover:rotate-0 transition-all">
            <i data-lucide="package" class="w-7 h-7"></i>
          </div>
          <span
            class="font-display font-black text-3xl text-neutral-900 tracking-tighter"><?= $settings->store_name ?? 'Keripik' ?>.</span>
        </a>
        <h1 class="font-display text-4xl font-black text-neutral-900 tracking-tight mb-3">Buat Akun Baru</h1>
        <p class="text-neutral-500 font-medium italic">"Mulai petualangan rasa keripik singkong hari ini."</p>
      </div>

      <?php if($this->session->flashdata('message')): ?>
      <div
        class="p-4 rounded-2xl bg-spicy-50 border border-spicy-100 text-spicy-700 text-sm flex items-start gap-3 font-bold shadow-sm animate-pulse">
        <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>
        <span><?= $this->session->flashdata('message'); ?></span>
      </div>
      <?php endif; ?>

      <div class="w-full">
        <div id="google-sign-in-container" class="w-full flex justify-center min-h-[44px]"></div>
      </div>

      <div class="relative py-2">
        <div class="absolute inset-0 flex items-center">
          <div class="w-full border-t-2 border-neutral-100"></div>
        </div>
        <div class="relative flex justify-center text-[10px] uppercase tracking-[0.3em] font-black">
          <span class="px-4 bg-white text-neutral-400">Atau Daftar Manual</span>
        </div>
      </div>

      <form action="<?= base_url('auth/register'); ?>" method="POST" class="space-y-5">

        <div>
          <label class="block text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-2 ml-1">Nama
            Lengkap</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-300 group-focus-within:text-primary-600 transition-colors">
              <i data-lucide="user" class="w-5 h-5"></i>
            </div>
            <input type="text" name="username" required value="<?= set_value('username'); ?>"
              class="block w-full pl-12 pr-4 py-4 bg-neutral-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-primary-400 focus:ring-4 focus:ring-primary-50 transition-all text-neutral-900 font-bold placeholder-neutral-300"
              placeholder="Nama Lengkapmu">
          </div>
          <?= form_error('username', '<p class="mt-2 text-[10px] text-spicy-600 font-black uppercase tracking-widest ml-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
        </div>

        <div>
          <label class="block text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-2 ml-1">Alamat
            Email</label>
          <div class="relative group">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-300 group-focus-within:text-primary-600 transition-colors">
              <i data-lucide="mail" class="w-5 h-5"></i>
            </div>
            <input type="email" name="email" required value="<?= set_value('email'); ?>"
              class="block w-full pl-12 pr-4 py-4 bg-neutral-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-primary-400 focus:ring-4 focus:ring-primary-50 transition-all text-neutral-900 font-bold placeholder-neutral-300"
              placeholder="email@kamu.com">
          </div>
          <?= form_error('email', '<p class="mt-2 text-[10px] text-spicy-600 font-black uppercase tracking-widest ml-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div>
            <label class="block text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-2 ml-1">Kata
              Sandi</label>
            <div class="relative group">
              <div
                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-300 group-focus-within:text-primary-600 transition-colors">
                <i data-lucide="lock" class="w-5 h-5"></i>
              </div>
              <input type="password" name="password" required
                class="block w-full pl-12 pr-4 py-4 bg-neutral-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-primary-400 focus:ring-4 focus:ring-primary-50 transition-all text-neutral-900 font-bold placeholder-neutral-300"
                placeholder="******">
            </div>
            <?= form_error('password', '<p class="mt-2 text-[10px] text-spicy-600 font-black uppercase tracking-widest ml-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
          </div>

          <div>
            <label class="block text-[10px] font-black text-neutral-400 uppercase tracking-widest mb-2 ml-1">Ulangi
              Sandi</label>
            <div class="relative group">
              <div
                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-300 group-focus-within:text-primary-600 transition-colors">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
              </div>
              <input type="password" name="pass_conf" required
                class="block w-full pl-12 pr-4 py-4 bg-neutral-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-primary-400 focus:ring-4 focus:ring-primary-50 transition-all text-neutral-900 font-bold placeholder-neutral-300"
                placeholder="******">
            </div>
            <?= form_error('pass_conf', '<p class="mt-2 text-[10px] text-spicy-600 font-black uppercase tracking-widest ml-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>', '</p>'); ?>
          </div>
        </div>

        <div
          class="flex items-start ml-1 bg-neutral-50 p-4 rounded-[1.5rem] border border-neutral-100 hover:border-primary-200 transition-all group">
          <div class="flex h-6 items-center">
            <input id="terms" name="terms" type="checkbox"
              class="h-5 w-5 rounded-lg border-neutral-300 text-primary-600 focus:ring-primary-200 cursor-pointer transition-all"
              required>
          </div>
          <div class="ml-4 text-xs">
            <label for="terms"
              class="font-bold text-neutral-500 cursor-pointer group-hover:text-neutral-700 transition-colors">
              Saya setuju dengan <a href="#"
                class="text-primary-600 hover:text-primary-700 underline decoration-primary-200 underline-offset-4">Syarat
                & Ketentuan</a> yang berlaku.
            </label>
          </div>
        </div>

        <button type="submit"
          class="w-full flex justify-center items-center py-5 px-4 rounded-2xl shadow-xl shadow-primary-100 text-xs font-black uppercase tracking-[0.2em] text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-500 hover:to-primary-600 transition-all transform hover:-translate-y-1 active:scale-95">
          Daftar Sekarang
          <i data-lucide="arrow-right" class="ml-2 w-5 h-5"></i>
        </button>

      </form>

      <div class="text-center pt-6 pb-10">
        <p class="text-sm text-neutral-500 font-medium">
          Sudah punya akun member?
          <a href="<?= base_url('auth'); ?>"
            class="font-black text-primary-600 hover:text-primary-700 transition ml-2 underline decoration-primary-200 underline-offset-4 uppercase text-xs tracking-widest">
            Masuk Disini
          </a>
        </p>
      </div>

    </div>
  </div>

  <script>
  document.addEventListener("DOMContentLoaded", function() {
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  });

  const CLIENT_ID = "402013717150-qkle8r66bpuukpmv5cc6u3sbtv1jhi7p.apps.googleusercontent.com";

  function handleCredentialResponse(response) {
    const idToken = response.credential;
    const payload = JSON.parse(atob(idToken.split('.')[1]));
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
        if (data.success && data.redirect_url) {
          window.location.href = data.redirect_url;
        } else {
          alert('Gagal Daftar: ' + (data.message || 'Error sistem.'));
        }
      });
  }

  window.onload = function() {
    if (typeof google !== 'undefined') {
      google.accounts.id.initialize({
        client_id: CLIENT_ID,
        callback: handleCredentialResponse
      });
      google.accounts.id.renderButton(document.getElementById("google-sign-in-container"), {
        theme: "outline",
        size: "large",
        type: "standard",
        shape: "pill",
        width: 420,
        text: "signup_with"
      });
    }
  };
  </script>
</body>

</html>