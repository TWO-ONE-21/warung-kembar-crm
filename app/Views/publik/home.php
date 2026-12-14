<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$namaToko  = $profilToko['nama_toko'] ?? 'Warung Kembar';
$rataRate  = (float) ($ratingSummary['rata_rata'] ?? 0);
$totalRate = (int) ($ratingSummary['total'] ?? 0);
?>
<div class="space-y-8">
    <?php if (! empty($memberLoggedIn) && ! empty($memberData)): ?>
        <?php
        $katPel = (string) ($memberData['kategori_pelanggan'] ?? 'Baru');
        $katInfo = match ($katPel) {
            'VIP'   => ['badge' => 'Pelanggan VIP Warung Kembar', 'tone' => 'bg-amber-400 text-forest-950', 'desc' => 'Nikmati prioritas pengantaran barang, kupon eksklusif Champions, serta dukungan layanan cepat dari tim CS kami.'],
            'Loyal' => ['badge' => 'Pelanggan Loyal Warung Kembar', 'tone' => 'bg-limebrand-500 text-forest-900', 'desc' => 'Terima kasih sudah rutin berbelanja! Cek voucher khusus pelanggan setia dan kumpulkan poin lebih banyak lagi.'],
            default => ['badge' => 'Pelanggan Baru Warung Kembar', 'tone' => 'bg-sky-400 text-forest-950', 'desc' => 'Selamat bergabung! Gunakan poin selamat datang Anda atau manfaatkan voucher khusus transaksi pertama.'],
        };
        ?>
        <section class="rounded-2xl bg-white dark:bg-forest-900 border border-limebrand-500/40 p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4 shadow-xs">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-0.5 rounded-full text-xs font-extrabold <?= esc($katInfo['tone']) ?>"><?= esc($katInfo['badge']) ?></span>
                    <span class="text-xs font-bold text-slate-500 dark:text-emerald-300/80">Poin Anda: <?= number_format((int) ($memberData['poin'] ?? 0), 0, ',', '.') ?> pts</span>
                </div>
                <p class="text-sm font-bold text-forest-900 dark:text-white">Halo, <?= esc($memberData['nama']) ?>!</p>
                <p class="text-xs text-slate-600 dark:text-emerald-200/80"><?= esc($katInfo['desc']) ?></p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs">
                <a href="<?= site_url('promo') ?>" class="px-3.5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Lihat Promo Saya</a>
                <a href="<?= site_url('komplain') ?>" class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-forest-700 font-bold">Layanan &amp; Komplain</a>
            </div>
        </section>
    <?php endif; ?>

    <!-- Hero Banner Forest Dark Green + Neon Lime -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-forest-900 via-forest-800 to-forest-700 text-white p-6 sm:p-10 shadow-xl">
        <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-limebrand-500/15 blur-2xl pointer-events-none"></div>
        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-limebrand-500/20 border border-limebrand-500/40 text-limebrand-400 text-xs font-bold">
                    <i class="bi bi-stars"></i> Warung Sembako &amp; Aneka Jajanan Harian
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold leading-tight tracking-tight">
                    Belanja Harian Lebih Praktis di <span class="text-limebrand-500"><?= esc($namaToko) ?></span>
                </h1>
                <p class="text-sm text-emerald-100/85 max-w-2xl leading-relaxed">
                    Pesan sembako, jajanan pasar, kue basah, snack kiloan, hingga frozen food langsung dari HP. Nikmati poin belanja member, promo menarik, serta catatan Buku Bon yang transparan.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#katalog" class="px-5 py-2.5 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 font-extrabold text-sm transition shadow">
                        Belanja Sekarang <i class="bi bi-arrow-down-short"></i>
                    </a>
                    <a href="<?= site_url('promo') ?>" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition">
                        <i class="bi bi-ticket-perforated mr-1"></i> <?= (int) ($promoCount ?? 0) ?> Promo Aktif
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                    <p class="text-[11px] uppercase tracking-wider text-emerald-200 font-semibold">Rating Warung</p>
                    <p class="text-2xl font-extrabold text-limebrand-400 mt-1"><?= number_format($rataRate, 1) ?> <i class="bi bi-star-fill text-lg"></i></p>
                    <p class="text-xs text-emerald-100/80 mt-0.5"><?= $totalRate ?> ulasan terverifikasi</p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                    <p class="text-[11px] uppercase tracking-wider text-emerald-200 font-semibold">Sistem Bayar</p>
                    <p class="text-lg font-extrabold text-white mt-1">Transfer &middot; QRIS</p>
                    <p class="text-xs text-emerald-100/80 mt-0.5">COD &amp; Buku Bon Member</p>
                </div>
                <div class="col-span-2 rounded-2xl bg-forest-950/50 border border-limebrand-500/25 p-4 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-limebrand-500 text-forest-900 flex items-center justify-center text-lg shrink-0">
                        <i class="bi bi-journal-check"></i>
                    </span>
                    <div class="text-xs">
                        <p class="font-bold text-white">Transparansi Buku Bon &amp; Kontrol Kedaluwarsa</p>
                        <p class="text-emerald-200/80">Semua jajanan dipantau tanggal expired-nya dan riwayat bon tercatat rapi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Kategori & Pencarian Mobile -->
    <section id="katalog" class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-forest-900 dark:text-white">Katalog Produk Warung</h2>
                <p class="text-xs text-slate-500 dark:text-emerald-300/70">Pilih kategori atau klik produk untuk melihat detail &amp; stok.</p>
            </div>
            <form action="<?= site_url('/') ?>#katalog" method="get" class="sm:hidden flex gap-2">
                <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" placeholder="Cari produk..."
                       class="flex-1 px-3.5 py-2 rounded-xl text-sm bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700">
                <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-bold">Cari</button>
            </form>
        </div>

        <!-- Pill Kategori -->
        <div class="flex flex-wrap gap-2">
            <?php
            $katAktif = $kategoriAktif ?? 'semua';
            $baseQ    = ! empty($keyword) ? '&q=' . urlencode($keyword) : '';
            ?>
            <a href="<?= site_url('/') ?>?kategori=semua<?= $baseQ ?>#katalog"
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition <?= $katAktif === 'semua'
                   ? 'bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 shadow'
                   : 'bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 text-slate-700 dark:text-emerald-100 hover:border-forest-700' ?>">
                Semua Produk
            </a>
            <?php foreach (($kategoriList ?? []) as $kat): ?>
                <a href="<?= site_url('/') ?>?kategori=<?= urlencode($kat) . $baseQ ?>#katalog"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition <?= $katAktif === $kat
                       ? 'bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 shadow'
                       : 'bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 text-slate-700 dark:text-emerald-100 hover:border-forest-700' ?>">
                    <?= esc($kat) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Grid Produk -->
        <?php if (empty($produkList)): ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-10 text-center space-y-2">
                <i class="bi bi-basket text-4xl text-slate-300 dark:text-forest-700"></i>
                <p class="font-bold text-sm">Produk tidak ditemukan.</p>
                <a href="<?= site_url('/') ?>" class="inline-block text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($produkList as $p): ?>
                    <?php
                    $stok  = (int) ($p['stok'] ?? 0);
                    $exp   = expired_status_badge($p['tanggal_expired'] ?? null);
                    $img   = produk_img_url($p['gambar'] ?? '');
                    ?>
                    <article class="group rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition flex flex-col">
                        <a href="<?= site_url('detail-produk/' . (int) $p['id']) ?>" class="relative aspect-square bg-forest-100 dark:bg-forest-950 overflow-hidden block">
                            <img src="<?= esc($img) ?>" alt="<?= esc($p['nmproduk']) ?>"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-extrabold bg-forest-900/90 text-limebrand-400 backdrop-blur">
                                <?= esc($p['kategori']) ?>
                            </span>
                            <?php if ($stok <= 0): ?>
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-600 text-white">Habis</span>
                            <?php elseif ($stok <= (int) ($p['min_stok'] ?? 5)): ?>
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-500 text-forest-950">Sisa <?= $stok ?></span>
                            <?php endif; ?>
                        </a>

                        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <a href="<?= site_url('detail-produk/' . (int) $p['id']) ?>"
                                   class="font-bold text-sm leading-snug text-forest-900 dark:text-white hover:text-forest-600 dark:hover:text-limebrand-400 line-clamp-2">
                                    <?= esc($p['nmproduk']) ?>
                                </a>
                                <div class="flex items-center justify-between mt-1.5 text-[11px] text-slate-500 dark:text-emerald-300/70">
                                    <span>Stok: <strong><?= $stok ?></strong> <?= esc($p['satuan'] ?? 'pcs') ?></span>
                                    <?php if ($exp['status'] === 'safe'): ?>
                                        <span class="text-emerald-600 dark:text-emerald-400">Fresh</span>
                                    <?php elseif ($exp['status'] === 'warning'): ?>
                                        <span class="text-amber-600 dark:text-amber-400 font-semibold"><?= esc($exp['label']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="space-y-2.5 pt-2 border-t border-slate-100 dark:border-forest-800">
                                <p class="text-base font-extrabold text-forest-900 dark:text-limebrand-400">
                                    <?= rupiah($p['harga']) ?>
                                    <span class="text-[11px] font-medium text-slate-400">/ <?= esc($p['satuan'] ?? 'pcs') ?></span>
                                </p>
                                <button type="button"
                                        @click="addToCart(<?= (int) $p['id'] ?>, 1, true)"
                                        <?= $stok <= 0 ? 'disabled' : '' ?>
                                        class="w-full py-2.5 px-3 rounded-xl text-xs font-extrabold flex items-center justify-center gap-1.5 transition <?= $stok > 0
                                            ? 'bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 hover:opacity-95'
                                            : 'bg-slate-200 dark:bg-forest-800 text-slate-400 cursor-not-allowed' ?>">
                                    <i class="bi bi-cart-plus-fill"></i>
                                    <span><?= $stok > 0 ? 'Tambah Keranjang' : 'Stok Habis' ?></span>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
