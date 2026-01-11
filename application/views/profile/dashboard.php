<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 font-sans min-h-[70vh] bg-[#FFFBF7]"
  style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <div class="mb-10 text-center md:text-left flex flex-col md:flex-row items-center gap-6">
    <div
      class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 border-4 border-white shadow-lg shadow-orange-100">
      <i data-lucide="chef-hat" class="w-10 h-10"></i>
    </div>
    <div>
      <h1 class="font-display text-3xl md:text-4xl font-bold text-stone-800 mb-2">Dapur Pribadi</h1>
      <p class="text-stone-500 font-medium">Kelola profil, alamat kirim, dan pantau jajanan kamu disini.</p>
    </div>
  </div>

  <div class="mb-8">
    <nav class="flex space-x-3 overflow-x-auto no-scrollbar py-2" aria-label="Tabs">

      <a href="<?= base_url('profile') ?>"
        class="group inline-flex items-center px-6 py-3 rounded-2xl text-sm font-bold transition-all duration-300 whitespace-nowrap border-2
         <?= $segment == 'profile' 
             ? 'bg-stone-800 text-white border-stone-800 shadow-lg shadow-stone-200 transform -translate-y-1' 
             : 'bg-white text-stone-500 border-stone-100 hover:border-orange-200 hover:text-orange-600 hover:bg-orange-50' ?>">
        <i data-lucide="user"
          class="w-5 h-5 mr-2 <?= $segment == 'profile' ? 'text-orange-400' : 'text-stone-400 group-hover:text-orange-500' ?>"></i>
        Profil Saya
      </a>

      <a href="<?= base_url('profile/address') ?>"
        class="group inline-flex items-center px-6 py-3 rounded-2xl text-sm font-bold transition-all duration-300 whitespace-nowrap border-2
         <?= $segment == 'address' 
             ? 'bg-stone-800 text-white border-stone-800 shadow-lg shadow-stone-200 transform -translate-y-1' 
             : 'bg-white text-stone-500 border-stone-100 hover:border-orange-200 hover:text-orange-600 hover:bg-orange-50' ?>">
        <i data-lucide="map-pin"
          class="w-5 h-5 mr-2 <?= $segment == 'address' ? 'text-orange-400' : 'text-stone-400 group-hover:text-orange-500' ?>"></i>
        Alamat Kirim
      </a>

      <a href="<?= base_url('profile/orders') ?>"
        class="group inline-flex items-center px-6 py-3 rounded-2xl text-sm font-bold transition-all duration-300 whitespace-nowrap border-2
         <?= $segment == 'orders' 
             ? 'bg-stone-800 text-white border-stone-800 shadow-lg shadow-stone-200 transform -translate-y-1' 
             : 'bg-white text-stone-500 border-stone-100 hover:border-orange-200 hover:text-orange-600 hover:bg-orange-50' ?>">
        <i data-lucide="soup"
          class="w-5 h-5 mr-2 <?= $segment == 'orders' ? 'text-orange-400' : 'text-stone-400 group-hover:text-orange-500' ?>"></i>
        Riwayat Jajan
      </a>

    </nav>
  </div>

  <?php if ($this->session->flashdata('message')): ?>
  <div
    class="mb-8 p-4 rounded-2xl bg-orange-50 border border-orange-100 text-orange-800 flex items-center gap-3 shadow-sm animate-fade-in-down">
    <div class="p-2 bg-white rounded-full text-orange-500 shadow-sm"><i data-lucide="info" class="w-5 h-5"></i></div>
    <span class="font-bold text-sm"><?= $this->session->flashdata('message'); ?></span>
  </div>
  <?php endif; ?>

  <div
    class="bg-white shadow-xl shadow-stone-200/50 border border-stone-100 rounded-[2.5rem] p-6 md:p-10 min-h-[400px] relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-stone-50 rounded-bl-full -mr-10 -mt-10 pointer-events-none"></div>
    <div class="relative z-10">
      <?= $tab_content ?>
    </div>
  </div>

</div>

<div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
  aria-modal="true">
  <div class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity opacity-100"></div>

  <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
    <div
      class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-4 border-white">

      <div class="bg-white px-4 pb-4 pt-5 sm:p-8 sm:pb-6 text-center">
        <div class="mx-auto flex h-20 w-20 flex-shrink-0 items-center justify-center rounded-full bg-red-50 mb-6">
          <i data-lucide="trash-2" class="h-10 w-10 text-red-500"></i>
        </div>
        <h3 class="font-display text-xl font-bold leading-6 text-stone-900 mb-2" id="modal-title">Hapus Alamat Ini?</h3>
        <p class="text-sm text-stone-500 max-w-xs mx-auto">
          Yakin mau hapus alamat <span id="modal-recipient-name"
            class="font-bold text-stone-800 bg-stone-100 px-1 rounded"></span>? Nanti kurirnya bingung lho mau antar
          kemana.
        </p>
      </div>

      <div class="bg-stone-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-3">
        <a href="#" id="delete-confirm-button"
          class="inline-flex w-full justify-center items-center rounded-xl bg-red-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-200 hover:bg-red-600 hover:-translate-y-0.5 transition-all sm:w-auto">
          Ya, Hapus Aja
        </a>
        <button type="button" onclick="hideDeleteModal()"
          class="inline-flex w-full justify-center items-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-stone-600 shadow-sm border border-stone-200 hover:bg-stone-100 hover:text-stone-800 sm:w-auto transition-all">
          Gak Jadi Deh
        </button>
      </div>
    </div>
  </div>
</div>

<div id="addressModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
  <div class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>

  <div class="flex min-h-full items-center justify-center p-4 text-center">
    <div
      class="relative transform overflow-hidden rounded-[2.5rem] bg-white text-left shadow-2xl transition-all w-full max-w-2xl border border-stone-100">

      <div class="flex items-center justify-between px-8 py-6 border-b border-dashed border-stone-200 bg-stone-50/50">
        <h3 class="font-display text-xl font-bold text-stone-800 flex items-center gap-2" id="modal-title-address">
          <i data-lucide="map-pin" class="w-5 h-5 text-orange-500"></i> Tambah Alamat Baru
        </h3>
        <button onclick="toggleModal('addressModal', false)"
          class="text-stone-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-full transition-colors">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <form action="<?= base_url('profile/address_store') ?>" method="post" id="address-form">
        <div class="px-8 py-6 space-y-6 max-h-[70vh] overflow-y-auto custom-scrollbar">

          <input type="hidden" name="address_id_to_edit" id="address_id_to_edit" value="">

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label for="recipient" class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2">Nama
                Penerima</label>
              <input type="text" id="recipient" name="recipient" required value="<?= $user->username ?? '' ?>"
                class="block w-full rounded-xl border-stone-200 bg-stone-50 focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all py-3 font-bold text-stone-700">
            </div>

            <div>
              <label for="phone" class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2">WhatsApp
                / HP</label>
              <input type="tel" id="phone" name="phone" required
                class="block w-full rounded-xl border-stone-200 bg-stone-50 focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all py-3 font-bold text-stone-700">
            </div>
          </div>

          <div>
            <label for="address_line_1"
              class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2">Alamat Lengkap (Jalan,
              RT/RW, Patokan)</label>
            <textarea id="address_line_1" name="address_line_1" rows="3" required
              placeholder="Contoh: Jl. Mawar No. 10, Pagar Hitam (Depan Masjid)..."
              class="block w-full rounded-xl border-stone-200 bg-stone-50 focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all py-3 font-medium text-stone-700 resize-none"></textarea>
          </div>

          <div class="grid grid-cols-2 gap-6">
            <div>
              <label for="city" class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2">Kota /
                Kab</label>
              <input type="text" id="city" name="city" required
                class="block w-full rounded-xl border-stone-200 bg-stone-50 focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all py-3 font-bold text-stone-700">
            </div>
            <div>
              <label for="postal_code"
                class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2">Kode Pos</label>
              <input type="text" id="postal_code" name="postal_code" required
                class="block w-full rounded-xl border-stone-200 bg-stone-50 focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all py-3 font-bold text-stone-700">
            </div>
          </div>

          <div
            class="relative flex items-center p-4 rounded-xl border border-stone-200 bg-stone-50 hover:border-orange-300 transition-colors">
            <div class="flex h-6 items-center">
              <input id="is_primary_checkbox" name="is_primary_checkbox" type="checkbox" value="1"
                class="h-5 w-5 rounded border-stone-300 text-orange-500 focus:ring-orange-500 cursor-pointer">
            </div>
            <div class="ml-3 text-sm leading-6">
              <label for="is_primary_checkbox" class="font-bold text-stone-800 cursor-pointer">Jadikan Alamat
                Utama</label>
              <p class="text-xs text-stone-500">Supaya pas checkout langsung terpilih otomatis.</p>
            </div>
          </div>
        </div>

        <div class="bg-stone-50 px-8 py-5 border-t border-stone-100 flex justify-end gap-3">
          <button type="button" onclick="toggleModal('addressModal', false)"
            class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-stone-600 shadow-sm border border-stone-200 hover:bg-stone-100 transition">
            Batal
          </button>
          <button type="submit" id="submit-btn"
            class="rounded-xl bg-stone-800 px-6 py-3 text-sm font-bold text-white shadow-lg hover:bg-orange-600 hover:shadow-orange-200 transition-all transform hover:-translate-y-0.5">
            Simpan Alamat
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// --- JS MODAL HANDLERS ---

