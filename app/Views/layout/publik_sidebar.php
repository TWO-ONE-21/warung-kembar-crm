<?php
$activeMenu = $activeMenu ?? '';
$namaToko   = $profilToko['nama_toko'] ?? 'Warung Kembar';
$navClass   = static fn (string $key): string => $activeMenu === $key
    ? 'bg-limebrand-500 text-forest-900 font-bold shadow-sm'
    : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white';
?>
<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-forest-900 text-white border-r border-forest-800 flex flex-col transform transition-transform duration-200 lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <!-- Brand -->
    <div class="h-16 px-5 flex items-center justify-between border-b border-forest-800">
        <a href="<?= site_url('/') ?>" class="flex items-center gap-3 min-w-0">
            <span class="w-10 h-10 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold text-base flex items-center justify-center shadow">
                WK
            </span>
            <div class="min-w-0">
                <p class="font-extrabold text-sm leading-tight truncate text-white"><?= esc($namaToko) ?></p>
                <p class="text-[11px] text-limebrand-400 font-medium truncate">Sembako &amp; Jajanan</p>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false" class="lg:hidden text-emerald-200 hover:text-white p-1">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3.5 py-4 space-y-5">
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-emerald-400/70">Belanja &amp; Info</p>
            <ul class="space-y-1 text-sm">
                <li>
                    <a href="<?= site_url('/') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('home') ?>">
                        <i class="bi bi-shop-window text-base"></i>
                        <span>Katalog Warung</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('checkout') ?>" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition <?= $navClass('checkout') ?>">
                        <span class="flex items-center gap-3">
                            <i class="bi bi-bag-check text-base"></i>
                            <span>Keranjang &amp; Checkout</span>
                        </span>
                        <span x-show="cartTotalQty > 0" x-cloak x-text="cartTotalQty"
                              class="px-2 py-0.5 text-xs font-extrabold rounded-full bg-limebrand-500 text-forest-900"></span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('promo') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('promo') ?>">
                        <i class="bi bi-ticket-perforated text-base"></i>
                        <span>Promo &amp; Voucher</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('ulasan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('ulasan') ?>">
                        <i class="bi bi-star-half text-base"></i>
                        <span>Ulasan Pelanggan</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('dokumentasi') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('dokumentasi') ?>">
                        <i class="bi bi-building-check text-base"></i>
                        <span>Tentang Warung</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('kontak') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('kontak') ?>">
                        <i class="bi bi-chat-square-text text-base"></i>
                        <span>Hubungi Kami</span>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-emerald-400/70">Portal Member</p>
            <?php if (! empty($memberLoggedIn)): ?>
                <ul class="space-y-1 text-sm">
                    <li>
                        <a href="<?= site_url('pesanan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('pesanan') ?>">
                            <i class="bi bi-receipt-cutoff text-base"></i>
                            <span>Pesanan Saya</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('member/hutang') ?>" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition <?= $navClass('hutang') ?>">
                            <span class="flex items-center gap-3">
                                <i class="bi bi-journal-bookmark-fill text-base"></i>
                                <span>Buku Bon Saya</span>
                            </span>
                            <?php if (($sisaBonMember ?? 0) > 0): ?>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('member/profil') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('profil') ?>">
                            <i class="bi bi-award-fill text-base"></i>
                            <span>Profil &amp; Loyalitas</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('komplain') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('komplain') ?>">
                            <i class="bi bi-headset text-base"></i>
                            <span>Komplain &amp; Bantuan</span>
                        </a>
                    </li>
                </ul>
            <?php else: ?>
                <div class="rounded-2xl bg-forest-800/80 border border-forest-700 p-3.5 text-xs space-y-2.5">
                    <p class="text-emerald-100 leading-relaxed">Daftar member untuk kumpulkan poin belanja, nikmati promo khusus member, dan pantau catatan bon secara transparan.</p>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="<?= site_url('member/login') ?>" class="text-center py-2 rounded-lg bg-forest-700 hover:bg-forest-600 text-white font-semibold transition">Login</a>
                        <a href="<?= site_url('member/daftar') ?>" class="text-center py-2 rounded-lg bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 font-bold transition">Daftar</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Footer Sidebar -->
    <div class="p-3.5 border-t border-forest-800 space-y-2">
        <?php if (! empty($staffLoggedIn)): ?>
            <a href="<?= staff_home_url($staffRole ?? 'admin') ?>"
               class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl bg-limebrand-500/15 border border-limebrand-500/40 text-limebrand-400 hover:bg-limebrand-500 hover:text-forest-900 text-xs font-bold transition">
                <i class="bi bi-speedometer2"></i>
                <span>Panel <?= strtoupper($staffRole ?? 'STAFF') ?></span>
            </a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>"
               class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-xl bg-forest-800 hover:bg-forest-700 text-emerald-200 text-xs font-semibold transition">
                <i class="bi bi-shield-lock"></i>
                <span>Login Owner / Admin</span>
            </a>
        <?php endif; ?>
    </div>
</aside>
