<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$k = $kpis ?? [];
$rev = $revSeries ?? ['labels' => [], 'actual' => [], 'target' => []];
$seg = $segmentDist ?? [];
$cat = $catSeries ?? ['labels' => [], 'totals' => []];
?>
<div class="space-y-6">
    <!-- Hero Owner -->
    <div class="rounded-3xl bg-gradient-to-r from-forest-900 via-forest-800 to-forest-700 text-white p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-lg">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-limebrand-500/20 text-limebrand-400 text-xs font-bold mb-2">Ringkasan Bisnis &amp; Analitik Owner</span>
            <h2 class="text-xl sm:text-2xl font-extrabold">Dashboard Analitik <?= esc($profilToko['nama_toko'] ?? 'Warung Kembar') ?></h2>
            <p class="text-xs text-emerald-100/80 mt-1">Pantau omzet vs target bulanan, segmentasi RFM, piutang buku bon, arus kas bersih, serta peringatan stok &amp; kedaluwarsa.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?= site_url('owner/rfm') ?>" class="inline-flex items-center whitespace-nowrap px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow">
                <i class="bi bi-diagram-3-fill mr-1"></i> Analitik RFM &amp; Loyalitas
            </a>
            <a href="<?= site_url('owner/laporan') ?>" class="inline-flex items-center whitespace-nowrap px-4 py-2.5 rounded-xl bg-white/15 border border-white/20 text-white text-xs font-bold">
                <i class="bi bi-file-earmark-bar-graph mr-1"></i> Laporan Keuangan
            </a>
        </div>
    </div>

    <!-- 12 KPI Eksekutif -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Omzet Bulan Ini</p>
            <p class="text-xl font-extrabold text-forest-900 dark:text-limebrand-400 mt-1"><?= rupiah($k['omzet_bulan_ini'] ?? 0) ?></p>
            <p class="text-[11px] text-slate-500 mt-0.5"><?= (int) ($k['trx_bulan_ini'] ?? 0) ?> transaksi selesai</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Pencapaian Target</p>
            <p class="text-xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= number_format((float) ($k['pencapaian_target'] ?? 0), 1) ?>%</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Target: <?= rupiah($k['target_bulan_ini'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Total Transaksi Selesai</p>
            <p class="text-xl font-extrabold mt-1"><?= (int) ($k['total_trx_selesai'] ?? 0) ?> order</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Total omzet: <?= rupiah($k['total_omzet'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Rata-rata Order (AOV)</p>
            <p class="text-xl font-extrabold mt-1"><?= rupiah($k['aov'] ?? 0) ?></p>
            <p class="text-[11px] text-slate-500 mt-0.5">Skor RFM rata-rata: <?= number_format((float) ($k['avg_rfm'] ?? 0), 1) ?>/15</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Pelanggan Aktif</p>
            <p class="text-xl font-extrabold mt-1"><?= (int) ($k['pelanggan_aktif'] ?? 0) ?> Member</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Repeat rate: <?= number_format((float) ($k['repeat_rate'] ?? 0), 1) ?>%</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-rose-200 dark:border-rose-900/60 p-4">
            <p class="text-[11px] font-bold uppercase text-rose-500">Piutang Bon Tertahan</p>
            <p class="text-xl font-extrabold text-rose-600 mt-1"><?= rupiah($k['total_piutang_bon'] ?? 0) ?></p>
            <p class="text-[11px] text-slate-500 mt-0.5"><?= (int) ($k['bon_aktif_count'] ?? 0) ?> bon aktif (<?= (int) ($k['bon_overdue_count'] ?? 0) ?> overdue)</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Estimasi Laba Kas Bulan Ini</p>
            <p class="text-xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= rupiah($k['estimasi_laba_bulan'] ?? 0) ?></p>
            <p class="text-[11px] text-slate-500 mt-0.5">Masuk <?= rupiah($k['kas_masuk_bulan'] ?? 0) ?> &middot; Keluar <?= rupiah($k['kas_keluar_bulan'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Rating Toko &amp; Operasional</p>
            <p class="text-xl font-extrabold mt-1"><?= number_format((float) ($k['rating_rata_rata'] ?? 0), 1) ?> <i class="bi bi-star-fill text-amber-400 text-base"></i></p>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Verif: <?= (int) ($k['menunggu_verifikasi'] ?? 0) ?> &middot; Stok/Exp: <?= (int) ($k['stok_menipis'] ?? 0) ?>/<?= (int) ($k['produk_expired_alert'] ?? 0) ?> &middot; Cart: <?= (int) ($k['keranjang_aktif'] ?? 0) ?>
            </p>
        </div>
    </div>

    <!-- 3 Grafik Chart.js -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <h3 class="font-extrabold text-sm mb-3">Tren Omzet Aktual vs Target 6 Bulan</h3>
            <div class="h-64"><canvas id="chartRevenue"></canvas></div>
        </div>
        <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <h3 class="font-extrabold text-sm mb-3">Distribusi Segmen Pelanggan (RFM)</h3>
            <div class="h-64"><canvas id="chartRfm"></canvas></div>
        </div>
        <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <h3 class="font-extrabold text-sm mb-3">Penjualan per Kategori Warung Kembar</h3>
            <div class="h-60"><canvas id="chartCategory"></canvas></div>
        </div>
        <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-sm">Leaderboard Poin Member</h3>
                <a href="<?= site_url('owner/rfm') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                <?php foreach (($leaderboard ?? []) as $idx => $lb): ?>
                    <div class="py-2.5 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-lg bg-forest-900 text-limebrand-400 font-extrabold flex items-center justify-center">#<?= $idx + 1 ?></span>
                            <div>
                                <p class="font-bold"><?= esc($lb['nama']) ?></p>
                                <p class="text-[11px] text-slate-400"><?= esc($lb['tier']['label']) ?> &middot; <?= esc($lb['segment_label']) ?></p>
                            </div>
                        </div>
                        <span class="font-extrabold text-forest-700 dark:text-limebrand-400"><?= number_format((int) $lb['poin'], 0, ',', '.') ?> pts</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Panel Alert Owner: Bon Jatuh Tempo + Produk Expired/Stok Menipis -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-2.5 text-xs">
            <div class="flex justify-between items-center">
                <h3 class="font-extrabold text-sm">Bon Jatuh Tempo / Overdue</h3>
                <a href="<?= site_url('owner/hutang?status=aktif') ?>" class="font-bold hover:underline">Lihat &rarr;</a>
            </div>
            <?php foreach (($dueBonList ?? []) as $b): ?>
                <div class="p-2.5 rounded-xl bg-rose-50 dark:bg-forest-950 flex justify-between">
                    <span><strong><?= esc($b['nama_pelanggan']) ?></strong> (<?= esc(indo_date($b['jatuh_tempo'])) ?>)</span>
                    <strong class="text-rose-600"><?= rupiah($b['sisa_hutang']) ?></strong>
                </div>
            <?php endforeach; ?>
            <?php if (empty($dueBonList)): ?><p class="text-slate-400">Tidak ada bon jatuh tempo.</p><?php endif; ?>
        </div>

        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-2.5 text-xs">
            <div class="flex justify-between items-center">
                <h3 class="font-extrabold text-sm">Produk Segera / Sudah Expired</h3>
                <a href="<?= site_url('owner/produk?filter=expired') ?>" class="font-bold hover:underline">Lihat &rarr;</a>
            </div>
            <?php foreach (($expiringList ?? []) as $ep): ?>
                <?php $eb = expired_status_badge($ep['tanggal_expired']); ?>
                <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-forest-950 flex justify-between">
                    <span class="truncate mr-2"><?= esc($ep['nmproduk']) ?></span>
                    <strong class="shrink-0 <?= $eb['status'] === 'expired' ? 'text-rose-600' : 'text-amber-700' ?>"><?= esc($eb['label']) ?></strong>
                </div>
            <?php endforeach; ?>
            <?php if (empty($expiringList)): ?><p class="text-slate-400">Semua produk aman dari expired.</p><?php endif; ?>
        </div>

        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-2.5 text-xs">
            <div class="flex justify-between items-center">
                <h3 class="font-extrabold text-sm">Stok Menipis</h3>
                <a href="<?= site_url('owner/kulakan') ?>" class="font-bold hover:underline">Kulakan &rarr;</a>
            </div>
            <?php foreach (($lowStocks ?? []) as $ls): ?>
                <div class="p-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 flex justify-between">
                    <span class="truncate mr-2"><?= esc($ls['nmproduk']) ?></span>
                    <strong class="text-rose-600 shrink-0">Sisa <?= (int) $ls['stok'] ?> <?= esc($ls['satuan']) ?></strong>
                </div>
            <?php endforeach; ?>
            <?php if (empty($lowStocks)): ?><p class="text-slate-400">Stok semua produk aman.</p><?php endif; ?>
        </div>
    </div>

    <?= $this->include('shared/executive_indicators_card') ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const revLabels = <?= json_encode($rev['labels'] ?? []) ?>;
    const revActual = <?= json_encode($rev['actual'] ?? []) ?>;
    const revTarget = <?= json_encode($rev['target'] ?? []) ?>;

    new Chart(document.getElementById('chartRevenue'), {
        type: 'line',
        data: {
            labels: revLabels,
            datasets: [
                { label: 'Omzet Aktual', data: revActual, borderColor: '#0F4A31', backgroundColor: 'rgba(180,241,5,0.22)', fill: true, tension: 0.35, borderWidth: 3 },
                { label: 'Target Bulanan', data: revTarget, borderColor: '#B4F105', borderDash: [6, 4], tension: 0.25, borderWidth: 2 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const segLabels = <?= json_encode(array_column($seg, 'label')) ?>;
    const segCounts = <?= json_encode(array_column($seg, 'count')) ?>;
    const segColors = <?= json_encode(array_column($seg, 'color')) ?>;

    new Chart(document.getElementById('chartRfm'), {
        type: 'doughnut',
        data: {
            labels: segLabels,
            datasets: [{ data: segCounts, backgroundColor: segColors, borderWidth: 2 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const catLabels = <?= json_encode($cat['labels'] ?? []) ?>;
    const catTotals = <?= json_encode($cat['totals'] ?? []) ?>;

    new Chart(document.getElementById('chartCategory'), {
        type: 'bar',
        data: {
            labels: catLabels,
            datasets: [{ label: 'Omzet Kategori (Rp)', data: catTotals, backgroundColor: '#0F4A31', hoverBackgroundColor: '#B4F105', borderRadius: 8 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
<?= $this->endSection() ?>
