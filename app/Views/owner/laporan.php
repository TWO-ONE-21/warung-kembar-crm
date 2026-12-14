<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$rep = $report ?? [];
$kas = $kasSummary ?? [];
$hut = $hutangSummary ?? [];
?>
<div class="space-y-6">
    <!-- Filter & Tombol Cetak -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 flex flex-wrap items-end justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block font-bold mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="<?= esc($startDate) ?>" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?= esc($endDate) ?>" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Channel</label>
                <select name="channel" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="all" <?= ($channel ?? 'all') === 'all' ? 'selected' : '' ?>>Semua Channel</option>
                    <option value="online" <?= ($channel ?? '') === 'online' ? 'selected' : '' ?>>Online</option>
                    <option value="kasir" <?= ($channel ?? '') === 'kasir' ? 'selected' : '' ?>>Kasir Warung</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Terapkan</button>
        </div>

        <a href="<?= site_url('owner/laporan/cetak?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) . '&channel=' . urlencode($channel ?? 'all')) ?>"
           target="_blank"
           class="px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold shadow">
            <i class="bi bi-printer-fill mr-1"></i> Cetak / Simpan PDF Laporan
        </a>
    </form>

    <!-- Rekap Keuangan & Penjualan -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Omzet Penjualan Netto</p>
            <p class="text-lg font-extrabold text-forest-900 dark:text-limebrand-400 mt-1"><?= rupiah($rep['total_netto'] ?? 0) ?></p>
            <p class="text-[11px] text-slate-500"><?= (int) ($rep['count'] ?? 0) ?> transaksi selesai</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Total Pemasukan Kas</p>
            <p class="text-lg font-extrabold text-emerald-600 mt-1"><?= rupiah($kas['total_masuk'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Pengeluaran Kulakan &amp; Ops</p>
            <p class="text-lg font-extrabold text-rose-600 mt-1"><?= rupiah($kas['total_keluar'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-amber-200 dark:border-amber-900/60 p-4">
            <p class="text-[11px] font-bold uppercase text-amber-600">Uang Tertahan di Bon</p>
            <p class="text-lg font-extrabold text-amber-600 mt-1"><?= rupiah($hut['total_sisa_hutang'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Estimasi Laba Bersih Kas</p>
            <p class="text-lg font-extrabold text-forest-900 dark:text-white mt-1"><?= rupiah($kas['saldo_bersih'] ?? 0) ?></p>
        </div>
    </div>

    <!-- Produk Terlaris & Rincian Transaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
            <h3 class="font-extrabold text-sm">Produk Terlaris Periode Ini</h3>
            <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                <?php foreach (($rep['top_products'] ?? []) as $tp): ?>
                    <div class="py-2 flex justify-between">
                        <span><strong><?= (int) $tp['total_qty'] ?>x</strong> <?= esc($tp['nmproduk']) ?></span>
                        <strong><?= rupiah($tp['total_omzet']) ?></strong>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($rep['top_products'])): ?><p class="text-slate-400 py-4">Belum ada data penjualan.</p><?php endif; ?>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
            <div class="px-5 py-3.5 border-b border-slate-100 dark:border-forest-800">
                <h3 class="font-extrabold text-sm">Rincian Transaksi Selesai</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Invoice</th>
                            <th class="px-4 py-2.5 text-left">Pelanggan</th>
                            <th class="px-4 py-2.5 text-left">Channel</th>
                            <th class="px-4 py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                        <?php foreach (($rep['orders'] ?? []) as $o): ?>
                            <tr>
                                <td class="px-4 py-2.5 font-bold whitespace-nowrap"><?= esc($o['kode_invoice']) ?></td>
                                <td class="px-4 py-2.5"><?= esc($o['nama_pelanggan']) ?></td>
                                <td class="px-4 py-2.5 uppercase whitespace-nowrap"><?= esc($o['channel']) ?></td>
                                <td class="px-4 py-2.5 text-right font-extrabold whitespace-nowrap"><?= rupiah($o['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
