<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div x-data="{ editModal: false, editItem: { id: 0, nama: '', email: '', role: 'cs' } }" class="space-y-6">
    <!-- Ringkasan Akses Staff -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Total Akun Staff</p>
            <p class="text-3xl font-extrabold text-forest-900 dark:text-white mt-1"><?= count($staffList ?? []) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Staff Aktif</p>
            <p class="text-3xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= (int) ($activeCount ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Tim CS &amp; Sales</p>
            <p class="text-3xl font-extrabold text-sky-600 dark:text-sky-400 mt-1"><?= (int) ($csCount ?? 0) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Tambah Staff Baru -->
        <div class="lg:col-span-4 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm h-fit">
            <h2 class="text-base font-extrabold text-forest-900 dark:text-white flex items-center gap-2">
                <i class="bi bi-person-plus-fill text-limebrand-600"></i>
                Tambah Akun Staff Baru
            </h2>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70 mt-1">
                Berikan akun terpisah untuk Penjaga Warung (Admin) atau CS / Sales. Jika staff berhenti, nonaktifkan akun kapan saja untuk memutus akses seketika.
            </p>

            <form action="<?= site_url('owner/staff/simpan') ?>" method="post" class="mt-4 space-y-3.5">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-emerald-100 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required placeholder="Mis. Rani Customer Care"
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-emerald-100 mb-1">Username Login</label>
                    <input type="text" name="username" value="<?= esc(old('username')) ?>" required placeholder="mis. cs_rani"
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-emerald-100 mb-1">Email Staff</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required placeholder="rani@warungkembar.id"
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-emerald-100 mb-1">Peran / Hak Akses</label>
                    <select name="role" class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                        <option value="cs" <?= old('role') === 'cs' ? 'selected' : '' ?>>CS / Sales</option>
                        <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin Warung</option>
                        <option value="owner" <?= old('role') === 'owner' ? 'selected' : '' ?>>Owner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-emerald-100 mb-1">Password Awal</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold text-sm hover:opacity-95 transition">
                    Simpan Akun Staff
                </button>
            </form>
        </div>

        <!-- Daftar Akun Staff -->
        <div class="lg:col-span-8 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-forest-900 dark:text-white">Daftar Staff Warung Kembar</h2>
                    <p class="text-xs text-slate-500 dark:text-emerald-300/70">Kelola peran, reset sandi, atau cabut akses staff kapan saja.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 dark:bg-forest-800/70 text-xs uppercase text-slate-500 dark:text-emerald-300/70">
                        <tr>
                            <th class="px-4 py-3 text-left">Staff</th>
                            <th class="px-4 py-3 text-left">Role</th>
                            <th class="px-4 py-3 text-left">Status &amp; Login Terakhir</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                        <?php foreach ($staffList as $s): ?>
                            <?php $isSelf = (int) $s['id'] === (int) session('staff_id'); ?>
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-forest-800/40">
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-slate-900 dark:text-white"><?= esc($s['nama']) ?></p>
                                    <p class="text-xs text-slate-500 dark:text-emerald-300/70">@<?= esc($s['username']) ?> &middot; <?= esc($s['email']) ?></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                        <?= $s['role'] === 'owner' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : ($s['role'] === 'cs' ? 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300') ?>">
                                        <?= esc(role_label((string) $s['role'])) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <?php if (($s['aktif'] ?? 'Y') === 'Y'): ?>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 dark:text-limebrand-400">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 dark:text-rose-400">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span> Nonaktif (Akses Diblokir)
                                        </span>
                                    <?php endif; ?>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        <?= ! empty($s['last_login_at']) ? 'Terakhir masuk: ' . date('d M Y H:i', strtotime($s['last_login_at'])) : 'Belum ada riwayat login terbaru' ?>
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                    <button type="button"
                                            @click="editItem = { id: <?= (int) $s['id'] ?>, nama: <?= htmlspecialchars(json_encode($s['nama']), ENT_QUOTES, 'UTF-8') ?>, email: <?= htmlspecialchars(json_encode($s['email']), ENT_QUOTES, 'UTF-8') ?>, role: <?= htmlspecialchars(json_encode($s['role']), ENT_QUOTES, 'UTF-8') ?> }; editModal = true;"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-forest-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-forest-800">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <?php if (! $isSelf): ?>
                                        <form action="<?= site_url('owner/staff/toggle/' . (int) $s['id']) ?>" method="post" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold <?= ($s['aktif'] ?? 'Y') === 'Y' ? 'bg-rose-50 text-rose-700 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-300' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300' ?>">
                                                <i class="bi <?= ($s['aktif'] ?? 'Y') === 'Y' ? 'bi-slash-circle' : 'bi-check-circle' ?>"></i>
                                                <?= ($s['aktif'] ?? 'Y') === 'Y' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Staff -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.outside="editModal = false" class="w-full max-w-md rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-forest-900 dark:text-white">Edit Akun Staff</h3>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-700 dark:hover:text-white"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url('owner/staff/update') ?>/' + editItem.id" method="post" class="space-y-3.5">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" x-model="editItem.nama" required
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Email</label>
                    <input type="email" name="email" x-model="editItem.email" required
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Role</label>
                    <select name="role" x-model="editItem.role"
                            class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm">
                        <option value="cs">CS / Sales</option>
                        <option value="admin">Admin Warung</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Password Baru <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3.5 py-2.5 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-forest-700 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 text-xs font-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
