<!-- HEADER SECTION -->
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Dashboard Overview</h1>
    <p class="text-slate-500 mt-1 text-sm">Selamat datang kembali, <span
        class="font-semibold text-indigo-600"><?= $this->session->userdata('username') ?></span>! Berikut ringkasan
      performa toko hari ini.</p>
  </div>
  <div class="flex gap-3">
    <!-- Date Display (Optional aesthetics) -->
    <div
      class="hidden md:flex items-center px-4 py-2 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-500 shadow-sm">
      <i data-lucide="calendar" class="w-4 h-4 mr-2 text-slate-400"></i>
      <?= date('d M Y') ?>
    </div>

    <a href="<?= base_url() ?>" target="_blank"
      class="inline-flex items-center px-4 py-2 bg-indigo-50 text-indigo-700 text-sm font-semibold rounded-lg hover:bg-indigo-100 border border-indigo-100 transition shadow-sm">
      <i data-lucide="external-link" class="w-4 h-4 mr-2"></i>
      Lihat Website
    </a>
  </div>
</div>

<!-- FLASH MESSAGE -->
<?php if($this->session->flashdata('message')): ?>
<div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-100 text-blue-700 text-sm flex items-center shadow-sm">
  <i data-lucide="info" class="w-5 h-5 mr-3"></i>
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<!-- 1. KPI CARDS (Stats) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

  <!-- Card 1: Income -->
  <div
    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all duration-300 group">
    <div class="flex justify-between items-start mb-4">
      <div
        class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
        <i data-lucide="banknote" class="w-6 h-6"></i>
      </div>
      <!-- Optional: Trend Indicator -->
      <!-- <span class="flex items-center text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">+12%</span> -->
    </div>
    <div>
      <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total Pendapatan</p>
      <h3 class="text-2xl font-extrabold text-slate-800 mt-1">
        Rp <?= number_format($stats['income'] ?? 0, 0, ',', '.') ?>
      </h3>
    </div>
  </div>

  <!-- Card 2: Total Orders -->
  <div
    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all duration-300 group">
    <div class="flex justify-between items-start mb-4">
      <div
        class="p-3 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
        <i data-lucide="shopping-bag" class="w-6 h-6"></i>
      </div>
    </div>
    <div>
      <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total Pesanan</p>
      <h3 class="text-2xl font-extrabold text-slate-800 mt-1">
        <?= number_format($stats['total_orders'] ?? 0) ?>
      </h3>
    </div>
  </div>

  <!-- Card 3: Pending Orders (Alert Color) -->
  <div
    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
    <!-- Decoration for emphasis -->
    <?php if(($stats['pending_orders'] ?? 0) > 0): ?>
    <div class="absolute right-0 top-0 w-16 h-16 bg-amber-50 rounded-bl-full -mr-8 -mt-8 z-0"></div>
    <?php endif; ?>

    <div class="flex justify-between items-start mb-4 relative z-10">
      <div
        class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
        <i data-lucide="clock" class="w-6 h-6"></i>
      </div>
    </div>
    <div class="relative z-10">
      <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Perlu Diproses</p>
      <h3 class="text-2xl font-extrabold text-slate-800 mt-1">
        <?= number_format($stats['pending_orders'] ?? 0) ?>
      </h3>
    </div>
  </div>

  <!-- Card 4: Products -->
  <div
    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all duration-300 group">
    <div class="flex justify-between items-start mb-4">
      <div
        class="p-3 rounded-xl bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors">
        <i data-lucide="package" class="w-6 h-6"></i>
      </div>
    </div>
    <div>
      <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Produk Aktif</p>
      <h3 class="text-2xl font-extrabold text-slate-800 mt-1">
        <?= number_format($stats['total_products'] ?? 0) ?>
      </h3>
    </div>
  </div>
</div>

<!-- 2. CHARTS SECTION -->
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

  <!-- Line Chart: Daily Revenue (Takes 2 columns) -->
  <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
    <div class="flex justify-between items-center mb-6">
      <div>
        <h2 class="text-lg font-bold text-slate-800">Pendapatan Minggu Ini</h2>
        <p class="text-xs text-slate-400">Tren penjualan 7 hari terakhir</p>
      </div>
      <!-- Optional Filter Button -->
      <button class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
        <i data-lucide="more-horizontal" class="w-5 h-5"></i>
      </button>
    </div>
    <div class="relative h-72 w-full">
      <canvas id="revenueChart"></canvas>
    </div>
  </div>

  <!-- Bar Chart: Top Categories (Takes 1 column) -->
  <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
    <div class="mb-6">
      <h2 class="text-lg font-bold text-slate-800">Kategori Terlaris</h2>
      <p class="text-xs text-slate-400">Berdasarkan jumlah item terjual</p>
    </div>
    <div class="relative h-72 w-full flex items-center justify-center">
      <canvas id="categoryChart"></canvas>
    </div>
  </div>
</div>

