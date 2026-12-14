<!DOCTYPE html>
<html lang="id" x-data="warkemStore()" x-init="init()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? ($profilToko['nama_toko'] ?? 'Warung Kembar')) ?></title>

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
        <!-- Sidebar Storefront -->
        <?= $this->include('layout/publik_sidebar') ?>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            <?= $this->include('layout/publik_navbar') ?>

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

            <!-- Page Content -->
            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <?= $this->renderSection('content') ?>
            </main>

            <?= $this->include('layout/publik_footer') ?>
        </div>
    </div>

    <!-- Toast Notifikasi Global -->
    <div x-show="toast.show" x-cloak x-transition
         class="fixed bottom-5 right-5 z-50 max-w-sm rounded-2xl px-4 py-3 text-sm font-semibold shadow-2xl flex items-center gap-2.5 border"
         :class="toast.type === 'error'
            ? 'bg-rose-600 text-white border-rose-500'
            : 'bg-forest-900 text-limebrand-500 border-limebrand-500/40'">
        <i class="bi" :class="toast.type === 'error' ? 'bi-x-circle-fill' : 'bi-check-circle-fill'"></i>
        <span x-text="toast.message"></span>
    </div>

    <script>
        function warkemStore() {
            return {
                darkMode: false,
                sidebarOpen: false,
                cartOpen: false,
                notifOpen: false,
                memberLoggedIn: <?= ! empty($memberLoggedIn) ? 'true' : 'false' ?>,
                cartItems: <?= json_encode($cartItems ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                cartTotalQty: <?= (int) ($cartTotalQty ?? 0) ?>,
                cartSubtotal: <?= (int) ($cartSubtotal ?? 0) ?>,
                unreadNotif: <?= (int) ($unreadNotif ?? 0) ?>,
                notifItems: [],
                toast: { show: false, message: '', type: 'success' },

                init() {
                    const saved = localStorage.getItem('warkem_theme');
                    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        this.darkMode = true;
                    }
                    if (this.memberLoggedIn) {
                        this.pollNotif();
                        setInterval(() => this.pollNotif(), 15000);
                    }
                },

                toggleDark() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('warkem_theme', this.darkMode ? 'dark' : 'light');
                },

                formatRupiah(n) {
                    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => { this.toast.show = false; }, 3200);
                },

                getCsrfToken() {
                    const el = document.querySelector('meta[name="csrf-token"]');
                    return el ? el.getAttribute('content') : '';
                },

                syncCsrf(token) {
                    if (!token) return;
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', token);
                    document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach(i => i.value = token);
                },

                async copyText(text, label = 'Berhasil disalin') {
                    try {
                        await navigator.clipboard.writeText(text);
                        this.showToast(label + ': ' + text);
                    } catch (e) {
                        this.showToast('Salin manual: ' + text);
                    }
                },

                async addToCart(produkId, qty = 1, openDrawer = true) {
                    try {
                        const fd = new FormData();
                        fd.append('qty', qty);
                        fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                        const res = await fetch('<?= site_url('keranjang/tambah/') ?>' + produkId, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: fd
                        });
                        const data = await res.json();
                        if (data.csrf_hash) this.syncCsrf(data.csrf_hash);
                        if (!res.ok || !data.ok) {
                            this.showToast(data.message || 'Gagal menambah produk.', 'error');
                            return;
                        }
                        this.cartItems = data.items || [];
                        this.cartTotalQty = data.total_qty || 0;
                        this.cartSubtotal = data.subtotal || 0;
                        if (openDrawer) this.cartOpen = true;
                        this.showToast(data.message || 'Masuk keranjang!');
                    } catch (e) {
                        this.showToast('Gagal terhubung ke server.', 'error');
                    }
                },

                async updateCartQty(produkId, qty) {
                    try {
                        const fd = new FormData();
                        fd.append('qty', qty);
                        fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                        const res = await fetch('<?= site_url('keranjang/ubah/') ?>' + produkId, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: fd
                        });
                        const data = await res.json();
                        if (data.csrf_hash) this.syncCsrf(data.csrf_hash);
                        if (data.ok) {
                            this.cartItems = data.items || [];
                            this.cartTotalQty = data.total_qty || 0;
                            this.cartSubtotal = data.subtotal || 0;
                        }
                    } catch (e) {
                        this.showToast('Gagal mengubah jumlah.', 'error');
                    }
                },

                async removeCartItem(produkId) {
                    try {
                        const fd = new FormData();
                        fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                        const res = await fetch('<?= site_url('keranjang/hapus/') ?>' + produkId, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: fd
                        });
                        const data = await res.json();
                        if (data.csrf_hash) this.syncCsrf(data.csrf_hash);
                        if (data.ok) {
                            this.cartItems = data.items || [];
                            this.cartTotalQty = data.total_qty || 0;
                            this.cartSubtotal = data.subtotal || 0;
                            this.showToast('Item dihapus dari keranjang.');
                        }
                    } catch (e) {
                        this.showToast('Gagal menghapus item.', 'error');
                    }
                },

                async pollNotif() {
                    if (!this.memberLoggedIn) return;
                    try {
                        const res = await fetch('<?= site_url('notif/poll') ?>?scope=member', {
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
                        await fetch('<?= site_url('notif/baca/') ?>' + id + '?scope=member', {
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
                        await fetch('<?= site_url('notif/baca-semua') ?>?scope=member', {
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
</body>
</html>
