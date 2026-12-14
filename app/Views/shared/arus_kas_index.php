<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$sum    = $summary ?? [];
$hSum   = $hutangSummary ?? [];
?>
<div class="space-y-6">
    <!-- Ringkasan Keuangan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Kas Masuk (Penjualan + Bon)</p>
            <p class="text-xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= rupiah($sum['total_masuk'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Kas Keluar (Kulakan + Ops)</p>
            <p class="text-xl font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= rupiah($sum['total_keluar'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Estimasi Laba / Saldo Kas</p>
            <p class="text-xl font-extrabold text-forest-900 dark:text-white mt-1"><?= rupiah($sum['saldo_bersih'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-amber-200 dark:border-amber-900/60 p-4">
            <p class="text-[11px] font-bold uppercase text-amber-600">Uang Tertahan di Bon</p>
            <p class="text-xl font-extrabold text-amber-600 mt-1"><?= rupiah($hSum['total_sisa_hutang'] ?? 0) ?></p>
        </div>
    </div>

    <!-- Filter & Catat Arus Kas Manual -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <form method="get" class="lg:col-span-5 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
            <h3 class="font-extrabold text-sm">Filter Periode Arus Kas</h3>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold mb-1">Dari</label>
                    <input type="date" name="dari" value="<?= esc($dari ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Sampai</label>
                    <input type="date" name="sampai" value="<?= esc($sampai ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>
            <div class="flex gap-2">
                <select name="jenis" class="flex-1 px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="semua" <?= ($jenis ?? 'semua') === 'semua' ? 'selected' : '' ?>>Masuk &amp; Keluar</option>
                    <option value="masuk" <?= ($jenis ?? '') === 'masuk' ? 'selected' : '' ?>>Hanya Kas Masuk</option>
                    <option value="keluar" <?= ($jenis ?? '') === 'keluar' ? 'selected' : '' ?>>Hanya Kas Keluar</option>
                </select>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Terapkan</button>
            </div>
        </form>

        <form action="<?= site_url($prefix . '/arus-kas/simpan') ?>" method="post"
              class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
            <?= csrf_field() ?>
            <h3 class="font-extrabold text-sm">Catat Pengeluaran Operasional / Kas Manual</h3>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <select name="jenis" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="keluar">Kas Keluar</option>
                    <option value="masuk">Kas Masuk</option>
                </select>
                <select name="kategori" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="operasional">Operasional</option>
                    <option value="lainnya">Lainnya</option>
                </select>
                <input type="number" name="nominal" min="100" required placeholder="Nominal (Rp)"
                       class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>"
                       class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div class="flex gap-2">
                <input type="text" name="keterangan" required placeholder="Keterangan (misal: Beli plastik kresek, token listrik, bensin)"
                       class="flex-1 px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <button type="submit" class="px-5 py-2 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Tabel Mutasi Kas -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left">Referensi</th>
                        <th class="px-4 py-3 text-left">Keterangan</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($kasList)): ?>
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada catatan arus kas pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($kasList as $row): ?>
                            <?php $isMasuk = $row['jenis'] === 'masuk'; ?>
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap"><?= esc(indo_date($row['tanggal'])) ?></td>
                                <td class="px-4 py-3 font-bold whitespace-nowrap"><?= esc(\App\Models\ArusKasModel::KATEGORI_LABELS[$row['kategori']] ?? $row['kategori']) ?></td>
                                <td class="px-4 py-3 text-slate-400 whitespace-nowrap"><?= esc($row['referensi_kode'] ?: '-') ?></td>
                                <td class="px-4 py-3 min-w-[200px]"><?= esc($row['keterangan']) ?></td>
                                <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap <?= $isMasuk ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' ?>">
                                    <?= $isMasuk ? '+' : '-' ?><?= rupiah($row['nominal']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
