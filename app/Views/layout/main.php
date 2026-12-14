<!DOCTYPE html>
<html lang="id" x-data="warkemStaff()" x-init="init()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Panel Staff') ?> — <?= esc($profilToko['nama_toko'] ?? 'Warung Kembar') ?></title>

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
                        forest: {
                            950: '#03120B',
                            900: '#051C12',
                            800: '#072F1F',
                            700: '#0F4A31',
                            600: '#166534',
                            500: '#1A3E30',
                            100: '#E5F2EC',
                            50:  '#F4F6F5',
                        },
                        limebrand: {
                            300: '#D9FA66',
                            400: '#C4F72C',
                            500: '#B4F105',
                            600: '#9AD100',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-forest-50 text-slate-900 dark:bg-forest-950 dark:text-emerald-50 font-sans antialiased transition-colors duration-200 min-h-screen flex flex-col">

    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/50 backdrop-blur-xs z-40 lg:hidden"></div>

    <div class="flex flex-1 min-h-screen">
        <?= $this->include('layout/sidebar') ?>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            <?= $this->include('layout/navbar') ?>

            <!-- Flash Messages -->
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2">
                <?php if ($msg = session()->getFlashdata('success')): ?>
                    <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2.5">
                        <i class="bi bi-check-circle-fill text-emerald-600 dark:text-limebrand-500"></i>
                        <span><?= esc($msg) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($err = session()->getFlashdata('error')): ?>
                    <div class="rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 px-4 py-3 text-sm text-rose-800 dark:text-rose-200 flex items-center gap-2.5">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600 dark:text-rose-400"></i>
                        <span><?= esc($err) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <?= $this->renderSection('content') ?>
            </main>

            <?= $this->include('layout/footer') ?>
        </div>
    </div>

    <!-- Global Lightbox Bukti Pembayaran (Klik Nama Pelanggan / Tombol Bukti) -->
    <div x-show="lightbox.open" x-cloak x-transition
         @keydown.escape.window="lightbox.open = false"
         class="fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="lightbox.open = false"
             class="max-w-xl w-full rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 shadow-2xl overflow-hidden">
            <div class="px-5 py-3.5 bg-forest-900 text-white flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-sm font-extrabold text-limebrand-400 truncate" x-text="lightbox.title"></p>
                    <p class="text-xs text-emerald-200 truncate" x-text="lightbox.subtitle"></p>
                </div>
                <button type="button" @click="lightbox.open = false" class="p-1.5 rounded-lg hover:bg-forest-800 text-white">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="p-4 bg-forest-50 dark:bg-forest-950 flex flex-col items-center justify-center min-h-64">
                <template x-if="lightbox.imgUrl">
                    <img :src="lightbox.imgUrl" alt="Bukti Pembayaran" class="max-h-[65vh] w-auto rounded-xl border border-slate-200 dark:border-forest-700 shadow">
                </template>
                <template x-if="!lightbox.imgUrl">
                    <div class="text-center py-8 space-y-2 text-slate-500 dark:text-emerald-200/70">
                        <i class="bi bi-image text-4xl"></i>
                        <p class="text-sm font-semibold">Pelanggan belum mengunggah bukti pembayaran.</p>
                    </div>
                </template>
            </div>
            <div class="px-5 py-3 bg-white dark:bg-forest-900 border-t border-slate-100 dark:border-forest-800 flex items-center justify-between gap-2">
                <a x-show="lightbox.detailUrl" :href="lightbox.detailUrl"
                   class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
                    Buka Detail Transaksi &rarr;
                </a>
                <button type="button" @click="lightbox.open = false"
                        class="px-4 py-1.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-bold">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function warkemStaff() {
            return {
                darkMode: false,
                sidebarOpen: false,
                notifOpen: false,
                unreadNotif: <?= (int) ($unreadNotif ?? 0) ?>,
                notifItems: [],
                lightbox: { open: false, title: '', subtitle: '', imgUrl: '', detailUrl: '' },

                init() {
                    const saved = localStorage.getItem('warkem_theme');
                    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        this.darkMode = true;
                    }
                    this.pollNotif();
                    setInterval(() => this.pollNotif(), 15000);
                },

                toggleDark() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('warkem_theme', this.darkMode ? 'dark' : 'light');
                },

                openLightbox(title, subtitle, imgUrl, detailUrl = '') {
                    this.lightbox = { open: true, title, subtitle, imgUrl, detailUrl };
                },

                getCsrfToken() {
                    const el = document.querySelector('meta[name="csrf-token"]');
                    return el ? el.getAttribute('content') : '';
                },

                async pollNotif() {
                    try {
                        const res = await fetch('<?= site_url('notif/poll') ?>?scope=staff', {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (data.ok) {
                            this.unreadNotif = data.unread || 0;
                            this.notifItems = data.items || [];
                        }
                    } catch (e) {}
                },

                async markNotifRead(id, url) {
                    try {
                        const fd = new FormData();
                        fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                        await fetch('<?= site_url('notif/baca/') ?>' + id + '?scope=staff', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: fd
                        });
                    } catch (e) {}
                    if (url) window.location.href = url;
                    else this.pollNotif();
                },

                async markAllNotifRead() {
                    try {
                        const fd = new FormData();
                        fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                        await fetch('<?= site_url('notif/baca-semua') ?>?scope=staff', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: fd
                        });
                        this.unreadNotif = 0;
                        this.notifItems = this.notifItems.map(n => ({ ...n, is_read: 1 }));
                    } catch (e) {}
                }
            };
        }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
