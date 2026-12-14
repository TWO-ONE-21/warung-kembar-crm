<?php
$ind = $execIndicators ?? [
    'pelanggan_baru_bulan_ini' => 0,
    'pelanggan_paling_aktif'   => [],
    'produk_paling_laku'       => [],
    'pelanggan_pasif_30_hari'  => [],
    'total_pasif_30_hari'      => 0,
];
$prefix = $routePrefix ?? 'owner';
?>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Pelanggan Baru & Pelanggan Paling Aktif -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 shadow-xs text-xs">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-forest-800 pb-3">
            <div>
                <h3 class="font-extrabold text-sm text-forest-900 dark:text-white">Ringkasan Pertumbuhan &amp; Pelanggan Paling Aktif</h3>
                <p class="text-[11px] text-slate-500">Member baru bulan ini serta daftar pelanggan dengan frekuensi belanja tertinggi.</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400 font-extrabold whitespace-nowrap">
                +<?= (int) ($ind['pelanggan_baru_bulan_ini'] ?? 0) ?> Baru Bulan Ini
            </span>
        </div>

        <?php if (empty($ind['pelanggan_paling_aktif'])): ?>
            <p class="text-slate-400 py-4 text-center">Belum ada transaksi selesai untuk dihitung.</p>
        <?php else: ?>
            <div class="divide-y divide-slate-100 dark:divide-forest-800">
                <?php foreach ($ind['pelanggan_paling_aktif'] as $idx => $p): ?>
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold flex items-center justify-center shrink-0"><?= $idx + 1 ?></span>
                            <div class="min-w-0">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $p['member_id']) ?>" class="font-bold text-forest-800 dark:text-limebrand-400 hover:underline truncate block">
                                    <?= esc($p['nama']) ?>
                                </a>
                                <p class="text-[11px] text-slate-400"><?= esc($p['kategori_pelanggan'] ?? 'Baru') ?> &middot; <?= (int) $p['frequency'] ?>x belanja</p>
                            </div>
                        </div>
                        <strong class="whitespace-nowrap"><?= rupiah($p['monetary']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Produk Paling Laku & Pelanggan Pasif >= 30 Hari -->
    <div class="space-y-6 text-xs">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-xs">
            <h3 class="font-extrabold text-sm text-forest-900 dark:text-white">Produk Paling Laku</h3>
            <?php if (empty($ind['produk_paling_laku'])): ?>
                <p class="text-slate-400">Belum ada produk terjual selesai.</p>
            <?php else: ?>
                <div class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach ($ind['produk_paling_laku'] as $pr): ?>
                        <div class="py-2 flex items-center justify-between gap-3">
                            <span class="font-bold truncate"><?= esc($pr['nmproduk']) ?></span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 font-extrabold whitespace-nowrap">
                                <?= (int) $pr['total_qty'] ?> terjual (<?= rupiah($pr['total_omzet']) ?>)
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-xs">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-sm text-rose-600 dark:text-rose-400">
                    Pelanggan Pasif &ge; 30 Hari (<?= (int) ($ind['total_pasif_30_hari'] ?? 0) ?>)
                </h3>
                <?php if ($prefix === 'owner'): ?>
                    <a href="<?= site_url('owner/otomatisasi') ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Kirim Promo Kangen &rarr;</a>
                <?php endif; ?>
            </div>
            <?php if (empty($ind['pelanggan_pasif_30_hari'])): ?>
                <p class="text-slate-400">Semua member aktif berbelanja dalam 30 hari terakhir.</p>
            <?php else: ?>
                <div class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach ($ind['pelanggan_pasif_30_hari'] as $pas): ?>
                        <div class="py-2 flex items-center justify-between gap-3">
                            <a href="<?= site_url($prefix . '/pelanggan/' . (int) $pas['member_id']) ?>" class="font-bold hover:underline truncate">
                                <?= esc($pas['nama']) ?>
                            </a>
                            <span class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 font-bold whitespace-nowrap">
                                <?= $pas['recency_days'] !== null ? ((int) $pas['recency_days'] . ' hari tidak belanja') : 'Belum pernah order' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
