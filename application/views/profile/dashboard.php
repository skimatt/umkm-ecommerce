<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 font-sans min-h-[70vh]">

  <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 font-sans min-h-[70vh]">


    <!-- HEADER SECTION -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Akun Saya</h1>
      <p class="text-slate-500 mt-1">Kelola informasi profil, alamat pengiriman, dan riwayat belanja Anda.</p>
    </div>

    <!-- NAVIGATION TABS -->
    <div class="mb-8 border-b border-slate-200">
      <nav class="-mb-px flex space-x-8 overflow-x-auto no-scrollbar" aria-label="Tabs">

        <!-- Tab: Profil -->
        <a href="<?= base_url('profile') ?>" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200 whitespace-nowrap
                          <?= $segment == 'profile' 
                              ? 'border-indigo-600 text-indigo-600' 
                              : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' ?>">
          <i data-lucide="user"
            class="w-5 h-5 mr-2 <?= $segment == 'profile' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' ?>"></i>
          Profil Diri
        </a>

        <!-- Tab: Alamat -->
        <a href="<?= base_url('profile/address') ?>" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200 whitespace-nowrap
                          <?= $segment == 'address' 
                              ? 'border-indigo-600 text-indigo-600' 
                              : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' ?>">
          <i data-lucide="map-pin"
            class="w-5 h-5 mr-2 <?= $segment == 'address' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' ?>"></i>
          Alamat Pengiriman
        </a>

        <!-- Tab: Pesanan -->
        <a href="<?= base_url('profile/orders') ?>" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200 whitespace-nowrap
                          <?= $segment == 'orders' 
                              ? 'border-indigo-600 text-indigo-600' 
                              : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' ?>">
          <i data-lucide="package"
            class="w-5 h-5 mr-2 <?= $segment == 'orders' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' ?>"></i>
          Riwayat Pesanan
        </a>
      </nav>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if ($this->session->flashdata('message')): ?>
    <div
      class="mb-6 p-4 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 flex items-center gap-3 shadow-sm animate-fade-in-down">
      <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
      <?= $this->session->flashdata('message'); ?>
    </div>
    <?php endif; ?>

    <!-- DYNAMIC CONTENT AREA -->
    <div class="bg-white shadow-sm border border-slate-200 rounded-2xl p-6 md:p-8 min-h-[400px]">
      <?= $tab_content ?>
    </div>

  </div>
</div>

