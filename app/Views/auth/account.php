<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl space-y-6">
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 shadow-xs">
        <h2 class="text-lg font-extrabold text-forest-900 dark:text-white mb-1">Pengaturan Akun Staff</h2>
        <p class="text-xs text-slate-500 dark:text-emerald-300/70 mb-6">Perbarui identitas akun atau ganti password login panel <?= strtoupper($staffRole ?? 'staff') ?>.</p>

        <form action="<?= site_url('akun/simpan') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= esc($user['nama'] ?? '') ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Username</label>
                    <input type="text" name="username" value="<?= esc($user['username'] ?? '') ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Email</label>
                    <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="<?= esc($user['no_hp'] ?? '') ?>"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-forest-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Password Baru (opsional)</label>
                    <input type="password" name="password_baru" placeholder="Kosongkan jika tidak ganti"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_konfirmasi" placeholder="Ulangi password baru"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition">
                    <i class="bi bi-check2-circle mr-1"></i> Simpan Perubahan Akun
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
