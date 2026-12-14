<?php
$activeMenu  = $activeMenu ?? '';
$role        = $staffRole ?? strtolower((string) session('role'));
$prefix      = $routePrefix ?? ($role === 'owner' ? 'owner' : 'admin');
$namaToko    = $profilToko['nama_toko'] ?? 'Warung Kembar';
$navClass    = static fn (string $key): string => $activeMenu === $key
    ? 'bg-limebrand-500 text-forest-900 font-bold shadow-sm'
    : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white';
?>
<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-forest-900 text-white border-r border-forest-800 flex flex-col transform transition-transform duration-200 lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <!-- Brand -->
    <div class="h-16 px-5 flex items-center justify-between border-b border-forest-800">
        <a href="<?= site_url($prefix . '/dashboard') ?>" class="flex items-center gap-3 min-w-0">
            <span class="w-10 h-10 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold text-base flex items-center justify-center shadow">
                WK
            </span>
            <div class="min-w-0">
                <p class="font-extrabold text-sm leading-tight truncate"><?= esc($namaToko) ?></p>
                <p class="text-[11px] font-bold uppercase tracking-wider text-limebrand-400">
                    <?= $role === 'owner' ? 'Panel Owner' : 'Panel Admin' ?>
                </p>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false" class="lg:hidden text-emerald-200 hover:text-white p-1">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3.5 py-4 space-y-5 text-sm">
        <!-- Utama -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-emerald-400/70">Utama</p>
            <ul class="space-y-1">
                <li>
                    <a href="<?= site_url($prefix . '/dashboard') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('dashboard') ?>">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Dashboard <?= $role === 'owner' ? 'Analitik' : 'Operasional' ?></span>
                    </a>
                </li>
                <?php if ($role === 'admin'): ?>
                    <li>
                        <a href="<?= site_url('admin/kasir') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('kasir') ?>">
                            <i class="bi bi-calculator-fill"></i>
                            <span>Kasir &amp; Catat Bon</span>
                        </a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="<?= site_url('owner/rfm') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('rfm') ?>">
                            <i class="bi bi-diagram-3-fill"></i>
                            <span>Analitik RFM &amp; PBL</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="<?= site_url($prefix . '/transaksi') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('transaksi') ?>">
                        <i class="bi bi-receipt-cutoff"></i>
                        <span>Transaksi &amp; Bukti</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Khas Warung Kembar: Keuangan & Buku Bon -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-limebrand-400/80">Warung &amp; Buku Bon</p>
            <ul class="space-y-1">
                <li>
                    <a href="<?= site_url($prefix . '/hutang') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('hutang') ?>">
                        <i class="bi bi-journal-bookmark-fill"></i>
                        <span>Buku Hutang (Bon)</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url($prefix . '/kulakan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('kulakan') ?>">
                        <i class="bi bi-truck"></i>
                        <span>Belanja Stok (Kulakan)</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url($prefix . '/arus-kas') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('arus_kas') ?>">
                        <i class="bi bi-cash-stack"></i>
                        <span>Arus Kas Harian</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- CRM & Katalog -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-emerald-400/70">Pelanggan &amp; Katalog</p>
            <ul class="space-y-1">
                <li>
                    <a href="<?= site_url($prefix . '/produk') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('produk') ?>">
                        <i class="bi bi-box-seam-fill"></i>
                        <span>Produk, Stok &amp; Exp.</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url($prefix . '/pelanggan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('pelanggan') ?>">
                        <i class="bi bi-people-fill"></i>
                        <span>Data Pelanggan</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url($prefix . '/keranjang') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('keranjang') ?>">
                        <i class="bi bi-cart-check-fill"></i>
                        <span>Keranjang Aktif</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url($prefix . '/promo') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('promo') ?>">
                        <i class="bi bi-ticket-perforated-fill"></i>
                        <span>Voucher &amp; Promo</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url($prefix . '/ulasan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('ulasan') ?>">
                        <i class="bi bi-chat-square-heart-fill"></i>
                        <span>Ulasan &amp; Rating</span>
                    </a>
                </li>
            </ul>
        </div>

        <?php if ($role === 'owner'): ?>
            <div>
                <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-emerald-400/70">Laporan &amp; Pengaturan</p>
                <ul class="space-y-1">
                    <li>
                        <a href="<?= site_url('owner/laporan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('laporan') ?>">
                            <i class="bi bi-file-earmark-bar-graph-fill"></i>
                            <span>Laporan &amp; Rekap Kas</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('owner/profil') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $navClass('profil') ?>">
                            <i class="bi bi-sliders2"></i>
                            <span>Pengaturan Warung</span>
                        </a>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    </nav>

    <!-- Footer Sidebar -->
    <div class="p-3.5 border-t border-forest-800 space-y-2">
        <a href="<?= site_url('/') ?>" target="_blank"
           class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-xl bg-forest-800 hover:bg-forest-700 text-emerald-100 text-xs font-semibold transition">
            <i class="bi bi-shop"></i>
            <span>Lihat Halaman Toko</span>
        </a>
    </div>
</aside>
