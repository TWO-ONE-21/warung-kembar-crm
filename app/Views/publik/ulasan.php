<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$rata  = (float) ($ratingSummary['rata_rata'] ?? 0);
$total = (int) ($ratingSummary['total'] ?? 0);
$dist  = $ratingSummary['dist'] ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
?>
<div class="space-y-6">
    <!-- Ringkasan Rating -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 shadow-xs">
        <div class="md:col-span-4 flex flex-col items-center justify-center text-center border-b md:border-b-0 md:border-r border-slate-100 dark:border-forest-800 pb-4 md:pb-0">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Rating Pelanggan</p>
            <p class="text-5xl font-extrabold text-forest-900 dark:text-limebrand-400 mt-1"><?= number_format($rata, 1) ?></p>
            <div class="flex items-center gap-1 text-amber-400 text-lg my-1">
                <?php for ($s = 1; $s <= 5; $s++): ?>
                    <i class="bi <?= $s <= round($rata) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                <?php endfor; ?>
            </div>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Berdasarkan <?= $total ?> ulasan transaksi selesai</p>
        </div>

        <div class="md:col-span-8 flex flex-col justify-center space-y-2">
            <?php for ($b = 5; $b >= 1; $b--): ?>
                <?php
                $cnt = (int) ($dist[$b] ?? 0);
                $pct = $total > 0 ? round(($cnt / $total) * 100) : 0;
                ?>
                <div class="flex items-center gap-3 text-xs">
                    <span class="w-14 font-bold flex items-center gap-1"><?= $b ?> <i class="bi bi-star-fill text-amber-400"></i></span>
                    <div class="flex-1 h-2.5 rounded-full bg-forest-50 dark:bg-forest-950 overflow-hidden">
                        <div class="h-full rounded-full bg-forest-800 dark:bg-limebrand-500" style="width: <?= $pct ?>%"></div>
                    </div>
                    <span class="w-10 text-right font-semibold text-slate-500"><?= $cnt ?></span>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Daftar Ulasan -->
    <div class="space-y-4">
        <h2 class="text-lg font-extrabold text-forest-900 dark:text-white">Ulasan Terverifikasi</h2>
        <?php if (empty($ulasanList)): ?>
            <p class="text-sm text-slate-500">Belum ada ulasan pelanggan.</p>
        <?php else: ?>
            <?php foreach ($ulasanList as $u): ?>
                <article class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-sm"><?= esc($u['member_nama'] ?? 'Pelanggan') ?></p>
                            <p class="text-[11px] text-slate-500 dark:text-emerald-300/70">
                                <?= esc($u['kode_invoice'] ?? '-') ?> &middot; <?= esc(indo_date($u['created_at'] ?? null, true)) ?>
                            </p>
                        </div>
                        <div class="flex items-center gap-0.5 text-amber-400 text-sm">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi <?= $s <= (int) $u['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-sm text-slate-700 dark:text-emerald-100/90 leading-relaxed"><?= esc($u['ulasan'] ?: 'Puas berbelanja di Warung Kembar!') ?></p>

                    <?php if (! empty($u['balasan_admin'])): ?>
                        <div class="rounded-xl bg-forest-50 dark:bg-forest-950 border-l-4 border-limebrand-500 p-3.5 text-xs space-y-1">
                            <p class="font-extrabold text-forest-900 dark:text-limebrand-400">
                                <i class="bi bi-reply-fill"></i> Balasan <?= esc($profilToko['nama_toko'] ?? 'Warung Kembar') ?>
                                (<?= strtoupper((string) ($u['role_pembalas'] ?? 'staff')) ?>)
                            </p>
                            <p class="text-slate-600 dark:text-emerald-200/85"><?= esc($u['balasan_admin']) ?></p>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
