<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<div class="max-w-lg mx-auto py-4">
    <div class="rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 shadow-lg p-6 sm:p-8 space-y-6">
        <div class="text-center space-y-1.5">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-lg">
                WK
            </span>
            <h1 class="text-2xl font-extrabold text-forest-900 dark:text-white">Login Member</h1>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Masuk untuk checkout, gunakan voucher member, pantau pesanan &amp; Buku Bon Saya.</p>
        </div>

        <form action="<?= site_url('member/login') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold mb-1.5">Username atau Email</label>
                <input type="text" name="identifier" value="<?= esc(old('identifier')) ?>" required autofocus
                       placeholder="Masukkan username atau email"
                       class="w-full px-4 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 focus:outline-none focus:ring-2 focus:ring-limebrand-500">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="Masukkan password member"
                       class="w-full px-4 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 focus:outline-none focus:ring-2 focus:ring-limebrand-500">
            </div>
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition">
                Masuk Sekarang
            </button>
        </form>

        <p class="text-center text-xs text-slate-600 dark:text-emerald-200/80">
            Belum jadi member Warung Kembar?
            <a href="<?= site_url('member/daftar') ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Daftar Gratis (+10 Poin)</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
