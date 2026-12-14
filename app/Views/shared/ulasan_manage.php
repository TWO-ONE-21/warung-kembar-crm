<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<div class="space-y-6">
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold">Rating &amp; Ulasan Pelanggan</h2>
            <p class="text-xs text-slate-500">
                Rata-rata Toko: <strong><?= number_format((float) ($ratingToko['rata_rata'] ?? 0), 1) ?> / 5</strong>
                (<?= (int) ($ratingToko['total'] ?? 0) ?> ulasan). Balasan langsung mengirim notifikasi ke pelanggan.
            </p>
        </div>

        <form method="get" class="flex flex-wrap items-center gap-2 text-xs">
            <select name="bintang" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Bintang</option>
                <?php for ($b = 5; $b >= 1; $b--): ?>
                    <option value="<?= $b ?>" <?= ($bintang ?? null) === $b ? 'selected' : '' ?>><?= $b ?> Bintang</option>
                <?php endfor; ?>
            </select>
            <label class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="checkbox" name="belum_dibalas" value="1" <?= ! empty($belumDibalas) ? 'checked' : '' ?>>
                <span>Belum Dibalas</span>
            </label>
            <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        <?php foreach (($reviews ?? []) as $rev): ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-extrabold text-sm"><?= esc($rev['member_nama'] ?? 'Pelanggan') ?></p>
                        <p class="text-[11px] text-slate-400"><?= esc($rev['kode_invoice'] ?? '-') ?> &middot; <?= esc(indo_date($rev['created_at'] ?? null, true)) ?></p>
                    </div>
                    <div class="text-amber-400 text-sm">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <i class="bi <?= $s <= (int) $rev['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <p class="text-sm text-slate-700 dark:text-emerald-100/90"><?= esc($rev['ulasan'] ?: '-') ?></p>

                <?php if (! empty($rev['balasan_admin'])): ?>
                    <div class="rounded-xl bg-forest-50 dark:bg-forest-950 border-l-4 border-limebrand-500 p-3">
                        <p class="font-bold text-forest-900 dark:text-limebrand-400">Balasan (<?= strtoupper((string) ($rev['role_pembalas'] ?? 'staff')) ?>):</p>
                        <p class="mt-0.5"><?= esc($rev['balasan_admin']) ?></p>
                    </div>
                <?php else: ?>
                    <form action="<?= site_url($prefix . '/ulasan/balas/' . (int) $rev['id']) ?>" method="post" class="flex gap-2 pt-1">
                        <?= csrf_field() ?>
                        <input type="text" name="balasan_admin" required placeholder="Tulis balasan ramah untuk pelanggan..."
                               class="flex-1 px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                            Kirim Balasan
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
