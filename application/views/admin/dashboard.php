<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
  <div>
    <h1 class="font-display text-3xl font-black text-neutral-900 tracking-tight">Dashboard Overview</h1>
    <p class="text-neutral-500 mt-2 text-sm font-medium">
      Halo <span
        class="font-bold text-primary-600 bg-primary-50 px-2 py-0.5 rounded-md border border-primary-100"><?= $this->session->userdata('username') ?></span>,
      siap memproses pesanan hari ini?
    </p>
  </div>
  <div class="flex gap-3">
    <div
      class="hidden md:flex items-center px-4 py-2.5 bg-white border border-neutral-200 rounded-xl text-xs font-bold text-neutral-500 shadow-sm">
      <i data-lucide="calendar" class="w-4 h-4 mr-2 text-neutral-400"></i>
      <?= date('d F Y') ?>
    </div>

    <a href="<?= base_url() ?>" target="_blank"
      class="inline-flex items-center px-5 py-2.5 bg-neutral-900 text-white text-sm font-bold rounded-xl hover:bg-primary-600 transition-all duration-300 shadow-xl shadow-primary-900/10 hover:-translate-y-0.5">
      <i data-lucide="store" class="w-4 h-4 mr-2"></i>
      Lihat Toko
    </a>
  </div>
</div>

<?php if($this->session->flashdata('message')): ?>
<div
  class="mb-8 p-4 rounded-2xl bg-primary-50 border border-primary-100 text-primary-800 text-sm font-bold flex items-center shadow-sm animate-fade-in">
  <div class="p-1.5 bg-white rounded-full mr-3 text-primary-500 shadow-sm border border-primary-100">
    <i data-lucide="bell-ring" class="w-4 h-4"></i>
  </div>
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

  <div
    class="bg-white p-6 rounded-[2rem] border border-neutral-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
    <div class="flex justify-between items-start mb-4">
      <div
        class="p-3.5 rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300 shadow-sm">
        <i data-lucide="banknote" class="w-6 h-6"></i>
      </div>
      <div
        class="bg-emerald-50 px-2 py-1 rounded-full text-[10px] font-black text-emerald-600 flex items-center gap-1 uppercase tracking-wide">
        <i data-lucide="trending-up" class="w-3 h-3"></i> Profit
      </div>
    </div>
    <div>
      <p class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em]">Total Omzet</p>
      <h3 class="text-2xl font-display font-black text-neutral-900 mt-1 truncate tracking-tight">
        Rp <?= number_format($stats['income'] ?? 0, 0, ',', '.') ?>
      </h3>
    </div>
  </div>

  <div
    class="bg-white p-6 rounded-[2rem] border border-primary-100 shadow-lg shadow-primary-500/5 hover:shadow-xl hover:border-primary-200 transition-all duration-300 group relative overflow-hidden">
    <?php if(($stats['pending_orders'] ?? 0) > 0): ?>
    <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary-100 rounded-full blur-2xl z-0 animate-pulse"></div>
    <span class="absolute top-6 right-6 flex h-3 w-3">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
      <span class="relative inline-flex rounded-full h-3 w-3 bg-primary-500"></span>
    </span>
    <?php endif; ?>

    <div class="flex justify-between items-start mb-4 relative z-10">
      <div
        class="p-3.5 rounded-2xl bg-primary-50 text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-colors duration-300 shadow-sm">
        <i data-lucide="package-search" class="w-6 h-6"></i>
      </div>
    </div>
    <div class="relative z-10">
      <p class="text-[10px] font-black text-primary-400 uppercase tracking-[0.2em]">Perlu Dikirim</p>
      <h3 class="text-2xl font-display font-black text-neutral-900 mt-1">
        <?= number_format($stats['pending_orders'] ?? 0) ?> <span
          class="text-sm font-bold text-neutral-400">Paket</span>
      </h3>
    </div>
  </div>

  <div
    class="bg-white p-6 rounded-[2rem] border border-neutral-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
    <div class="flex justify-between items-start mb-4">
      <div
        class="p-3.5 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300 shadow-sm">
        <i data-lucide="shopping-bag" class="w-6 h-6"></i>
      </div>
    </div>
    <div>
      <p class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em]">Total Transaksi</p>
      <h3 class="text-2xl font-display font-black text-neutral-900 mt-1">
        <?= number_format($stats['total_orders'] ?? 0) ?> <span class="text-sm font-bold text-neutral-400">Order</span>
      </h3>
    </div>
  </div>

  <div
    class="bg-white p-6 rounded-[2rem] border border-neutral-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
    <div class="flex justify-between items-start mb-4">
      <div
        class="p-3.5 rounded-2xl bg-purple-50 text-purple-600 group-hover:bg-purple-500 group-hover:text-white transition-colors duration-300 shadow-sm">
        <i data-lucide="layers" class="w-6 h-6"></i>
      </div>
    </div>
    <div>
      <p class="text-[10px] font-black text-neutral-400 uppercase tracking-[0.2em]">Varian Aktif</p>
      <h3 class="text-2xl font-display font-black text-neutral-900 mt-1">
        <?= number_format($stats['total_products'] ?? 0) ?> <span class="text-sm font-bold text-neutral-400">SKU</span>
      </h3>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

  <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-[2rem] border border-neutral-100 shadow-sm">
    <div class="flex justify-between items-center mb-6">
      <div>
        <h2 class="text-lg font-display font-black text-neutral-900 tracking-tight">Tren Penjualan</h2>
        <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest mt-1">7 Hari Terakhir</p>
      </div>
      <div class="p-2 bg-neutral-50 rounded-xl text-neutral-400">
        <i data-lucide="bar-chart-2" class="w-5 h-5"></i>
      </div>
    </div>
    <div class="relative h-72 w-full">
      <canvas id="revenueChart"></canvas>
    </div>
  </div>

  <div class="bg-white p-6 md:p-8 rounded-[2rem] border border-neutral-100 shadow-sm">
    <div class="mb-6 text-center">
      <h2 class="text-lg font-display font-black text-neutral-900 tracking-tight">Varian Terlaris</h2>
      <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest mt-1">Berdasarkan Kuantitas</p>
    </div>
    <div class="relative h-64 w-full flex items-center justify-center">
      <canvas id="categoryChart"></canvas>
    </div>
  </div>
