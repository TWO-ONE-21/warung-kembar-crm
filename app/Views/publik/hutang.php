<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$m        = $memberData ?? [];
$limitBon = (int) ($m['limit_bon'] ?? 150000);
$sisaAktif = (int) ($sisaBonMember ?? 0);
$sisaLimit = max(0, $limitBon - $sisaAktif);
?>
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-forest-900 dark:text-white">Buku Bon Saya</h1>
        <p class="text-xs text-slate-500 dark:text-emerald-300/70">Catatan utang-piutang digital Warung Kembar yang transparan beserta riwayat cicilan &amp; tanggal jatuh tempo.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <p class="text-xs text-slate-500">Total Bon Belum Lunas</p>
            <p class="text-2xl font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= rupiah($sisaAktif) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <p class="text-xs text-slate-500">Batas Limit Bon Member</p>
            <p class="text-2xl font-extrabold text-forest-900 dark:text-white mt-1"><?= rupiah($limitBon) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <p class="text-xs text-slate-500">Sisa Limit Tersedia</p>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= rupiah($sisaLimit) ?></p>
        </div>
    </div>

    <?php if (empty($bonList)): ?>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-10 text-center text-sm text-slate-500">
            Anda tidak memiliki catatan bon di Warung Kembar.
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($bonList as $bon): ?>
                <?php $badge = status_hutang_badge($bon); ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-forest-800 pb-3">
                        <div>
                            <p class="font-extrabold text-sm text-forest-900 dark:text-limebrand-400"><?= esc($bon['kode_bon']) ?></p>
                            <p class="text-[11px] text-slate-500">
                                Tanggal Bon: <?= esc(indo_date($bon['tanggal_hutang'])) ?> &middot;
                                Jatuh Tempo: <strong class="<?= $badge['overdue'] ? 'text-rose-600' : '' ?>"><?= esc(indo_date($bon['jatuh_tempo'])) ?></strong>
                            </p>
                        </div>
                        <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-lg text-xs font-extrabold <?= $badge['tone'] === 'success' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : ($badge['tone'] === 'danger' ? 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' : ($badge['tone'] === 'warning' ? 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200')) ?>">
                            <?= esc($badge['label']) ?>
                        </span>
                    </div>

                    <p class="text-xs text-slate-600 dark:text-emerald-100/90"><strong>Rincian:</strong> <?= esc($bon['rincian_barang']) ?></p>

                    <div class="grid grid-cols-3 gap-3 rounded-xl bg-forest-50 dark:bg-forest-950 p-3 text-xs">
                        <div><span class="text-slate-400 block">Total Bon</span><strong><?= rupiah($bon['total_hutang']) ?></strong></div>
                        <div><span class="text-slate-400 block">Sudah Dibayar</span><strong class="text-emerald-600"><?= rupiah($bon['total_dibayar']) ?></strong></div>
                        <div><span class="text-slate-400 block">Sisa Tagihan</span><strong class="text-rose-600 dark:text-rose-400"><?= rupiah($bon['sisa_hutang']) ?></strong></div>
                    </div>

                    <?php if (! empty($bon['pembayaran'])): ?>
                        <div class="pt-1 space-y-1">
                            <p class="text-[11px] font-bold uppercase text-slate-400">Riwayat Cicilan / Pelunasan</p>
                            <?php foreach ($bon['pembayaran'] as $bayar): ?>
                                <div class="flex justify-between text-xs bg-slate-50 dark:bg-forest-950/60 px-3 py-1.5 rounded-lg">
                                    <span><?= esc(indo_date($bayar['tanggal_bayar'])) ?> &middot; <?= strtoupper(esc($bayar['metode'])) ?> <?= ! empty($bayar['catatan']) ? '(' . esc($bayar['catatan']) . ')' : '' ?></span>
                                    <strong class="text-emerald-600">+<?= rupiah($bayar['nominal']) ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
