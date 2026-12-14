<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$stok = (int) ($produk['stok'] ?? 0);
$exp  = expired_status_badge($produk['tanggal_expired'] ?? null);
?>
<div class="space-y-8" x-data="{ qty: 1, maxStok: <?= max(1, $stok) ?> }">
    <nav class="text-xs text-slate-500 dark:text-emerald-300/70 flex items-center gap-2">
        <a href="<?= site_url('/') ?>" class="hover:underline">Katalog Warung</a>
        <i class="bi bi-chevron-right text-[10px]"></i>
        <span><?= esc($produk['kategori']) ?></span>
        <i class="bi bi-chevron-right text-[10px]"></i>
        <span class="font-bold text-forest-900 dark:text-white truncate"><?= esc($produk['nmproduk']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 sm:p-8 shadow-sm">
        <div class="lg:col-span-5">
            <div class="aspect-square rounded-2xl overflow-hidden bg-forest-50 dark:bg-forest-950 border border-slate-100 dark:border-forest-800">
                <img src="<?= esc(produk_img_url($produk['gambar'] ?? '')) ?>" alt="<?= esc($produk['nmproduk']) ?>" class="w-full h-full object-cover">
            </div>
        </div>

        <div class="lg:col-span-7 flex flex-col justify-between space-y-5">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-forest-900 text-limebrand-400">
                        <?= esc($produk['kategori']) ?>
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-forest-800 text-slate-600 dark:text-emerald-200">
                        Kode: <?= esc($produk['kdproduk']) ?>
                    </span>
                    <?php if (! empty($produk['tanggal_expired'])): ?>
                        <span class="px-3 py-1 rounded-full text-xs font-bold <?= $exp['tone'] === 'danger' ? 'bg-rose-100 text-rose-700' : ($exp['tone'] === 'warning' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') ?>">
                            Exp: <?= esc(indo_date($produk['tanggal_expired'])) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 dark:text-white"><?= esc($produk['nmproduk']) ?></h1>
                <p class="text-3xl font-extrabold text-forest-700 dark:text-limebrand-400">
                    <?= rupiah($produk['harga']) ?>
                    <span class="text-sm font-medium text-slate-500">/ <?= esc($produk['satuan'] ?? 'pcs') ?></span>
                </p>

                <p class="text-sm text-slate-600 dark:text-emerald-100/80 leading-relaxed pt-2">
                    <?= esc($produk['deskripsi'] ?: 'Produk kebutuhan harian pilihan di Warung Kembar.') ?>
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 text-xs">
                    <div class="rounded-xl bg-forest-50 dark:bg-forest-950 p-3 border border-slate-100 dark:border-forest-800">
                        <p class="text-slate-500">Ketersediaan Stok</p>
                        <p class="font-extrabold text-sm mt-0.5"><?= $stok ?> <?= esc($produk['satuan'] ?? 'pcs') ?></p>
                    </div>
                    <div class="rounded-xl bg-forest-50 dark:bg-forest-950 p-3 border border-slate-100 dark:border-forest-800">
                        <p class="text-slate-500">Satuan Jual</p>
                        <p class="font-extrabold text-sm mt-0.5 uppercase"><?= esc($produk['satuan'] ?? 'pcs') ?></p>
                    </div>
                    <div class="rounded-xl bg-forest-50 dark:bg-forest-950 p-3 border border-slate-100 dark:border-forest-800">
                        <p class="text-slate-500">Pembayaran</p>
                        <p class="font-extrabold text-sm mt-0.5">Transfer / QRIS / COD / Bon</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-forest-800 flex flex-wrap items-center gap-3">
                <div class="flex items-center rounded-xl border border-slate-200 dark:border-forest-700 bg-forest-50 dark:bg-forest-950">
                    <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-10 h-11 font-bold hover:text-forest-700">-</button>
                    <input type="number" x-model.number="qty" min="1" :max="maxStok"
                           class="w-14 text-center bg-transparent font-extrabold text-sm focus:outline-none">
                    <button type="button" @click="qty = Math.min(maxStok, qty + 1)" class="w-10 h-11 font-bold hover:text-forest-700">+</button>
                </div>

                <button type="button" @click="addToCart(<?= (int) $produk['id'] ?>, qty, true)" <?= $stok <= 0 ? 'disabled' : '' ?>
                        class="flex-1 py-3 px-6 rounded-xl font-extrabold text-sm flex items-center justify-center gap-2 transition <?= $stok > 0
                            ? 'bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 hover:opacity-95'
                            : 'bg-slate-200 text-slate-400 cursor-not-allowed' ?>">
                    <i class="bi bi-cart-plus-fill"></i>
                    <span><?= $stok > 0 ? 'Masukkan ke Keranjang' : 'Stok Sedang Habis' ?></span>
                </button>
            </div>
        </div>
    </div>

    <?php if (! empty($produkTerkait)): ?>
        <section class="space-y-4">
            <h2 class="text-lg font-extrabold text-forest-900 dark:text-white">Produk Lainnya di Warung Kembar</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <?php foreach ($produkTerkait as $item): ?>
                    <a href="<?= site_url('detail-produk/' . (int) $item['id']) ?>"
                       class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden hover:shadow-md transition">
                        <img src="<?= esc(produk_img_url($item['gambar'] ?? '')) ?>" alt="<?= esc($item['nmproduk']) ?>" class="w-full aspect-square object-cover">
                        <div class="p-3">
                            <p class="text-xs font-bold line-clamp-2"><?= esc($item['nmproduk']) ?></p>
                            <p class="text-sm font-extrabold text-forest-700 dark:text-limebrand-400 mt-1"><?= rupiah($item['harga']) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
