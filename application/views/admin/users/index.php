<div class="mb-6 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-gray-800">Kelola Pengguna</h1>
  <a href="<?= base_url('users/add') ?>"
    class="bg-brand-600 text-white py-2 px-4 rounded-lg hover:bg-brand-700 transition flex items-center gap-2 shadow-md shadow-brand-500/30">
    <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pengguna
  </a>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-600">
      <thead class="bg-gray-50 text-gray-900 font-semibold uppercase text-xs">
        <tr>
          <th class="px-6 py-4">#</th>
          <th class="px-6 py-4">Nama</th>
          <th class="px-6 py-4">Email</th>
          <th class="px-6 py-4 text-center">Role</th>
          <th class="px-6 py-4">Tanggal Daftar</th>
          <th class="px-6 py-4 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if (!empty($users)): ?>
        <?php $no = 1; foreach($users as $user): ?>
        <tr class="hover:bg-gray-50 transition">
          <td class="px-6 py-4"><?= $no++ ?></td>
          <td class="px-6 py-4 font-medium text-gray-900"><?= $user->username ?></td>
          <td class="px-6 py-4"><?= $user->email ?></td>
          <td class="px-6 py-4 text-center">
            <?php 
                            $role_color = [
                                'admin'    => 'bg-red-100 text-red-700',
                                'staff'    => 'bg-indigo-100 text-indigo-700',
                                'customer' => 'bg-green-100 text-green-700',
                            ];
                            $cls = $role_color[$user->role] ?? 'bg-gray-100 text-gray-700';
                            ?>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?= $cls ?>">
              <?= $user->role ?>
            </span>
          </td>
          <td class="px-6 py-4 text-gray-500"><?= date('d M Y', strtotime($user->created_at)) ?></td>
          <td class="px-6 py-4 text-right flex gap-2 justify-end">
            <a href="<?= base_url('users/edit/'.$user->id) ?>"
              class="text-blue-600 hover:text-blue-800 p-2 rounded-lg bg-blue-50/50 hover:bg-blue-100 transition"
              title="Edit">
              <i data-lucide="square-pen" class="w-4 h-4"></i>
            </a>
            <a href="<?= base_url('users/delete/'.$user->id) ?>"
              class="text-red-600 hover:text-red-800 p-2 rounded-lg bg-red-50/50 hover:bg-red-100 transition"
              onclick="return confirm('Yakin hapus pengguna <?= $user->username ?>?')" title="Hapus">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="p-8 text-center text-gray-400">Belum ada data pengguna.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>