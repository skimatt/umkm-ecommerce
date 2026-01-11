<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Store'; ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap"
    rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Inter"', 'sans-serif'],
          display: ['"Poppins"', 'sans-serif'], // Font utama untuk kesan 'Yummy'
        },
        colors: {
          // PALET "KERIPIK SINGKONG PREMIUM"

          // 1. Warna Utama: Golden Crisp (Warna Keripik Goreng)
          primary: {
            50: '#fff8ed',
            100: '#ffefd6',
            200: '#fedba8',
            300: '#fdbf71',
            400: '#fb9c3c',
            500: '#f97316', // ORANGE EMAS (Base Brand Color)
            600: '#ea580c',
            700: '#c2410c',
            800: '#9a3412',
            900: '#7c2d12',
          },
          // 2. Warna Aksen: Spicy Red (Merah Cabai Tua - untuk CTA/Badge)
          spicy: {
            500: '#dc2626',
            600: '#b91c1c',
          },
          // 3. Warna Aksen: Fresh Leaf (Hijau Daun Singkong)
          leaf: {
            500: '#65a30d',
          },
          // 4. Warna Netral: Earthy & Warm (Coklat Tanah & Krem)
          neutral: {
            50: '#fffbf7', // Warm Cream Background (Pengganti Putih Dingin)
            100: '#fdf6e9',
            200: '#f5eadd',
            300: '#e0d2c2',
            800: '#5c4033', // Dark Brown Text (Lebih lembut dari hitam)
            900: '#432c25', // Deep Coffee
          }
        },
        boxShadow: {
          'soft': '0 4px 20px -2px rgba(249, 115, 22, 0.1)', // Orange-tinted shadow
          'card': '0 10px 30px -5px rgba(124, 45, 18, 0.08)',
          'crunchy': '4px 4px 0px rgba(234, 88, 12, 0.2)', // Hard shadow for playful feel
        }
      }
    }
  }
  </script>

  <style>
  /* Custom Scrollbar - Cassava Theme */
  ::-webkit-scrollbar {
    width: 10px;
  }

  ::-webkit-scrollbar-track {
    background: #fff8ed;
  }

  ::-webkit-scrollbar-thumb {
    background: #fdbf71;
    border-radius: 10px;
    border: 2px solid #fff8ed;
  }

  ::-webkit-scrollbar-thumb:hover {
    background: #f97316;
  }

  [x-cloak] {
    display: none !important;
  }

  /* Glass Effect with Warm Tint */
  .glass-nav {
    background: rgba(255, 251, 247, 0.95);
    /* Warm white transparency */
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(249, 115, 22, 0.1);
  }

  /* Text Selection color */
  ::selection {
    background-color: #fedba8;
    color: #7c2d12;
  }
  </style>
</head>

