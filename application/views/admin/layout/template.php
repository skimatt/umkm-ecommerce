<?php
// 1. SECURITY & LOGIC LAYER
// --------------------------------------------------------
if ($this->session->userdata('role') != 'admin' && $this->session->userdata('role') != 'staff') {
    redirect('auth/login');
}
$uri = $this->uri->segment(1); // Mengambil segmen URL pertama untuk deteksi menu aktif

// Hitung Pending Orders untuk Badge Notifikasi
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
  <title><?= $title ?? 'Admin Dashboard'; ?></title>

  <!-- FONTS: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- CSS FRAMEWORK: Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- ICONS: Lucide -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- INTERACTION: Alpine.js -->
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'sans-serif'],
        },
        colors: {
          // Konsisten dengan tema Indigo/Slate
          brand: {
            500: '#6366f1',
            600: '#4f46e5',
            700: '#4338ca',
            900: '#312e81',
          }
        }
      }
    }
  }
  </script>

  <style>
  /* Custom Scrollbar yang halus */
  .custom-scrollbar::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }

  .custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
  }

  .custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
    border-radius: 20px;
  }

  .custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #94a3b8;
  }

  [x-cloak] {
    display: none !important;
  }
  </style>
</head>

<!-- 
    LAYOUT STRUCTURE:
    h-screen + overflow-hidden pada body mencegah scroll window browser.
    Scroll hanya terjadi di dalam panel masing-masing (Sidebar & Main).
-->

