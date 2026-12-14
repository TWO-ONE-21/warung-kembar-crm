<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Ringkasan 5 Segmen RFM -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <?php foreach (($segmentDist ?? []) as $sd): ?>
            <?php $meta = $segments[$sd['key']] ?? []; ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold" style="color: <?= esc($sd['color']) ?>"><?= esc($sd['label']) ?></span>
                    <span class="text-lg font-extrabold"><?= (int) $sd['count'] ?></span>
                </div>
                <p class="text-[11px] text-slate-500">Skor RFM: <?= esc($meta['range'] ?? '-') ?></p>
                <p class="text-[11px] text-slate-600 dark:text-emerald-200/80 leading-snug"><?= esc($meta['action'] ?? '') ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Tabel Matriks RFM Lengkap -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-forest-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-extrabold text-sm">Matriks Segmentasi RFM Pelanggan</h2>
                <p class="text-[11px] text-slate-500">Dihitung otomatis dari transaksi berstatus Selesai. Skor R+F+M (maks 15).</p>
            </div>
            <a href="<?= site_url('owner/profil#rfm-config') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
                <i class="bi bi-sliders mr-1"></i> Ubah Ambang RFM
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-center">Recency</th>
                        <th class="px-4 py-3 text-center">Freq</th>
                        <th class="px-4 py-3 text-right">Monetary</th>
                        <th class="px-4 py-3 text-center">Skor (R-F-M)</th>
                        <th class="px-4 py-3 text-left">Segmen &amp; Aksi CRM</th>
                        <th class="px-4 py-3 text-right">Follow-Up</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach (($matrix ?? []) as $row): ?>
                        <?php
                        $waMsg = 'Halo ' . $row['nama'] . ', terima kasih menjadi pelanggan ' . $row['segment_label'] . ' di ' . ($profilToko['nama_toko'] ?? 'Warung Kembar') . '. ' . $row['segment_action'];
                        $waUrl = wa_link($row['no_hp'] ?? '', $waMsg);
                        ?>
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="<?= site_url('owner/pelanggan/' . (int) $row['member_id']) ?>" class="font-extrabold text-forest-700 dark:text-limebrand-400 hover:underline">
                                    <?= esc($row['nama']) ?>
                                </a>
                                <p class="text-[11px] text-slate-400">@<?= esc($row['username']) ?></p>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap"><?= $row['recency_days'] !== null ? $row['recency_days'] . ' hr' : '-' ?></td>
                            <td class="px-4 py-3 text-center font-bold whitespace-nowrap"><?= (int) $row['frequency'] ?>x</td>
                            <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap"><?= rupiah($row['monetary']) ?></td>
                            <td class="px-4 py-3 text-center font-extrabold whitespace-nowrap">
                                <?= (int) $row['rfm_total'] ?>/15
                                <span class="block text-[10px] text-slate-400">(<?= $row['r_score'] ?>-<?= $row['f_score'] ?>-<?= $row['m_score'] ?>)</span>
                            </td>
                            <td class="px-4 py-3 min-w-[200px]">
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400"><?= esc($row['segment_label']) ?></span>
                                <p class="text-[11px] text-slate-500 mt-1"><?= esc($row['segment_action']) ?></p>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <?php if ($waUrl !== '#'): ?>
                                    <a href="<?= esc($waUrl) ?>" target="_blank" class="inline-flex items-center gap-1 whitespace-nowrap px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                                        <i class="bi bi-whatsapp"></i> WA
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Leaderboard Gamifikasi PBL -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-xs">
        <h2 class="font-extrabold text-sm"><i class="bi bi-trophy-fill text-amber-500 mr-1.5"></i> Leaderboard Gamifikasi PBL (Points, Badges, Leaderboard)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
            <?php foreach (($leaderboard ?? []) as $i => $lb): ?>
                <div class="rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-800 p-3.5 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-0.5 rounded bg-forest-900 text-limebrand-400 font-extrabold">#<?= $i + 1 ?></span>
                        <span class="font-bold"><?= esc($lb['tier']['label']) ?></span>
                    </div>
                    <p class="font-extrabold text-sm pt-1 truncate"><?= esc($lb['nama']) ?></p>
                    <p class="font-extrabold text-forest-700 dark:text-limebrand-400"><?= number_format((int) $lb['poin'], 0, ',', '.') ?> pts</p>
                    <p class="text-[11px] text-slate-400">Belanja: <?= rupiah($lb['monetary']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