<body class="bg-neutral-50 text-neutral-800 font-sans antialiased flex flex-col min-h-screen">

  <nav class="sticky top-0 z-50 w-full glass-nav transition-all duration-300 shadow-soft"
    x-data="{ mobileMenu: false, userDropdown: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-[85px] items-center">

        <a href="<?= base_url() ?>" class="flex-shrink-0 flex items-center gap-3 group">
          <div
            class="relative w-12 h-12 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 ease-out">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M70 30C85 40 85 70 65 80C45 90 25 80 20 60C15 40 30 20 50 15C60 12 65 25 70 30Z" fill="#FDBF71"
                stroke="#EA580C" stroke-width="2" />
              <path d="M80 45C90 55 85 85 60 90C35 95 15 80 15 55C15 30 40 20 65 25C75 27 75 40 80 45Z" fill="#FB9C3C"
                stroke="#C2410C" stroke-width="2" />
              <circle cx="35" cy="45" r="2" fill="#9A3412" />
              <circle cx="55" cy="65" r="2" fill="#9A3412" />
              <circle cx="65" cy="40" r="2" fill="#9A3412" />
              <path d="M75 15C75 15 85 5 90 10C95 15 85 30 70 35C65 25 70 20 75 15Z" fill="#DC2626" />
              <path d="M88 8L92 4" stroke="#166534" stroke-width="2" stroke-linecap="round" />
            </svg>
          </div>
          <div class="flex flex-col">
            <span
              class="font-display font-black text-2xl leading-none text-neutral-900 tracking-tight group-hover:text-primary-700 transition-colors">
              <?= $settings->store_name ?? 'Keripik Store' ?>
            </span>
            <span class="text-[11px] font-bold text-primary-600 uppercase tracking-widest mt-0.5">
              Renyah &bull; Asli
            </span>
          </div>
        </a>

        <div class="hidden md:flex flex-1 mx-10 items-center justify-between">
          <div class="flex items-center gap-8">
            <a href="<?= base_url() ?>"
              class="font-display font-semibold text-sm text-neutral-900 hover:text-primary-600 transition-colors relative group">
              Beranda
              <span
                class="absolute -bottom-1 left-0 w-0 h-[3px] bg-primary-500 rounded-full transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a href="<?= base_url('search') ?>"
              class="font-display font-semibold text-sm text-neutral-500 hover:text-primary-600 transition-colors">
              Produk
            </a>
            <a href="<?= base_url('home/about') ?>"
              class="font-display font-semibold text-sm text-neutral-500 hover:text-primary-600 transition-colors">
              Tentang Kami
            </a>
          </div>

          <form action="<?= base_url('search') ?>" method="GET" class="flex-1 max-w-md ml-8 relative group">
            <div class="relative">
              <input type="search" name="q" placeholder="Cari rasa favoritmu..."
                class="w-full pl-12 pr-5 py-3 text-sm font-medium bg-white border-2 border-primary-100 text-neutral-800 placeholder-neutral-400 rounded-full focus:outline-none focus:bg-white focus:border-primary-400 focus:ring-4 focus:ring-primary-100 transition-all duration-300 shadow-sm">
              <div
                class="absolute left-0 top-0 mt-[13px] ml-4 text-primary-300 group-focus-within:text-primary-600 transition-colors">
                <i data-lucide="search" class="w-5 h-5"></i>
              </div>
            </div>
          </form>
        </div>

        <div class="flex items-center gap-3">

          <a href="<?= base_url('cart') ?>"
            class="relative p-2.5 bg-white border-2 border-neutral-100 hover:border-primary-400 hover:bg-primary-50 text-neutral-700 rounded-full transition-all duration-300 group shadow-sm hover:shadow-soft">
            <i data-lucide="shopping-bag" class="w-5 h-5 group-hover:text-primary-600 transition-colors"></i>
            <?php if ($this->cart->total_items() > 0): ?>
            <span
              class="absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-spicy-600 text-[10px] font-bold text-white shadow-sm ring-2 ring-white animate-bounce">
              <?= $this->cart->total_items() ?>
            </span>
            <?php endif; ?>
          </a>

          <div class="hidden md:flex items-center gap-4">
            <?php if($this->session->userdata('email')): ?>
            <div class="relative" x-data>
              <button @click="userDropdown = !userDropdown" @click.outside="userDropdown = false"
                class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full hover:bg-neutral-100 transition-all duration-300 focus:outline-none border border-transparent hover:border-primary-100">
                <div
                  class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white font-display font-bold text-sm shadow-md">
                  <?= substr($this->session->userdata('username'), 0, 1) ?>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-neutral-400 transition-transform duration-200"
                  :class="{'rotate-180': userDropdown}"></i>
              </button>

              <div x-show="userDropdown" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                class="absolute right-0 mt-3 w-60 bg-white rounded-2xl shadow-card border border-neutral-100 p-2 z-50">

                <div class="px-3 py-3 bg-primary-50 rounded-xl mb-2 border border-primary-100">
                  <p class="text-[10px] text-primary-600 font-bold uppercase tracking-wider mb-0.5">Halo, Kak!</p>
                  <p class="text-sm font-display font-bold text-neutral-900 truncate">
                    <?= $this->session->userdata('username') ?></p>
                </div>

                <?php if($this->session->userdata('role') == 'admin' || $this->session->userdata('role') == 'staff'): ?>
                <a href="<?= base_url('dashboard') ?>"
                  class="flex items-center px-3 py-2.5 text-xs font-bold text-primary-700 hover:bg-primary-50 rounded-xl transition-colors mb-1">
                  <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3"></i> Dashboard Admin
                </a>
                <?php endif; ?>

                <a href="<?= base_url('profile') ?>"
                  class="flex items-center px-3 py-2.5 text-xs font-semibold text-neutral-600 hover:bg-neutral-50 rounded-xl transition-colors">
                  <i data-lucide="user" class="w-4 h-4 mr-3"></i> Profil Saya
                </a>
                <a href="<?= base_url('profile/orders') ?>"
                  class="flex items-center px-3 py-2.5 text-xs font-semibold text-neutral-600 hover:bg-neutral-50 rounded-xl transition-colors">
                  <i data-lucide="history" class="w-4 h-4 mr-3"></i> Riwayat Pesanan
                </a>

                <div class="h-px bg-neutral-100 my-2"></div>

                <a href="<?= base_url('auth/logout') ?>"
                  class="flex items-center px-3 py-2.5 text-xs font-bold text-spicy-600 hover:bg-red-50 rounded-xl transition-colors">
                  <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Keluar
                </a>
              </div>
            </div>

            <?php else: ?>
            <div class="flex items-center gap-2">
              <a href="<?= base_url('auth/login') ?>"
                class="px-5 py-2.5 text-sm font-bold text-neutral-700 hover:text-primary-600 transition">
                Masuk
              </a>
              <a href="<?= base_url('auth/register') ?>"
                class="px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-primary-500 to-primary-600 rounded-full hover:from-primary-600 hover:to-primary-700 transition-all shadow-lg shadow-primary-200 hover:-translate-y-0.5 hover:shadow-primary-300">
                Daftar
              </a>
            </div>
            <?php endif; ?>
          </div>

          <button @click="mobileMenu = !mobileMenu"
            class="md:hidden p-2.5 text-neutral-800 bg-white border border-neutral-100 rounded-full hover:bg-primary-50 transition-colors focus:outline-none">
            <i x-show="!mobileMenu" data-lucide="menu" class="w-6 h-6 stroke-[2]"></i>
            <i x-show="mobileMenu" data-lucide="x" class="w-6 h-6 stroke-[2]" x-cloak></i>
          </button>
        </div>
      </div>
    </div>

    <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
      class="md:hidden bg-white border-t border-neutral-100 shadow-2xl absolute w-full left-0 z-40 pb-6 rounded-b-3xl">

      <div class="p-5 space-y-4">
        <form action="<?= base_url('search') ?>" method="GET">
          <div class="relative">
            <input type="search" name="q" placeholder="Cari keripik..."
              class="w-full pl-11 pr-4 py-3.5 text-sm bg-neutral-50 border border-neutral-200 rounded-2xl focus:border-primary-400 focus:bg-white focus:ring-2 focus:ring-primary-100 transition font-medium text-neutral-800">
            <div class="absolute left-4 top-3.5 text-primary-400">
              <i data-lucide="search" class="w-5 h-5"></i>
            </div>
          </div>
        </form>

        <div class="grid grid-cols-1 gap-1">
          <a href="<?= base_url() ?>"
            class="flex items-center px-4 py-3.5 rounded-xl text-sm font-display font-bold text-primary-800 bg-primary-100/50">
            <i data-lucide="home" class="w-4 h-4 mr-3"></i> Beranda
          </a>
          <a href="<?= base_url('search') ?>"
            class="flex items-center px-4 py-3.5 rounded-xl text-sm font-display font-medium text-neutral-600 hover:bg-neutral-50">
            <i data-lucide="package" class="w-4 h-4 mr-3"></i> Semua Produk
          </a>
          <a href="<?= base_url('home/about') ?>"
            class="flex items-center px-4 py-3.5 rounded-xl text-sm font-display font-medium text-neutral-600 hover:bg-neutral-50">
            <i data-lucide="info" class="w-4 h-4 mr-3"></i> Tentang Kami
          </a>
        </div>

        <div class="border-t border-neutral-100 pt-4 mt-2">
          <?php if($this->session->userdata('email')): ?>
          <div class="flex items-center gap-3 mb-4 bg-primary-50/50 p-3 rounded-2xl border border-primary-100">
            <div
              class="w-10 h-10 rounded-full bg-primary-500 flex items-center justify-center text-white font-display font-bold text-lg shadow-sm">
              <?= substr($this->session->userdata('username'), 0, 1) ?>
            </div>
            <div class="overflow-hidden">
              <div class="text-sm font-bold text-neutral-900 truncate"><?= $this->session->userdata('username') ?></div>
              <div class="text-[10px] font-medium text-neutral-500 truncate">Member Setia</div>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <a href="<?= base_url('profile') ?>"
              class="flex items-center justify-center px-4 py-3 bg-white border border-neutral-200 rounded-xl text-xs font-bold text-neutral-700 shadow-sm">
              <i data-lucide="user" class="w-3.5 h-3.5 mr-2"></i> Akun
            </a>
            <a href="<?= base_url('profile/orders') ?>"
              class="flex items-center justify-center px-4 py-3 bg-white border border-neutral-200 rounded-xl text-xs font-bold text-neutral-700 shadow-sm">
              <i data-lucide="history" class="w-3.5 h-3.5 mr-2"></i> Pesanan
            </a>
            <a href="<?= base_url('auth/logout') ?>"
              class="col-span-2 flex items-center justify-center px-4 py-3 rounded-xl text-xs font-bold text-white bg-spicy-600 shadow-lg shadow-red-200">
              Keluar
            </a>
          </div>

          <?php else: ?>
          <div class="flex flex-col gap-3">
            <a href="<?= base_url('auth/login') ?>"
              class="w-full py-3.5 border-2 border-neutral-200 text-sm font-bold rounded-xl text-neutral-700 bg-white text-center hover:bg-neutral-50 transition">
              Masuk Akun
            </a>
            <a href="<?= base_url('auth/register') ?>"
              class="w-full py-3.5 text-sm font-bold rounded-xl text-white bg-primary-600 shadow-lg shadow-primary-200 text-center hover:bg-primary-700 transition">
              Daftar Sekarang
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>