<body class="bg-slate-50 font-sans antialiased h-screen flex overflow-hidden text-slate-600"
  x-data="{ sidebarOpen: false }">

  <!-- =============================================
         1. SIDEBAR (Fixed Left)
         ============================================= -->
  <!-- Mobile Backdrop -->
  <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
    class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm md:hidden"></div>

  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-white text-gray-700 
         transition-transform duration-300 ease-in-out md:translate-x-0 md:static
         md:inset-0 flex flex-col border-r border-gray-200 shadow-lg md:shadow-none">

    <!-- Header -->
    <div class="flex items-center justify-center h-16 bg-white border-b border-gray-200">
      <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-2 group">
        <div class="bg-indigo-600 text-white p-1.5 rounded-lg shadow-md group-hover:bg-indigo-500 transition">
          <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
        </div>
        <span class="text-xl font-bold tracking-tight text-gray-900">
          Admin<span class="text-indigo-600">Panel</span>
        </span>
      </a>
    </div>

    <!-- Menu -->
    <div class="flex-1 overflow-y-auto p-4">

      <!-- UTAMA -->
      <div class="space-y-3 mb-8">
        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">Utama</p>

        <a href="<?= base_url('dashboard') ?>" class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 
        <?= $uri == 'dashboard' 
        ? 'bg-indigo-600 text-white shadow-md' 
        : 'hover:bg-gray-100 text-gray-700' ?>">
          <i data-lucide="pie-chart" class="w-5 h-5 mr-3 
          <?= $uri == 'dashboard' ? 'text-white' : 'text-gray-500 group-hover:text-indigo-600' ?>">
          </i>
          <span class="font-medium">Dashboard</span>
        </a>
      </div>

      <!-- MASTER DATA -->
      <div class="space-y-3 mb-8">
        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">Master Data</p>

        <a href="<?= base_url('products') ?>" class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 
        <?= $uri == 'products' 
        ? 'bg-indigo-600 text-white shadow-md' 
        : 'hover:bg-gray-100 text-gray-700' ?>">
          <i data-lucide="package" class="w-5 h-5 mr-3 
          <?= $uri == 'products' ? 'text-white' : 'text-gray-500 group-hover:text-indigo-600' ?>">
          </i>
          <span class="font-medium">Produk</span>
        </a>

        <a href="<?= base_url('categories') ?>" class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 
        <?= $uri == 'categories' 
        ? 'bg-indigo-600 text-white shadow-md' 
        : 'hover:bg-gray-100 text-gray-700' ?>">
          <i data-lucide="tags" class="w-5 h-5 mr-3 
          <?= $uri == 'categories' ? 'text-white' : 'text-gray-500 group-hover:text-indigo-600' ?>">
          </i>
          <span class="font-medium">Kategori</span>
        </a>
      </div>

      <!-- TRANSAKSI -->
      <div class="space-y-3 mb-8">
        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">Transaksi</p>

        <a href="<?= base_url('orders') ?>" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 
        <?= $uri == 'orders' 
        ? 'bg-indigo-600 text-white shadow-md' 
        : 'hover:bg-gray-100 text-gray-700' ?>">

          <div class="flex items-center">
            <i data-lucide="shopping-cart" class="w-5 h-5 mr-3 
            <?= $uri == 'orders' ? 'text-white' : 'text-gray-500 group-hover:text-indigo-600' ?>">
            </i>
            <span class="font-medium">Pesanan</span>
          </div>

          <?php if ($pending_orders_count > 0): ?>
          <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
            <?= $pending_orders_count ?>
          </span>
          <?php endif; ?>

        </a>
      </div>

      <!-- ADMINISTRATOR -->
      <?php if ($is_super_admin): ?>
      <div class="space-y-3 mb-8">
        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">Administrator</p>

        <a href="<?= base_url('users') ?>" class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 
        <?= $uri == 'users' 
        ? 'bg-indigo-600 text-white shadow-md' 
        : 'hover:bg-gray-100 text-gray-700' ?>">
          <i data-lucide="users" class="w-5 h-5 mr-3 
          <?= $uri == 'users' ? 'text-white' : 'text-gray-500 group-hover:text-indigo-600' ?>">
          </i>
          <span class="font-medium">Pengguna</span>
        </a>

        <a href="<?= base_url('settings') ?>" class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 
        <?= $uri == 'settings' 
        ? 'bg-indigo-600 text-white shadow-md' 
        : 'hover:bg-gray-100 text-gray-700' ?>">
          <i data-lucide="settings" class="w-5 h-5 mr-3 
          <?= $uri == 'settings' ? 'text-white' : 'text-gray-500 group-hover:text-indigo-600' ?>">
          </i>
          <span class="font-medium">Pengaturan Web</span>
        </a>
      </div>
      <?php endif; ?>

    </div>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-200 bg-white">
      <a href="<?= base_url('auth/logout') ?>"
        class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 transition text-gray-600 hover:text-red-500 group">
        <i data-lucide="log-out" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
        <span class="text-sm font-medium">Keluar Aplikasi</span>
      </a>
    </div>

  </aside>


  <!-- =============================================
         2. MAIN CONTENT WRAPPER (Right Side)
         ============================================= -->
  <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

    <!-- A. TOP NAVBAR -->
    <header
      class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 z-10 sticky top-0">

      <!-- Mobile Toggle -->
      <button @click="sidebarOpen = !sidebarOpen"
        class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition">
        <i data-lucide="menu" class="w-6 h-6"></i>
      </button>

      <!-- Page Title (Desktop) -->
      <div class="hidden md:block">
        <h1 class="text-lg font-bold text-slate-800"><?= $title ?? 'Dashboard' ?></h1>
      </div>

      <!-- Right Actions -->
      <div class="flex items-center gap-4">
        <!-- Link to Frontend -->
        <a href="<?= base_url() ?>" target="_blank"
          class="hidden sm:flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition border border-indigo-100">
          <i data-lucide="external-link" class="w-4 h-4"></i>
          <span class="hidden lg:inline">Lihat Website</span>
        </a>

        <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

        <!-- Admin Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
          <button @click="open = !open" @click.outside="open = false"
            class="flex items-center gap-3 focus:outline-none group">
            <div class="text-right hidden sm:block">
              <div class="text-sm font-bold text-slate-700 group-hover:text-indigo-600 transition">
                <?= $this->session->userdata('username') ?></div>
              <div class="text-xs text-slate-500"><?= ucfirst($this->session->userdata('role')) ?></div>
            </div>
            <div
              class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-sm shadow-md ring-2 ring-white group-hover:ring-indigo-100 transition">
              <?= substr($this->session->userdata('username'), 0, 1) ?>
            </div>
          </button>

          <!-- Dropdown Content -->
          <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-1 ring-1 ring-black ring-opacity-5 z-50">
            <div class="px-4 py-2 border-b border-slate-50 md:hidden">
              <p class="text-sm font-bold text-slate-800"><?= $this->session->userdata('username') ?></p>
              <p class="text-xs text-slate-500"><?= $this->session->userdata('email') ?></p>
            </div>
            <a href="<?= base_url('settings') ?>"
              class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-indigo-600">
              <i data-lucide="settings" class="inline w-4 h-4 mr-2"></i> Pengaturan
            </a>
            <div class="border-t border-slate-100 my-1"></div>
            <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
              <i data-lucide="log-out" class="inline w-4 h-4 mr-2"></i> Keluar
            </a>
          </div>
        </div>
      </div>
    </header>

    <!-- B. CONTENT SCROLL AREA -->
    <main class="flex-1 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8 custom-scrollbar relative">

      <!-- Isi Konten Utama dari Controller -->
      <div class="max-w-7xl mx-auto">
        <?= isset($main_content) ? $main_content : '' ?>
      </div>

      <!-- Footer Dashboard Kecil -->
      <div class="mt-10 pt-6 border-t border-slate-200 text-center sm:text-left">
        <p class="text-xs text-slate-400">
          &copy; <?= date('Y') ?> Admin Panel System. All rights reserved.
        </p>
      </div>
    </main>

  </div>

  <!-- Script Init Icon -->
  <script>
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
  </script>
</body>

</html>