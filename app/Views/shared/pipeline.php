<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix     = $routePrefix ?? 'admin';
$stagesData = $stages ?? ['prospek' => [], 'negosiasi' => [], 'deal' => [], 'loyal' => []];
$columns    = [
    'prospek'   => ['title' => 'Prospek', 'desc' => 'Pelanggan baru mendaftar / bertanya produk'],
    'negosiasi' => ['title' => 'Negosiasi', 'desc' => 'Sedang tanya harga, stok grosir, atau promo'],
    'deal'      => ['title' => 'Deal', 'desc' => 'Sudah melakukan pemesanan di warung'],
    'loyal'     => ['title' => 'Loyal', 'desc' => 'Pelanggan repeat order & aktif belanja'],
];
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold">Sales Pipeline Pelanggan Warung</h2>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Pantau posisi setiap pelanggan dari prospek awal hingga pelanggan loyal. Tahap otomatis naik saat pesanan diproses dan selesai.</p>
        </div>
        <form method="get" class="flex gap-2 text-xs">
            <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama pelanggan..."
                   class="px-3.5 py-2 rounded-xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700">
            <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Cari</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <?php foreach ($columns as $stageKey => $meta): ?>
            <?php
            $items     = $stagesData[$stageKey] ?? [];
            $stageMeta = pipeline_stage_meta($stageKey);
            ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 flex flex-col shadow-sm">
                <div class="p-4 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
                    <div>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-extrabold <?= esc($stageMeta['bg']) ?>">
                            <?= esc($meta['title']) ?>
                        </span>
                        <p class="text-[11px] text-slate-500 dark:text-emerald-300/70 mt-1"><?= esc($meta['desc']) ?></p>
                    </div>
                    <span class="text-lg font-extrabold text-forest-900 dark:text-white"><?= count($items) ?></span>
                </div>

                <div class="p-3 space-y-3 flex-1">
                    <?php if (empty($items)): ?>
                        <p class="text-center text-xs text-slate-400 py-6">Belum ada pelanggan di tahap ini.</p>
                    <?php endif; ?>
                    <?php foreach ($items as $c): ?>
                        <?php $katBadge = kategori_pelanggan_badge((string) ($c['kategori_pelanggan'] ?? 'Baru')); ?>
                        <div class="rounded-xl border border-slate-200 dark:border-forest-700 bg-forest-50/50 dark:bg-forest-950/60 p-3 space-y-2 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $c['member_id']) ?>" class="font-extrabold text-forest-800 dark:text-limebrand-400 hover:underline">
                                    <?= esc($c['nama']) ?>
                                </a>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= esc($katBadge['bg']) ?>"><?= esc($katBadge['label']) ?></span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-emerald-300/70">
                                <?= (int) $c['frequency'] ?>x belanja &middot; <?= rupiah($c['monetary']) ?>
                            </p>
                            <?php if (! empty($c['pipeline_notes'])): ?>
                                <p class="text-[11px] text-slate-600 dark:text-emerald-200 italic">"<?= esc($c['pipeline_notes']) ?>"</p>
                            <?php endif; ?>
                            <form action="<?= site_url($prefix . '/pipeline/update/' . (int) $c['member_id']) ?>" method="post" class="pt-1 flex items-center gap-1.5">
                                <?= csrf_field() ?>
                                <select name="pipeline_stage" class="flex-1 px-2 py-1 rounded-lg border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 text-[11px]">
                                    <option value="prospek" <?= $stageKey === 'prospek' ? 'selected' : '' ?>>Prospek</option>
                                    <option value="negosiasi" <?= $stageKey === 'negosiasi' ? 'selected' : '' ?>>Negosiasi</option>
                                    <option value="deal" <?= $stageKey === 'deal' ? 'selected' : '' ?>>Deal</option>
                                    <option value="loyal" <?= $stageKey === 'loyal' ? 'selected' : '' ?>>Loyal</option>
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold text-[11px]">Pindah</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