<!-- 3. RECENT ORDERS TABLE -->
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
    <div>
      <h2 class="text-lg font-bold text-slate-800">Pesanan Terbaru</h2>
      <p class="text-xs text-slate-400 mt-0.5">5 transaksi terakhir yang masuk</p>
    </div>
    <a href="<?= base_url('orders') ?>"
      class="group flex items-center text-sm text-indigo-600 font-semibold hover:text-indigo-700 transition">
      Lihat Semua
      <i data-lucide="arrow-right" class="w-4 h-4 ml-1 transition-transform group-hover:translate-x-1"></i>
    </a>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] tracking-wider font-bold">
        <tr>
          <th class="px-6 py-4 rounded-tl-lg">ID Order</th>
          <th class="px-6 py-4">Pelanggan</th>
          <th class="px-6 py-4">Total</th>
          <th class="px-6 py-4">Status</th>
          <th class="px-6 py-4 rounded-tr-lg">Tanggal</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-sm">
        <?php foreach($latest_orders as $order): ?>
        <tr class="hover:bg-indigo-50/30 transition duration-150">
          <!-- ID -->
          <td class="px-6 py-4 font-mono font-medium text-slate-600">
            #<?= $order->order_number ?>
          </td>

          <!-- Customer -->
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <!-- Avatar Placeholder -->
              <div
                class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500 border border-slate-200">
                <?= substr($order->customer_name, 0, 1) ?>
              </div>
              <div>
                <div class="font-bold text-slate-800"><?= $order->customer_name ?></div>
                <div class="text-xs text-slate-400"><?= $order->customer_email ?></div>
              </div>
            </div>
          </td>

          <!-- Total -->
          <td class="px-6 py-4 font-bold text-slate-700">
            Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
          </td>

          <!-- Status Badge -->
          <td class="px-6 py-4">
            <?php 
                            $status_styles = [
                                'pending'   => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20',
                                'confirmed' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20',
                                'processing'=> 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20',
                                'completed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
                                'cancelled' => 'bg-red-50 text-red-700 ring-1 ring-red-600/20',
                            ];
                            $cls = $status_styles[$order->status] ?? 'bg-slate-100 text-slate-600 ring-1 ring-slate-400/20';
                            
                            // Status Icon Logic
                            $icons = [
                                'pending'   => 'clock',
                                'confirmed' => 'check-circle', 
                                'processing'=> 'loader', 
                                'completed' => 'check-circle-2', 
                                'cancelled' => 'x-circle'
                            ];
                            $icon_name = $icons[$order->status] ?? 'circle';
                        ?>
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide <?= $cls ?>">
              <i data-lucide="<?= $icon_name ?>" class="w-3 h-3"></i>
              <?= $order->status ?>
            </span>
          </td>

          <!-- Date -->
          <td class="px-6 py-4 text-slate-500">
            <?= date('d M Y', strtotime($order->order_date)) ?>
          </td>
        </tr>
        <?php endforeach; ?>

        <?php if(empty($latest_orders)): ?>
        <tr>
          <td colspan="5" class="p-12 text-center text-slate-400 bg-white">
            <div class="flex flex-col items-center justify-center">
              <i data-lucide="inbox" class="w-12 h-12 mb-3 text-slate-200"></i>
              <p>Belum ada data pesanan terbaru.</p>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- SCRIPTS FOR CHARTS -->
<script>
// Data from Controller
const dailyRevenue = <?= json_encode($daily_revenue) ?>;
const categorySales = <?= json_encode($category_sales) ?>;

// Common Chart Options
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.color = '#64748b'; // slate-500

// --- 1. LINE CHART (Pendapatan) ---
const ctxRevenue = document.getElementById('revenueChart').getContext('2d');

// Gradient Background
let gradientRevenue = ctxRevenue.createLinearGradient(0, 0, 0, 400);
gradientRevenue.addColorStop(0, 'rgba(79, 70, 229, 0.2)'); // brand-600 low opacity
gradientRevenue.addColorStop(1, 'rgba(79, 70, 229, 0)');

new Chart(ctxRevenue, {
  type: 'line',
  data: {
    labels: dailyRevenue.labels,
    datasets: [{
      label: 'Pendapatan (Rp)',
      data: dailyRevenue.revenue,
      borderColor: '#4f46e5', // brand-600
      backgroundColor: gradientRevenue,
      borderWidth: 2,
      tension: 0.4, // Smooth curves
      pointBackgroundColor: '#ffffff',
      pointBorderColor: '#4f46e5',
      pointBorderWidth: 2,
      pointRadius: 4,
      pointHoverRadius: 6,
      fill: true
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        backgroundColor: '#1e293b',
        padding: 12,
        cornerRadius: 8,
        displayColors: false,
        callbacks: {
          label: function(context) {
            let value = context.parsed.y;
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: {
          color: '#f1f5f9', // slate-100
          borderDash: [5, 5]
        },
        ticks: {
          callback: function(value) {
            if (value >= 1000000) return (value / 1000000) + 'jt';
            if (value >= 1000) return (value / 1000) + 'rb';
            return value;
          }
        }
      },
      x: {
        grid: {
          display: false
        }
      }
    }
  }
});

// --- 2. BAR CHART (Kategori) ---
const ctxCategory = document.getElementById('categoryChart').getContext('2d');
new Chart(ctxCategory, {
  type: 'doughnut', // Changed to Doughnut for variety in dashboard
  data: {
    labels: categorySales.labels,
    datasets: [{
      data: categorySales.quantities,
      backgroundColor: [
        '#4f46e5', // indigo-600
        '#0ea5e9', // sky-500
        '#10b981', // emerald-500
        '#f59e0b', // amber-500
        '#ef4444', // red-500
      ],
      borderWidth: 0,
      hoverOffset: 4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          usePointStyle: true,
          padding: 20,
          font: {
            size: 11
          }
        }
      }
    }
  }
});
</script>