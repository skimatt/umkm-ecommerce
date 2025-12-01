<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title; ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>

  <script src="https://unpkg.com/lucide@latest"></script>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'sans-serif'],
        },
        colors: {
          // Kita upgrade warna 'brand' ke Indigo (Tech Blue) agar sesuai dengan Home Page baru
          brand: {
            50: '#eef2ff',
            100: '#e0e7ff',
            200: '#c7d2fe',
            500: '#6366f1',
            600: '#4f46e5', // Warna Utama (Indigo Premium)
            700: '#4338ca',
            900: '#312e81',
          }
        },
        animation: {
          'bounce-slow': 'bounce 3s infinite',
        }
      }
    }
  }
  </script>

  <style>
  /* Custom Scrollbar for nicer aesthetic */
  ::-webkit-scrollbar {
    width: 8px;
  }

  ::-webkit-scrollbar-track {
    background: #f1f5f9;
  }

  ::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
  }

  ::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }

  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }

  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

  [x-cloak] {
    display: none !important;
  }
  </style>
</head>

<body
  class="bg-slate-50 text-slate-600 font-sans antialiased flex flex-col min-h-screen selection:bg-brand-100 selection:text-brand-900">

  <nav
    class="sticky top-0 z-50 w-full border-b border-slate-200/80 bg-white/80 backdrop-blur-xl transition-all duration-300"
    x-data="{ mobileMenu: false, userDropdown: false }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-20 items-center">

        <a href="<?= base_url() ?>" class="flex-shrink-0 flex items-center gap-2.5 group hover:opacity-90 transition">
          <div
            class="bg-gradient-to-br from-brand-600 to-brand-700 text-white p-2 rounded-xl shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform duration-300">
            <i data-lucide="shopping-bag" class="w-5 h-5"></i>
          </div>
          <span class="font-extrabold text-xl tracking-tight text-slate-900">
            <?= $settings->store_name ?? 'TokoMVP' ?><span class="text-brand-600">.</span>
          </span>
        </a>

        <div class="hidden md:flex flex-1 mx-10 items-center justify-between">

          <div class="flex items-center space-x-8">
            <a href="<?= base_url() ?>"
              class="text-sm font-semibold text-slate-600 hover:text-brand-600 transition-colors relative group">
              Beranda
              <span
                class="absolute inset-x-0 -bottom-1 h-0.5 bg-brand-600 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
            </a>
            <a href="<?= base_url('search') ?>"
              class="text-sm font-medium text-slate-500 hover:text-brand-600 transition-colors">Katalog</a>
            <a href="<?= base_url('home/about') ?>"
              class="text-sm font-medium text-slate-500 hover:text-brand-600 transition-colors">Tentang Kami</a>
          </div>

          <form action="<?= base_url('search') ?>" method="GET" class="flex-1 max-w-md ml-8 relative group">
            <div class="relative">
              <input type="search" name="q" placeholder="Cari produk favoritmu..."
                class="w-full pl-11 pr-4 py-2.5 text-sm bg-slate-100 border-none text-slate-900 placeholder-slate-400 rounded-full focus:bg-white focus:ring-2 focus:ring-brand-500/50 focus:shadow-lg transition-all duration-300">
              <div
                class="absolute left-0 top-0 mt-2.5 ml-4 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                <i data-lucide="search" class="w-5 h-5"></i>
              </div>
            </div>
          </form>
        </div>

        <div class="flex items-center gap-3 sm:gap-5">

          <a href="<?= base_url('cart') ?>"
            class="relative p-2.5 text-slate-500 hover:text-brand-600 hover:bg-brand-50 rounded-full transition-all duration-300 group">
            <i data-lucide="shopping-cart" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
            <?php if ($this->cart->total_items() > 0): ?>
            <span class="absolute top-1.5 right-1.5 flex h-4 w-4">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
              <span
                class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-white text-[9px] font-bold items-center justify-center border-2 border-white">
                <?= $this->cart->total_items() ?>
              </span>
            </span>
            <?php endif; ?>
          </a>

          <div class="hidden md:flex items-center gap-4">
            <?php if($this->session->userdata('email')): ?>

            <div class="relative" x-data>
              <button @click="userDropdown = !userDropdown" @click.outside="userDropdown = false"
                class="flex items-center gap-3 pl-1 pr-2 py-1 rounded-full border border-transparent hover:bg-slate-100 hover:border-slate-200 transition-all duration-200 focus:outline-none">
                <div
                  class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center text-brand-700 font-bold uppercase ring-2 ring-white shadow-sm">
                  <?= substr($this->session->userdata('username'), 0, 1) ?>
                </div>
                <div class="flex flex-col items-start mr-1">
                  <span class="text-sm font-semibold text-slate-700 max-w-[100px] truncate leading-none mb-0.5">
                    <?= $this->session->userdata('username') ?>
                  </span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform duration-200"
                  :class="{'rotate-180': userDropdown}"></i>
              </button>

              <div x-show="userDropdown" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 py-2 ring-1 ring-black ring-opacity-5 z-50 overflow-hidden">

                <div class="px-4 py-3 border-b border-slate-50 bg-slate-50/50">
                  <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Signed in as</p>
                  <p class="text-sm font-bold text-slate-900 truncate"><?= $this->session->userdata('email') ?></p>
                </div>

                <div class="py-1">
                  <?php if($this->session->userdata('role') == 'admin' || $this->session->userdata('role') == 'staff'): ?>
                  <a href="<?= base_url('dashboard') ?>"
                    class="flex items-center px-4 py-2.5 text-sm text-brand-600 hover:bg-brand-50 hover:text-brand-700 font-medium transition-colors">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3"></i> Dashboard
                  </a>
                  <?php endif; ?>

                  <a href="<?= base_url('profile') ?>"
                    class="flex items-center px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                    <i data-lucide="user" class="w-4 h-4 mr-3 text-slate-400"></i> Akun Saya
                  </a>
                  <a href="<?= base_url('profile/orders') ?>"
                    class="flex items-center px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                    <i data-lucide="package" class="w-4 h-4 mr-3 text-slate-400"></i> Pesanan Saya
                  </a>
                </div>

                <div class="border-t border-slate-100 my-1"></div>

                <a href="<?= base_url('auth/logout') ?>"
                  class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 font-medium transition-colors">
                  <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Keluar
                </a>
              </div>
            </div>

            <?php else: ?>
            <div class="h-8 w-px bg-slate-200"></div>
            <a href="<?= base_url('auth/login') ?>"
              class="text-sm font-semibold text-slate-600 hover:text-brand-600 transition">
              Masuk
            </a>
            <a href="<?= base_url('auth/register') ?>"
              class="px-5 py-2.5 text-sm font-bold text-white bg-slate-900 rounded-full hover:bg-brand-600 transition-all duration-300 shadow-lg shadow-slate-900/20 hover:shadow-brand-600/30 hover:-translate-y-0.5">
              Daftar
            </a>
            <?php endif; ?>
          </div>

          <button @click="mobileMenu = !mobileMenu"
            class="md:hidden p-2 text-slate-600 rounded-xl hover:bg-slate-100 focus:outline-none transition-colors">
            <i x-show="!mobileMenu" data-lucide="menu" class="w-6 h-6"></i>
            <i x-show="mobileMenu" data-lucide="x" class="w-6 h-6" x-cloak></i>
          </button>
        </div>
      </div>
    </div>

    <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
      class="md:hidden bg-white border-t border-slate-100 shadow-2xl absolute w-full left-0 z-40 max-h-[85vh] overflow-y-auto">

      <form action="<?= base_url('search') ?>" method="GET" class="p-4 border-b border-slate-50">
        <div class="relative">
          <input type="search" name="q" placeholder="Mau cari apa hari ini?"
            class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:border-brand-500 focus:ring-brand-500 transition">
          <div class="absolute left-4 top-3.5 text-slate-400">
            <i data-lucide="search" class="w-5 h-5"></i>
          </div>
        </div>
      </form>

      <div class="px-2 pt-2 pb-3 space-y-1">
        <a href="<?= base_url() ?>"
          class="block px-4 py-3 rounded-xl text-base font-semibold text-brand-600 bg-brand-50 border border-brand-100">
          🏠 Beranda
        </a>
        <a href="#katalog"
          class="block px-4 py-3 rounded-xl text-base font-medium text-slate-600 hover:bg-slate-50 hover:text-brand-600 transition">
          🛍️ Katalog Produk
        </a>
        <a href="<?= base_url('home/about') ?>"
          class="block px-4 py-3 rounded-xl text-base font-medium text-slate-600 hover:bg-slate-50 hover:text-brand-600 transition">
          ℹ️ Tentang Kami
        </a>
      </div>

      <div class="border-t border-slate-100 p-4 bg-slate-50/50">
        <?php if($this->session->userdata('email')): ?>
        <div class="flex items-center gap-4 mb-6 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
          <div
            class="w-12 h-12 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold text-lg uppercase">
            <?= substr($this->session->userdata('username'), 0, 1) ?>
          </div>
          <div>
            <div class="text-base font-bold text-slate-900"><?= $this->session->userdata('username') ?></div>
            <div class="text-xs font-medium text-slate-500 truncate max-w-[200px]">
              <?= $this->session->userdata('email') ?></div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <?php if($this->session->userdata('role') == 'admin' || $this->session->userdata('role') == 'staff'): ?>
          <a href="<?= base_url('dashboard') ?>"
            class="col-span-2 flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-brand-600 shadow-md shadow-brand-500/20">
            <i data-lucide="layout-dashboard" class="w-4 h-4 mr-2"></i> Dashboard
          </a>
          <?php endif; ?>

          <a href="<?= base_url('profile') ?>"
            class="flex items-center justify-center px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
            Akun
          </a>
          <a href="<?= base_url('profile/orders') ?>"
            class="flex items-center justify-center px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
            Pesanan
          </a>
          <a href="<?= base_url('auth/logout') ?>"
            class="col-span-2 flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100">
            Keluar Aplikasi
          </a>
        </div>

        <?php else: ?>
        <div class="grid grid-cols-2 gap-3">
          <a href="<?= base_url('auth/login') ?>"
            class="flex justify-center items-center px-4 py-3 border border-slate-200 shadow-sm text-sm font-bold rounded-xl text-slate-700 bg-white hover:bg-slate-50">
            Masuk
          </a>
          <a href="<?= base_url('auth/register') ?>"
            class="flex justify-center items-center px-4 py-3 text-sm font-bold rounded-xl text-white bg-slate-900 hover:bg-slate-800 shadow-lg shadow-slate-900/20">
            Daftar Sekarang
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </nav>