</div>

<div class="bg-white rounded-[2rem] border border-neutral-100 shadow-sm overflow-hidden">
  <div class="p-6 md:p-8 border-b border-dashed border-neutral-200 flex justify-between items-center bg-neutral-50/30">
    <div>
      <h2 class="text-lg font-display font-black text-neutral-900 flex items-center gap-2">
        <i data-lucide="history" class="w-5 h-5 text-primary-500"></i> Transaksi Terbaru
      </h2>
    </div>
    <a href="<?= base_url('orders') ?>"
      class="group flex items-center text-[10px] font-black uppercase tracking-widest text-primary-600 hover:text-primary-700 transition bg-primary-50 px-4 py-2 rounded-xl hover:bg-primary-100">
      Lihat Semua
      <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-1 transition-transform group-hover:translate-x-1"></i>
    </a>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-neutral-50 text-neutral-400 uppercase text-[9px] tracking-[0.2em] font-black">
        <tr>
          <th class="px-6 md:px-8 py-4">ID Order</th>
          <th class="px-6 md:px-8 py-4">Pelanggan</th>
          <th class="px-6 md:px-8 py-4">Total</th>
          <th class="px-6 md:px-8 py-4">Status</th>
          <th class="px-6 md:px-8 py-4 text-right">Waktu</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-neutral-100 text-sm font-medium">
        <?php foreach($latest_orders as $order): ?>
        <tr class="hover:bg-primary-50/10 transition duration-150">
          <td class="px-6 md:px-8 py-4">
            <span class="font-mono font-bold text-neutral-600 bg-neutral-100 px-2 py-1 rounded">
              #<?= $order->order_number ?>
            </span>
          </td>

          <td class="px-6 md:px-8 py-4">
            <div class="flex items-center gap-3">
              <div
                class="w-8 h-8 rounded-full bg-gradient-to-br from-neutral-800 to-neutral-900 flex items-center justify-center text-xs font-bold text-white shadow-sm">
                <?= substr($order->customer_name, 0, 1) ?>
              </div>
              <div>
                <div class="font-bold text-neutral-800"><?= $order->customer_name ?></div>
              </div>
            </div>
          </td>

          <td class="px-6 md:px-8 py-4 font-black text-neutral-700">
            Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
          </td>

          <td class="px-6 md:px-8 py-4">
            <?php 
                $status_styles = [
                    'pending'    => 'bg-amber-100 text-amber-700 border-amber-200',
                    'confirmed'  => 'bg-blue-100 text-blue-700 border-blue-200',
                    'processing' => 'bg-primary-100 text-primary-700 border-primary-200',
                    'shipped'    => 'bg-purple-100 text-purple-700 border-purple-200',
                    'completed'  => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                    'cancelled'  => 'bg-red-100 text-red-700 border-red-200',
                ];
                $icon_map = [
                    'pending' => 'clock', 'confirmed' => 'check', 'processing' => 'flame',
                    'shipped' => 'truck', 'completed' => 'check-circle', 'cancelled' => 'x'
                ];
                $cls = $status_styles[$order->status] ?? 'bg-neutral-100 text-neutral-600';
                $icn = $icon_map[$order->status] ?? 'circle';
            ?>
            <span
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide border <?= $cls ?>">
              <i data-lucide="<?= $icn ?>" class="w-3 h-3"></i>
              <?= $order->status ?>
            </span>
          </td>

          <td class="px-6 md:px-8 py-4 text-neutral-400 text-[10px] font-bold text-right uppercase tracking-widest">
            <?= date('d M • H:i', strtotime($order->order_date)) ?>
          </td>
        </tr>
        <?php endforeach; ?>

        <?php if(empty($latest_orders)): ?>
        <tr>
          <td colspan="5" class="p-12 text-center text-neutral-400">
            <div class="flex flex-col items-center justify-center opacity-60">
              <i data-lucide="inbox" class="w-12 h-12 mb-3 stroke-[1.5]"></i>
              <p class="font-bold text-neutral-500">Belum ada pesanan.</p>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// DATA INJECTION FROM PHP