<!-- ========================================== -->
<!-- MODAL 1: DELETE CONFIRMATION               -->
<!-- ========================================== -->
<div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
  aria-modal="true">
  <!-- Backdrop -->
  <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity opacity-100"></div>

  <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
    <div
      class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">

      <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
        <div class="sm:flex sm:items-start">
          <div
            class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
            <i data-lucide="alert-triangle" class="h-6 w-6 text-red-600"></i>
          </div>
          <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
            <h3 class="text-lg font-bold leading-6 text-slate-900" id="modal-title">Hapus Alamat?</h3>
            <div class="mt-2">
              <p class="text-sm text-slate-500">
                Apakah Anda yakin ingin menghapus alamat penerima <span id="modal-recipient-name"
                  class="font-bold text-slate-800"></span>? Data yang dihapus tidak dapat dikembalikan.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
        <a href="#" id="delete-confirm-button"
          class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-colors">
          Ya, Hapus
        </a>
        <button type="button" onclick="hideDeleteModal()"
          class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2.5 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">
          Batal
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: ADD/EDIT ADDRESS                  -->
<!-- ========================================== -->
<div id="addressModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
  <!-- Backdrop -->
  <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>

  <div class="flex min-h-full items-center justify-center p-4 text-center">
    <div
      class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-2xl border border-slate-100">

      <!-- Modal Header -->
      <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
        <h3 class="text-lg font-bold text-slate-800" id="modal-title-address">Tambah Alamat Baru</h3>
        <button onclick="toggleModal('addressModal', false)"
          class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-2 rounded-lg transition-colors">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form action="<?= base_url('profile/address_store') ?>" method="post" id="address-form">
        <div class="px-6 py-6 space-y-5 max-h-[70vh] overflow-y-auto custom-scrollbar">

          <input type="hidden" name="address_id_to_edit" id="address_id_to_edit" value="">

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nama Penerima -->
            <div>
              <label for="recipient" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Penerima</label>
              <input type="text" id="recipient" name="recipient" required value="<?= $user->username ?? '' ?>"
                class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5">
            </div>

            <!-- No Telepon -->
            <div>
              <label for="phone" class="block text-sm font-bold text-slate-700 mb-1.5">Nomor Telepon</label>
              <input type="tel" id="phone" name="phone" required
                class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5">
            </div>
          </div>

          <!-- Alamat Lengkap -->
          <div>
            <label for="address_line_1" class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Lengkap</label>
            <textarea id="address_line_1" name="address_line_1" rows="3" required
              placeholder="Nama Jalan, No. Rumah, RT/RW..."
              class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5"></textarea>
          </div>

          <div class="grid grid-cols-2 gap-5">
            <div>
              <label for="city" class="block text-sm font-bold text-slate-700 mb-1.5">Kota/Kabupaten</label>
              <input type="text" id="city" name="city" required
                class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5">
            </div>
            <div>
              <label for="postal_code" class="block text-sm font-bold text-slate-700 mb-1.5">Kode Pos</label>
              <input type="text" id="postal_code" name="postal_code" required
                class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5">
            </div>
          </div>

          <!-- Checkbox Utama -->
          <div class="relative flex items-start pt-2">
            <div class="flex h-6 items-center">
              <input id="is_primary_checkbox" name="is_primary_checkbox" type="checkbox" value="1"
                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
            </div>
            <div class="ml-3 text-sm leading-6">
              <label for="is_primary_checkbox" class="font-medium text-slate-900">Jadikan Alamat Utama</label>
              <p class="text-slate-500">Alamat ini akan dipilih otomatis saat checkout.</p>
            </div>
          </div>
        </div>

        <!-- Footer Modal -->
        <div class="bg-slate-50 px-6 py-4 border-t border-slate-100 flex justify-end gap-3">
          <button type="button" onclick="toggleModal('addressModal', false)"
            class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition">
            Batal
          </button>
          <button type="submit" id="submit-btn"
            class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
            Simpan Alamat
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// --- JS MODAL HANDLERS ---

// Fungsi untuk menampilkan/menyembunyikan modal
function toggleModal(modalId, show) {
  const modal = document.getElementById(modalId);
  if (modal) {
    if (show) {
      modal.classList.remove('hidden');
      // Refresh icons ketika modal muncul (penting untuk icon dinamis)
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }
    } else {
      modal.classList.add('hidden');
    }
  }
}

// Fungsi Hapus Alamat
function showDeleteModal(addressId, recipientName) {
  const confirmButton = document.getElementById('delete-confirm-button');
  document.getElementById('modal-recipient-name').textContent = recipientName;

  // Set link href
  confirmButton.href = '<?= base_url("profile/address_delete/") ?>' + addressId;

  toggleModal('delete-modal', true);
}

function hideDeleteModal() {
  toggleModal('delete-modal', false);
}

// Fungsi Tambah Alamat (Optional Helper)
function openAddAddressModal() {
  // Reset Form
  document.getElementById('address-form').reset();
  document.getElementById('address_id_to_edit').value = '';
  document.getElementById('modal-title-address').textContent = 'Tambah Alamat Baru';
  toggleModal('addressModal', true);
}

// Close on backdrop click
window.onclick = function(event) {
  const deleteModal = document.getElementById('delete-modal');
  const addressModal = document.getElementById('addressModal');

  if (event.target == deleteModal) {
    hideDeleteModal();
  }
  if (event.target == addressModal) {
    toggleModal('addressModal', false);
  }
}

// Init Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>