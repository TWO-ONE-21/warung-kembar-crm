<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$hb     = status_hutang_badge($bon);
$waMsg  = 'Halo ' . $bon['nama_pelanggan'] . ', pengingat ramah dari ' . ($profilToko['nama_toko'] ?? 'Warung Kembar')
        . ' untuk bon ' . $bon['kode_bon'] . ' sisa tagihan ' . rupiah($bon['sisa_hutang'])
        . ' (jatuh tempo ' . indo_date($bon['jatuh_tempo']) . '). Terima kasih.';
$waUrl  = wa_link($bon['no_hp'] ?? '', $waMsg);
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="<?= site_url($prefix . '/hutang') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Buku Hutang</a>
            <h2 class="text-xl font-extrabold mt-1"><?= esc($bon['kode_bon']) ?> — <?= esc($bon['nama_pelanggan']) ?></h2>
            <p class="text-xs text-slate-500">Tanggal Bon: <?= esc(indo_date($bon['tanggal_hutang'])) ?> &middot; Jatuh Tempo: <?= esc(indo_date($bon['jatuh_tempo'])) ?></p>
        </div>
        <?php if ($bon['status'] !== 'lunas' && $waUrl !== '#'): ?>
            <a href="<?= esc($waUrl) ?>" target="_blank" class="inline-flex items-center whitespace-nowrap px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-extrabold">
                <i class="bi bi-whatsapp mr-1"></i> Ingatkan Tagihan via WA
            </a>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-5">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-lg text-xs font-extrabold <?= $hb['tone'] === 'success' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : ($hb['tone'] === 'danger' ? 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' : ($hb['tone'] === 'warning' ? 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200')) ?>">
                        <?= esc($hb['label']) ?>
                    </span>
                    <?php if (! empty($bon['kode_invoice'])): ?>
                        <a href="<?= site_url($prefix . '/transaksi/' . (int) $bon['pesanan_id']) ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
                            Terkait Pesanan <?= esc($bon['kode_invoice']) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-3 gap-3 rounded-xl bg-forest-50 dark:bg-forest-950 p-4 text-xs">
                    <div><span class="text-slate-400 block">Total Bon</span><strong class="text-base"><?= rupiah($bon['total_hutang']) ?></strong></div>
                    <div><span class="text-slate-400 block">Sudah Dibayar</span><strong class="text-base text-emerald-600"><?= rupiah($bon['total_dibayar']) ?></strong></div>
                    <div><span class="text-slate-400 block">Sisa Tagihan</span><strong class="text-base text-rose-600 dark:text-rose-400"><?= rupiah($bon['sisa_hutang']) ?></strong></div>
                </div>

                <div class="text-xs space-y-1">
                    <p><strong>Rincian Barang:</strong> <?= esc($bon['rincian_barang']) ?></p>
                    <p><strong>No. HP/WA:</strong> <?= esc($bon['no_hp'] ?: '-') ?></p>
                    <p><strong>Catatan:</strong> <?= esc($bon['catatan'] ?: '-') ?></p>
                </div>
            </div>

            <!-- Riwayat Pembayaran Cicilan -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Riwayat Cicilan &amp; Pelunasan</h3>
                <?php if (empty($bon['pembayaran'])): ?>
                    <p class="text-xs text-slate-500">Belum ada pembayaran cicilan masuk.</p>
                <?php else: ?>
                    <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                        <?php foreach ($bon['pembayaran'] as $bayar): ?>
                            <div class="py-2.5 flex items-center justify-between">
                                <div>
                                    <p class="font-bold"><?= esc(indo_date($bayar['tanggal_bayar'])) ?> &middot; <?= strtoupper(esc($bayar['metode'])) ?></p>
                                    <p class="text-[11px] text-slate-400"><?= esc($bayar['catatan'] ?: 'Pembayaran bon') ?></p>
                                </div>
                                <strong class="text-emerald-600 text-sm">+<?= rupiah($bayar['nominal']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Form Bayar Cicilan / Pelunasan -->
        <div class="lg:col-span-5">
            <?php if ($bon['status'] !== 'lunas' && (int) $bon['sisa_hutang'] > 0): ?>
                <form action="<?= site_url($prefix . '/hutang/bayar/' . (int) $bon['id']) ?>" method="post"
                      class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 text-xs shadow-xs"
                      x-data="{ nominal: <?= (int) $bon['sisa_hutang'] ?> }">
                    <?= csrf_field() ?>
                    <h3 class="font-extrabold text-sm">Input Cicilan / Pelunasan Bon</h3>
                    <p class="text-slate-500">Pembayaran otomatis tercatat sebagai kas masuk di <strong>Arus Kas Harian</strong>.</p>

                    <div>
                        <label class="block font-bold mb-1">Nominal Pembayaran (Rp) *</label>
                        <input type="number" name="nominal" x-model="nominal" min="100" max="<?= (int) $bon['sisa_hutang'] ?>" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 font-extrabold text-sm">
                        <div class="flex gap-2 mt-2">
                            <button type="button" @click="nominal = <?= (int) ceil($bon['sisa_hutang'] / 2) ?>" class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-forest-800 font-bold">Bayar 50%</button>
                            <button type="button" @click="nominal = <?= (int) $bon['sisa_hutang'] ?>" class="px-2.5 py-1 rounded-lg bg-limebrand-500/25 text-forest-900 dark:text-limebrand-400 font-bold">Lunasi Semua</button>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold mb-1">Metode Terima Pembayaran</label>
                        <select name="metode" class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                            <option value="tunai">Tunai di Warung</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS Warung</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold mb-1">Catatan</label>
                        <input type="text" name="catatan" placeholder="Misal: Cicilan ke-2 / Pelunasan"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm">
                        Simpan Pembayaran Bon
                    </button>
                </form>
            <?php else: ?>
                <div class="rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-6 text-center space-y-2">
                    <i class="bi bi-patch-check-fill text-4xl text-emerald-600 dark:text-limebrand-400"></i>
                    <p class="font-extrabold text-sm">Bon Ini Sudah Lunas</p>
                    <p class="text-xs text-slate-600 dark:text-emerald-200/80">Seluruh pembayaran telah masuk ke Buku Arus Kas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