function toggleModal(modalId, show) {
  const modal = document.getElementById(modalId);
  if (modal) {
    if (show) {
      modal.classList.remove('hidden');
      if (typeof lucide !== 'undefined') lucide.createIcons();
    } else {
      modal.classList.add('hidden');
    }
  }
}

// Fungsi Hapus Alamat
function showDeleteModal(addressId, recipientName) {
  const confirmButton = document.getElementById('delete-confirm-button');
  document.getElementById('modal-recipient-name').textContent = recipientName;
  confirmButton.href = '<?= base_url("profile/address_delete/") ?>' + addressId;
  toggleModal('delete-modal', true);
}

function hideDeleteModal() {
  toggleModal('delete-modal', false);
}

// Fungsi Tambah Alamat Helper
function openAddAddressModal() {
  document.getElementById('address-form').reset();
  document.getElementById('address_id_to_edit').value = '';
  document.getElementById('modal-title-address').innerHTML =
    '<i data-lucide="map-pin" class="w-5 h-5 text-orange-500"></i> Tambah Alamat Baru';
  lucide.createIcons();
  toggleModal('addressModal', true);
}

// Close on backdrop click
window.onclick = function(event) {
  const deleteModal = document.getElementById('delete-modal');
  const addressModal = document.getElementById('addressModal');
  if (event.target == deleteModal) hideDeleteModal();
  if (event.target == addressModal) toggleModal('addressModal', false);
}

// Init Icons
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>