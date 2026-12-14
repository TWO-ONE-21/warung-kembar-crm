<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<div class="max-w-xl mx-auto py-4">
    <div class="rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 shadow-lg p-6 sm:p-8 space-y-6">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-limebrand-500/20 text-forest-800 dark:text-limebrand-400">
                <i class="bi bi-gift-fill"></i> Bonus +10 Poin Selamat Datang
            </span>
            <h1 class="text-2xl font-extrabold text-forest-900 dark:text-white pt-1">Daftar Member Warung Kembar</h1>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Belanja sembako &amp; jajanan makin hemat dengan poin loyalitas, voucher khusus member, dan pencatatan bon transparan.</p>
        </div>

        <form action="<?= site_url('member/daftar') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Username *</label>
                    <input type="text" name="username" value="<?= esc(old('username')) ?>" required placeholder="contoh: andi_saputra"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Email *</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required placeholder="email@contoh.com"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">No. WhatsApp</label>
                    <input type="text" name="no_hp" value="<?= esc(old('no_hp')) ?>" placeholder="08xxxxxxxxxx"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold mb-1.5">Tanggal Lahir <span class="font-normal text-slate-400">(opsional, untuk voucher spesial ulang tahun)</span></label>
                    <input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir')) ?>"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1.5">Alamat Lengkap (untuk pengantaran sekitar warung)</label>
                <textarea name="alamat" rows="2" placeholder="Gang / Dusun / RT RW"
                          class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc(old('alamat')) ?></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Password (min. 6 karakter) *</label>
                    <input type="password" name="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Konfirmasi Password *</label>
                    <input type="password" name="password_confirm" required
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition">
                Buat Akun Member
            </button>
        </form>

        <p class="text-center text-xs text-slate-600 dark:text-emerald-200/80">
            Sudah punya akun?
            <a href="<?= site_url('member/login') ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Login Member di sini</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