const dailyRevenue = <?= json_encode($daily_revenue) ?>;
const categorySales = <?= json_encode($category_sales) ?>;

// CONFIG
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = '#a1a1aa';

// 1. LINE CHART (REVENUE)
const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
let gradient = ctxRevenue.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(249, 115, 22, 0.2)'); // primary-500
gradient.addColorStop(1, 'rgba(249, 115, 22, 0)');

new Chart(ctxRevenue, {
  type: 'line',
  data: {
    labels: dailyRevenue.labels,
    datasets: [{
      label: 'Omzet',
      data: dailyRevenue.revenue,
      borderColor: '#f97316', // Primary Orange
      backgroundColor: gradient,
      borderWidth: 3,
      tension: 0.4,
      pointBackgroundColor: '#fff',
      pointBorderColor: '#f97316',
      pointBorderWidth: 2,
      pointRadius: 4,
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
        backgroundColor: '#18181b', // neutral-900
        padding: 12,
        titleFont: {
          family: "'Poppins', sans-serif"
        },
        callbacks: {
          label: function(context) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: {
          color: '#f4f4f5',
          borderDash: [5, 5]
        },
        ticks: {
          font: {
            weight: '600',
            size: 10
          }
        }
      },
      x: {
        grid: {
          display: false
        },
        ticks: {
          font: {
            weight: '600',
            size: 10
          }
        }
      }
    }
  }
});

// 2. DOUGHNUT CHART (CATEGORIES)
const ctxCategory = document.getElementById('categoryChart').getContext('2d');
new Chart(ctxCategory, {
  type: 'doughnut',
  data: {
    labels: categorySales.labels,
    datasets: [{
      data: categorySales.quantities,
      backgroundColor: [
        '#f97316', // Orange
        '#7c2d12', // Dark Brown
        '#fbbf24', // Amber
        '#d97706', // Dark Yellow
        '#57534e', // Stone
      ],
      borderWidth: 0,
      hoverOffset: 15
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '75%',
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          usePointStyle: true,
          padding: 20,
          font: {
            size: 11,
            weight: '700'
          },
          color: '#525252'
        }
      }
    }
  }
});
</script>