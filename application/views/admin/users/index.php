<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold text-stone-800 tracking-tight">Daftar Pengguna</h1>
    <p class="text-stone-500 mt-1 text-sm font-medium">Kelola akun admin, staf dapur, dan pelanggan warung.</p>
  </div>

  <a href="<?= base_url('users/add') ?>"
    class="inline-flex items-center justify-center gap-2 bg-stone-900 hover:bg-brand-600 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-stone-200 transition-all duration-300 hover:-translate-y-1 active:scale-95 text-sm">
    <i data-lucide="user-plus" class="w-5 h-5"></i>
    Tambah Akun Baru
  </a>
</div>

<?php if($this->session->flashdata('message')): ?>
<div class="mb-6 animate-fade-in">
  <?= $this->session->flashdata('message'); ?>
</div>
<?php endif; ?>

<div class="bg-white rounded-[2.5rem] border border-stone-100 shadow-xl shadow-stone-200/40 overflow-hidden">
  <div class="overflow-x-auto custom-scrollbar">
    <table class="w-full text-left border-collapse">
      <thead class="bg-stone-50/50 border-b border-stone-100">
        <tr class="text-[10px] font-black text-stone-400 uppercase tracking-widest">
          <th class="px-6 py-5 w-20 text-center">No.</th>
          <th class="px-6 py-5">Nama Lengkap</th>
          <th class="px-6 py-5">Email & Kontak</th>
          <th class="px-6 py-5 text-center">Peran (Role)</th>
          <th class="px-6 py-5 text-center">Terdaftar</th>
          <th class="px-6 py-5 text-right">Kelola</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-stone-50">
        <?php if (!empty($users)): ?>
        <?php $no = 1; foreach($users as $user): ?>
        <tr class="hover:bg-brand-50/30 transition-colors group">

          <td class="px-6 py-4 text-center font-mono text-xs text-stone-400 font-bold">
            <?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?>
          </td>

          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <div
                class="w-10 h-10 rounded-xl bg-stone-100 flex items-center justify-center text-stone-500 font-bold text-sm border border-stone-200 shadow-sm group-hover:bg-brand-100 group-hover:text-brand-600 transition-colors">
                <?= substr($user->username, 0, 1) ?>
              </div>
              <span
                class="font-display font-bold text-stone-800 text-base leading-tight group-hover:text-brand-600 transition-colors">
                <?= $user->username ?>
              </span>
            </div>
          </td>

          <td class="px-6 py-4">
            <div class="flex items-center gap-2 text-stone-500">
              <i data-lucide="mail" class="w-3.5 h-3.5 text-stone-300"></i>
              <span class="text-sm font-medium"><?= $user->email ?></span>
            </div>
          </td>

          <td class="px-6 py-4 text-center">
            <?php 
                $role_config = [
                    'admin'    => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'border' => 'border-red-200', 'icon' => 'shield-alert'],
                    'staff'    => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'border' => 'border-orange-200', 'icon' => 'chef-hat'],
                    'customer' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'border' => 'border-green-200', 'icon' => 'smile'],
                ];
                $rc = $role_config[$user->role] ?? ['bg' => 'bg-stone-100', 'text' => 'text-stone-600', 'border' => 'border-stone-200', 'icon' => 'user'];
            ?>
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide border <?= $rc['bg'] ?> <?= $rc['text'] ?> <?= $rc['border'] ?>">
              <i data-lucide="<?= $rc['icon'] ?>" class="w-3 h-3"></i>
              <?= $user->role ?>
            </span>
          </td>

          <td class="px-6 py-4 text-center">
            <span class="text-xs font-bold text-stone-400 bg-stone-50 px-2 py-1 rounded-md border border-stone-100">
              <?= date('d M Y', strtotime($user->created_at)) ?>
            </span>
          </td>

          <td class="px-6 py-4">
            <div class="flex items-center justify-end gap-2">
              <a href="<?= base_url('users/edit/'.$user->id) ?>"
                class="p-2.5 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-brand-600 hover:border-brand-200 hover:shadow-md transition-all active:scale-90"
                title="Edit Akun">
                <i data-lucide="user-cog" class="w-4 h-4"></i>
              </a>

              <a href="<?= base_url('users/delete/'.$user->id) ?>"
                class="p-2.5 rounded-xl bg-white border border-stone-200 text-red-400 hover:text-red-600 hover:bg-red-50 hover:border-red-100 hover:shadow-md transition-all active:scale-90"
                onclick="return confirm('Yakin hapus pengguna <?= $user->username ?>? Akses mereka akan hilang permanen.')"
                title="Hapus Akun">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="p-20 text-center">
            <div class="flex flex-col items-center justify-center opacity-40">
              <i data-lucide="users" class="w-16 h-16 mb-4 text-stone-300"></i>
              <p class="font-display font-bold text-stone-800 text-xl tracking-tight">Belum Ada Pengguna</p>
              <p class="text-sm font-medium mt-1">Mulai tambahkan tim dapur atau pelanggan pertamamu.</p>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
  lucide.createIcons();
}
</script>