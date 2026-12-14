<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('warkem_theme') === 'dark' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login Staff — Warung Kembar') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('template/assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        forest: { 950: '#03120B', 900: '#051C12', 800: '#072F1F', 700: '#0F4A31', 50: '#F4F6F5' },
                        limebrand: { 400: '#C4F72C', 500: '#B4F105' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-forest-50 dark:bg-forest-950 text-slate-900 dark:text-emerald-50 font-sans flex items-center justify-center p-4">

    <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 rounded-3xl overflow-hidden shadow-2xl border border-slate-200 dark:border-forest-800 bg-white dark:bg-forest-900">
        <!-- Kolom Kiri: Visual Brand Forest Green + Lime -->
        <div class="md:col-span-5 bg-gradient-to-br from-forest-900 via-forest-800 to-forest-700 text-white p-8 flex flex-col justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-3 mb-6">
                    <span class="w-11 h-11 rounded-2xl bg-limebrand-500 text-forest-900 font-extrabold text-lg flex items-center justify-center shadow">WK</span>
                    <div>
                        <p class="font-extrabold text-base leading-tight"><?= esc($profilToko['nama_toko'] ?? 'Warung Kembar') ?></p>
                        <p class="text-xs text-limebrand-400">Portal Owner, Admin &amp; CS</p>
                    </div>
                </div>
                <h1 class="text-2xl font-extrabold leading-snug">Kelola Operasional Warung dalam Satu Panel.</h1>
                <p class="text-xs text-emerald-100/80 mt-3 leading-relaxed">
                    Pantau transaksi harian, buku bon pelanggan, kulakan stok, peringatan produk kedaluwarsa, serta loyalitas member secara terpadu.
                </p>
            </div>

            <div class="rounded-2xl bg-white/10 border border-white/15 p-4 text-xs space-y-1">
                <p class="font-bold text-limebrand-400 text-[11px] uppercase tracking-wider">Akses Internal Terbatas</p>
                <p class="text-emerald-100/85 leading-relaxed">Gunakan akun Owner, Penjaga Warung (Admin), atau CS / Sales yang terdaftar untuk mengakses panel manajemen.</p>
            </div>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-extrabold text-forest-900 dark:text-white">Login Staff Warung</h2>
                    <p class="text-xs text-slate-500 dark:text-emerald-300/70 mt-0.5">Masuk sebagai Owner, Penjaga Warung, atau CS / Sales</p>
                </div>
                <button type="button"
                        @click="darkMode = !darkMode; localStorage.setItem('warkem_theme', darkMode ? 'dark' : 'light')"
                        class="w-9 h-9 rounded-xl border border-slate-200 dark:border-forest-700 flex items-center justify-center text-slate-600 dark:text-limebrand-400">
                    <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-stars-fill'"></i>
                </button>
            </div>

            <?php if ($err = session()->getFlashdata('error')): ?>
                <div class="mb-4 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 px-4 py-3 text-xs font-medium text-rose-700 dark:text-rose-200">
                    <i class="bi bi-exclamation-circle-fill mr-1"></i> <?= esc($err) ?>
                </div>
            <?php endif; ?>
            <?php if ($ok = session()->getFlashdata('success')): ?>
                <div class="mb-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-xs font-medium text-emerald-700 dark:text-emerald-200">
                    <i class="bi bi-check-circle-fill mr-1"></i> <?= esc($ok) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('proses-login') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Username atau Email</label>
                    <input type="text" name="username" value="<?= esc(old('username')) ?>" required autofocus
                           placeholder="Masukkan username atau email"
                           class="w-full px-4 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Password</label>
                    <input type="password" name="password" required
                           placeholder="Masukkan password"
                           class="w-full px-4 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 focus:outline-none focus:ring-2 focus:ring-limebrand-500">
                </div>
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition shadow-lg">
                    Masuk ke Dashboard <i class="bi bi-arrow-right ml-1"></i>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 dark:border-forest-800 flex items-center justify-between text-xs text-slate-500 dark:text-emerald-300/70">
                <a href="<?= site_url('/') ?>" class="font-semibold hover:text-forest-900 dark:hover:text-limebrand-400">
                    &larr; Kembali ke Katalog Warung
                </a>
                <a href="<?= site_url('member/login') ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
                    Login Pelanggan (Member)
                </a>
            </div>
        </div>
    </div>
</body>
</html>
