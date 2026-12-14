<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$m      = $member ?? [];
$r      = $rfm ?? [];
?>
<div class="space-y-6">
    <div>
        <a href="<?= site_url($prefix . '/pelanggan') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Data Pelanggan</a>
        <h2 class="text-xl font-extrabold mt-1"><?= esc($m['nama'] ?? '-') ?> (@<?= esc($m['username'] ?? '-') ?>)</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-lg bg-limebrand-500 text-forest-900 font-extrabold"><?= esc($r['segment_label'] ?? '-') ?> (Skor <?= (int) ($r['rfm_total'] ?? 0) ?>/15)</span>
                    <span class="font-bold">Badge: <?= esc($r['tier']['label'] ?? 'Bronze') ?></span>
                </div>
                <p><strong>Email:</strong> <?= esc($m['email'] ?? '-') ?></p>
                <p><strong>No. WA:</strong> <?= esc($m['no_hp'] ?? '-') ?></p>
                <p><strong>Alamat:</strong> <?= esc($m['alamat'] ?? '-') ?></p>
                <p><strong>Poin Loyalitas:</strong> <?= number_format((int) ($m['poin'] ?? 0), 0, ',', '.') ?> pts</p>
                <p><strong>Limit Bon / Sisa Bon Aktif:</strong> <?= rupiah($m['limit_bon'] ?? 150000) ?> / <strong class="text-rose-600"><?= rupiah($r['sisa_bon'] ?? 0) ?></strong></p>
                <p class="text-slate-500 pt-1"><strong>Rekomendasi Tindakan:</strong> <?= esc($r['segment_action'] ?? '-') ?></p>
            </div>

            <?php if ($prefix === 'admin'): ?>
                <form action="<?= site_url('admin/pelanggan/update/' . (int) $m['id']) ?>" method="post"
                      class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
                    <?= csrf_field() ?>
                    <h3 class="font-extrabold text-sm">Edit Data &amp; Limit Bon Member</h3>
                    <input type="text" name="nama" value="<?= esc($m['nama'] ?? '') ?>" required class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="text" name="no_hp" value="<?= esc($m['no_hp'] ?? '') ?>" placeholder="No. WA" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="number" name="limit_bon" value="<?= (int) ($m['limit_bon'] ?? 150000) ?>" min="0" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <textarea name="alamat" rows="2" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc($m['alamat'] ?? '') ?></textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Perubahan</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="lg:col-span-7 space-y-5">
            <!-- Riwayat Pesanan + Lightbox Bukti -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Riwayat Pesanan Pelanggan</h3>
                <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                    <?php foreach (($orders ?? []) as $o): ?>
                        <?php $buktiUrl = ! empty($o['bukti_bayar']) ? base_url($o['bukti_bayar']) : ''; ?>
                        <div class="py-2.5 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <a href="<?= site_url($prefix . '/transaksi/' . (int) $o['id']) ?>" class="font-extrabold text-forest-700 dark:text-limebrand-400 hover:underline"><?= esc($o['kode_invoice']) ?></a>
                                <p class="text-[11px] text-slate-400"><?= esc(indo_date($o['created_at'], true)) ?> &middot; <?= esc($o['status']) ?></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <?php if ($buktiUrl): ?>
                                    <button type="button" @click="openLightbox('Bukti Bayar <?= esc($m['nama'], 'js') ?>', '<?= esc($o['kode_invoice'], 'js') ?>', '<?= esc($buktiUrl, 'js') ?>')"
                                            class="px-2.5 py-1 rounded-lg bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400 font-bold">
                                        Lihat Bukti
                                    </button>
                                <?php endif; ?>
                                <strong class="text-sm"><?= rupiah($o['total']) ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Riwayat Bon -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Riwayat Buku Hutang (Bon)</h3>
                <?php if (empty($bonList)): ?>
                    <p class="text-xs text-slate-400">Tidak ada catatan bon untuk pelanggan ini.</p>
                <?php else: ?>
                    <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                        <?php foreach ($bonList as $b): ?>
                            <?php $hb = status_hutang_badge($b); ?>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <a href="<?= site_url($prefix . '/hutang/' . (int) $b['id']) ?>" class="font-bold hover:underline"><?= esc($b['kode_bon']) ?></a>
                                    <p class="text-[11px] text-slate-400">Tempo <?= esc(indo_date($b['jatuh_tempo'])) ?> &middot; <?= esc($hb['label']) ?></p>
                                </div>
                                <strong class="<?= $b['status'] === 'lunas' ? 'text-emerald-600' : 'text-rose-600' ?>">
                                    Sisa <?= rupiah($b['sisa_hutang']) ?>
                                </strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
