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
         class="fixed bottom-20 right-5 z-50 max-w-sm rounded-2xl px-4 py-3 text-sm font-semibold shadow-2xl flex items-center gap-2.5 border"
         :class="toast.type === 'error'
            ? 'bg-rose-600 text-white border-rose-500'
            : 'bg-forest-900 text-limebrand-500 border-limebrand-500/40'">
        <i class="bi" :class="toast.type === 'error' ? 'bi-x-circle-fill' : 'bi-check-circle-fill'"></i>
        <span x-text="toast.message"></span>
    </div>

    <!-- Floating Live Chat CS Warung Kembar -->
    <div class="fixed bottom-5 right-5 z-40">
        <div x-show="chatOpen" x-cloak x-transition
             class="mb-3 w-80 sm:w-96 rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 shadow-2xl overflow-hidden flex flex-col">
            <div class="px-4 py-3.5 bg-forest-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-limebrand-500 text-forest-900 flex items-center justify-center font-extrabold text-sm">
                        <i class="bi bi-headset"></i>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold">Live Chat Warung Kembar</p>
                        <p class="text-[11px] text-limebrand-400">Terhubung ke Tim CS &amp; Penjaga Warung</p>
                    </div>
                </div>
                <button type="button" @click="chatOpen = false" class="text-emerald-200 hover:text-white p-1">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="p-3.5 h-64 overflow-y-auto space-y-2.5 bg-forest-50/50 dark:bg-forest-950/60 text-xs">
                <template x-if="chatMessages.length === 0">
                    <div class="p-3 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 text-slate-600 dark:text-emerald-200">
                        Halo! Ada yang ingin ditanyakan soal stok sembako, pengiriman, atau pesanan? Tulis pesan di bawah ini.
                    </div>
                </template>
                <template x-for="cm in chatMessages" :key="cm.id">
                    <div class="space-y-1.5">
                        <div class="ml-6 p-2.5 rounded-2xl bg-forest-900 text-white">
                            <div class="flex justify-between gap-2 text-[10px] text-limebrand-400 font-bold mb-0.5">
                                <span x-text="cm.sender"></span>
                                <span x-text="cm.time"></span>
                            </div>
                            <p x-text="cm.message"></p>
                        </div>
                        <template x-if="cm.reply_text">
                            <div class="mr-6 p-2.5 rounded-2xl bg-white dark:bg-forest-900 border border-limebrand-500/40 text-slate-800 dark:text-emerald-100">
                                <div class="flex justify-between gap-2 text-[10px] text-forest-700 dark:text-limebrand-400 font-bold mb-0.5">
                                    <span x-text="cm.staff_nama"></span>
                                    <span x-text="cm.reply_time"></span>
                                </div>
                                <p x-text="cm.reply_text"></p>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <form @submit.prevent="sendLiveChat()" class="p-3 border-t border-slate-100 dark:border-forest-800 bg-white dark:bg-forest-900 space-y-2 text-xs">
                <template x-if="!memberLoggedIn">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="chatGuestName" required placeholder="Nama Anda *"
                               class="px-2.5 py-1.5 rounded-lg bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <input type="text" x-model="chatGuestPhone" placeholder="No. WA (opsional)"
                               class="px-2.5 py-1.5 rounded-lg bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                </template>
                <div class="flex gap-2">
                    <input type="text" x-model="chatInput" required placeholder="Ketik pesan..."
                           class="flex-1 px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <button type="submit" :disabled="chatSending"
                            class="px-3.5 py-2 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 font-extrabold transition">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
        </div>

        <button type="button" @click="chatOpen = !chatOpen; if(chatOpen) pollLiveChat();"
                class="ml-auto flex items-center gap-2 px-4 py-3 rounded-full bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-xs shadow-2xl border border-limebrand-500/40 hover:scale-105 transition">
            <i class="bi bi-chat-dots-fill text-base"></i>
            <span class="hidden sm:inline">Live Chat CS</span>
        </button>
    </div>

    <script>
        function warkemStore() {
            return {
                darkMode: false,
                sidebarOpen: false,
                cartOpen: false,
                notifOpen: false,
                chatOpen: false,
                chatMessages: [],
                chatInput: '',
                chatGuestName: '',
                chatGuestPhone: '',
                chatSending: false,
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
                },

                async pollLiveChat() {
                    try {
                        const res = await fetch('<?= site_url('live-chat/poll') ?>', {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (data.csrf_hash) this.syncCsrf(data.csrf_hash);
                        if (data.ok) this.chatMessages = data.messages || [];
                    } catch (e) {}
                },

                async sendLiveChat() {
                    if (this.chatSending || !this.chatInput.trim()) return;
                    this.chatSending = true;
                    try {
                        const fd = new FormData();
                        fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                        fd.append('pesan', this.chatInput.trim());
                        if (!this.memberLoggedIn) {
                            fd.append('nama', this.chatGuestName.trim() || 'Pengunjung Warung');
                            fd.append('no_hp', this.chatGuestPhone.trim());
                        }
                        const res = await fetch('<?= site_url('live-chat/kirim') ?>', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: fd
                        });
                        const data = await res.json();
                        if (data.csrf_hash) this.syncCsrf(data.csrf_hash);
                        if (data.ok) {
                            this.chatMessages = data.messages || [];
                            this.chatInput = '';
                        } else {
                            this.showToast(data.message || 'Gagal mengirim pesan.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Koneksi terputus saat mengirim chat.', 'error');
                    } finally {
                        this.chatSending = false;
                    }
                }
            };
        }
    </script>
</body>
</html>
