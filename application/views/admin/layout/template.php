<?php
// 1. SECURITY & LOGIC LAYER
if ($this->session->userdata('role') != 'admin' && $this->session->userdata('role') != 'staff') {
    redirect('auth/login');
}
$uri = $this->uri->segment(1); 

$pending_orders_count = 0;
if (isset($this->db)) {
    $pending_orders_count = $this->db->where('status', 'pending')->count_all_results('orders');
}

$is_super_admin = ($this->session->userdata('role') == 'admin');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Admin Panel - Keripik Premium'; ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap"
    rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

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
          },
          neutral: {
            50: '#fafafa',
            100: '#f4f4f5',
            200: '#e4e4e7',
            800: '#27272a',
            900: '#18181b', // SideBar Bg
          }
        }
      }
    }
  }
  </script>

  <style>
  .custom-scrollbar::-webkit-scrollbar {
    width: 5px;
  }

  .custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
  }

  .custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e4e4e7;
    border-radius: 10px;
  }

  .custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #f97316;
  }

  [x-cloak] {
    display: none !important;
  }
  </style>
</head>

<body class="bg-[#F8F9FA] font-sans antialiased h-screen flex overflow-hidden text-neutral-800"
  x-data="{ sidebarOpen: false }">

  <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
    class="fixed inset-0 z-40 bg-neutral-900/40 backdrop-blur-sm md:hidden"></div>

  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-neutral-900 text-white transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 flex flex-col shadow-2xl">

    <div class="flex items-center px-8 h-24 border-b border-white/5">
      <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-3 group">
        <div
          class="bg-primary-500 text-white p-2.5 rounded-xl shadow-lg shadow-primary-500/20 transform group-hover:rotate-6 transition-transform">
          <i data-lucide="package" class="w-6 h-6"></i>
        </div>
        <div class="flex flex-col">
          <span class="font-display font-black text-xl tracking-tighter text-white">
            ADMIN<span class="text-primary-500">POS</span>
          </span>
          <span class="text-[9px] font-black text-neutral-500 uppercase tracking-[0.2em]">Premium Snacks</span>
        </div>
      </a>
    </div>

    <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-8">

      <div>
        <p class="px-4 text-[10px] font-black text-neutral-600 uppercase tracking-[0.2em] mb-4">Main Menu</p>
        <a href="<?= base_url('dashboard') ?>"
          class="flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 text-sm font-bold mb-1 group
           <?= $uri == 'dashboard' ? 'bg-primary-600 text-white shadow-xl shadow-primary-900/20' : 'text-neutral-400 hover:bg-white/5 hover:text-white' ?>">
          <i data-lucide="layout-grid" class="w-5 h-5 mr-3 <?= $uri == 'dashboard' ? '' : 'text-neutral-500' ?>"></i>
          <span>Ringkasan Bisnis</span>
        </a>
      </div>

      <div>
        <p class="px-4 text-[10px] font-black text-neutral-600 uppercase tracking-[0.2em] mb-4">
          Inventory
        </p>

        <div class="space-y-1">

          <!-- Daftar Keripik -->
          <a href="<?= base_url('products') ?>" class="flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 text-sm font-bold group
      <?= $uri == 'products'
        ? 'bg-primary-600 text-white shadow-xl shadow-primary-900/20'
        : 'text-neutral-400 hover:bg-white/5 hover:text-white' ?>">

            <i data-lucide="cookie" class="w-5 h-5 mr-3 <?= $uri == 'products' ? '' : 'text-neutral-500' ?>"></i>

            <span>Daftar Keripik</span>
          </a>

          <!-- Kategori Rasa -->
          <a href="<?= base_url('categories') ?>" class="flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 text-sm font-bold group
      <?= $uri == 'categories'
        ? 'bg-primary-600 text-white shadow-xl shadow-primary-900/20'
        : 'text-neutral-400 hover:bg-white/5 hover:text-white' ?>">

            <i data-lucide="layers" class="w-5 h-5 mr-3 <?= $uri == 'categories' ? '' : 'text-neutral-500' ?>"></i>

            <span>Kategori Rasa</span>
          </a>

        </div>
      </div>

      <div>
        <p class="px-4 text-[10px] font-black text-neutral-600 uppercase tracking-[0.2em] mb-4">Transaction</p>
        <a href="<?= base_url('orders') ?>"
          class="flex items-center justify-between px-4 py-3.5 rounded-xl transition-all duration-300 text-sm font-bold
          <?= $uri == 'orders' ? 'bg-primary-600 text-white shadow-xl shadow-primary-900/20' : 'text-neutral-400 hover:bg-white/5 hover:text-white' ?>">
          <div class="flex items-center">
            <i data-lucide="shopping-cart" class="w-5 h-5 mr-3 <?= $uri == 'orders' ? '' : 'text-neutral-500' ?>"></i>
            <span>Pesanan Masuk</span>
          </div>
          <?php if ($pending_orders_count > 0): ?>
          <span class="bg-primary-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full animate-bounce">
            <?= $pending_orders_count ?>
          </span>
          <?php endif; ?>
        </a>
      </div>

      <?php if ($is_super_admin): ?>
      <div>
        <p class="px-4 text-[10px] font-black text-neutral-600 uppercase tracking-[0.2em] mb-4">System</p>
        <div class="space-y-1">
          <a href="<?= base_url('users') ?>"
            class="flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 text-sm font-bold group
            <?= $uri == 'users' ? 'bg-primary-600 text-white shadow-xl shadow-primary-900/20' : 'text-neutral-400 hover:bg-white/5 hover:text-white' ?>">
            <i data-lucide="users-2" class="w-5 h-5 mr-3 <?= $uri == 'users' ? '' : 'text-neutral-500' ?>"></i>
            <span>Pelanggan</span>
          </a>
          <a href="<?= base_url('settings') ?>"
            class="flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 text-sm font-bold group
            <?= $uri == 'settings' ? 'bg-primary-600 text-white shadow-xl shadow-primary-900/20' : 'text-neutral-400 hover:bg-white/5 hover:text-white' ?>">
            <i data-lucide="settings" class="w-5 h-5 mr-3 <?= $uri == 'settings' ? '' : 'text-neutral-500' ?>"></i>
            <span>Konfigurasi Toko</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

    </div>

    <div class="p-6 border-t border-white/5 bg-black/20">
      <a href="<?= base_url('auth/logout') ?>"
        class="flex items-center justify-center gap-3 px-4 py-3.5 rounded-xl bg-white/5 border border-white/10 text-white font-bold text-xs uppercase tracking-widest hover:bg-primary-600 hover:border-transparent transition-all group">
        <i data-lucide="power" class="w-4 h-4 text-primary-500 group-hover:text-white"></i>
        <span>Logout</span>
      </a>
    </div>
  </aside>

  <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

    <header
      class="h-20 bg-white/80 backdrop-blur-md border-b border-neutral-200 flex items-center justify-between px-8 z-20">

      <div class="flex items-center gap-4">
        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg hover:bg-neutral-100 transition">
          <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
        <h1 class="hidden md:block font-display text-xl font-black text-neutral-800 tracking-tight">
          <?= $title ?? 'Overview' ?></h1>
      </div>

      <div class="flex items-center gap-6">
        <a href="<?= base_url() ?>" target="_blank"
          class="hidden sm:flex items-center gap-2 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-neutral-500 bg-neutral-100 hover:bg-primary-500 hover:text-white rounded-full transition-all border border-neutral-200">
          <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          <span>Visit Shop</span>
        </a>

        <button class="relative p-2 text-neutral-400 hover:text-primary-600 transition">
          <i data-lucide="bell" class="w-6 h-6"></i>
          <?php if($pending_orders_count > 0): ?>
          <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-primary-500 rounded-full border-2 border-white"></span>
          <?php endif; ?>
        </button>

        <div class="relative" x-data="{ open: false }">
          <button @click="open = !open" @click.outside="open = false"
            class="flex items-center gap-3 p-1 rounded-full hover:bg-neutral-100 transition border border-transparent">
            <div
              class="w-9 h-9 rounded-full bg-neutral-900 text-white flex items-center justify-center font-black text-sm border-2 border-white shadow-md">
              <?= substr($this->session->userdata('username'), 0, 1) ?>
            </div>
            <i data-lucide="chevron-down" class="w-4 h-4 text-neutral-400 transition-transform duration-200"
              :class="{'rotate-180': open}"></i>
          </button>

          <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl border border-neutral-100 p-2 z-50">

            <div class="px-4 py-3 bg-neutral-50 rounded-xl mb-2">
              <p class="text-xs font-black text-neutral-900"><?= $this->session->userdata('username') ?></p>
              <p class="text-[10px] text-neutral-400 font-bold uppercase mt-0.5"><?= $this->session->userdata('role') ?>
              </p>
            </div>

            <a href="<?= base_url('settings') ?>"
              class="flex items-center px-4 py-2.5 text-xs font-bold text-neutral-600 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition-colors">
              <i data-lucide="user-cog" class="w-4 h-4 mr-3"></i> Profil Admin
            </a>
            <div class="h-px bg-neutral-100 my-1"></div>
            <a href="<?= base_url('auth/logout') ?>"
              class="flex items-center px-4 py-2.5 text-xs font-bold text-red-500 hover:bg-red-50 rounded-lg transition-colors">
              <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Keluar
            </a>
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto p-8 lg:p-10 custom-scrollbar">
      <div class="max-w-7xl mx-auto pb-12">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <h2 class="font-display text-3xl font-black text-neutral-900 tracking-tight"><?= $title ?? 'Dashboard' ?>
            </h2>
            <p class="text-neutral-400 text-sm font-medium mt-1 uppercase tracking-widest text-[10px]">Pusat Kendali
              Keripik Singkong Premium</p>
          </div>

          <div
            class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-neutral-400 bg-white px-4 py-2 rounded-xl shadow-sm border border-neutral-100">
            <i data-lucide="home" class="w-3 h-3"></i>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-primary-600"><?= $uri ?></span>
          </div>
        </div>

        <div class="animate-fade-in">
          <?= isset($main_content) ? $main_content : '' ?>
        </div>
      </div>

      <footer
        class="mt-auto py-8 border-t border-dashed border-neutral-200 flex flex-col sm:flex-row justify-between items-center gap-4 opacity-50">
        <p class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em]">
          &copy; <?= date('Y') ?> <?= $settings->store_name ?? 'Snack' ?> Admin.
        </p>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-neutral-400">
          <span>Local UMKM Naik Kelas</span>
          <i data-lucide="award" class="w-3 h-3 text-primary-500"></i>
        </div>
      </footer>
    </main>

  </div>

  <script>
  // Initialize Icons
  document.addEventListener("DOMContentLoaded", function() {
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  });
  </script>
</body>

</html>