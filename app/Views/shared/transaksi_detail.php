<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix    = $routePrefix ?? 'admin';
$canManage = ! empty($canManage);
$st        = status_pesanan_badge($pesanan['status']);
$sb        = status_bayar_badge($pesanan);
$nextOpts  = \App\Models\PesananModel::ALUR[$pesanan['status']] ?? [];
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="<?= site_url($prefix . '/transaksi') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Daftar Transaksi</a>
            <h2 class="text-xl font-extrabold mt-1"><?= esc($pesanan['kode_invoice']) ?> — <?= esc($pesanan['nama_pelanggan']) ?></h2>
            <p class="text-xs text-slate-500"><?= esc(indo_date($pesanan['created_at'], true)) ?> &middot; Channel: <?= strtoupper(esc($pesanan['channel'])) ?></p>
        </div>
        <a href="<?= site_url($prefix . '/transaksi/struk/' . (int) $pesanan['id']) ?>" target="_blank"
           class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
            <i class="bi bi-printer mr-1"></i> Cetak Struk / Faktur
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Rincian Pesanan -->
        <div class="lg:col-span-7 space-y-5">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-forest-800 pb-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2 font-bold">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg bg-limebrand-500/25 text-forest-900 dark:text-limebrand-400">Status: <?= esc($st['label']) ?></span>
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-forest-800"><?= esc($sb['label']) ?></span>
                    </div>
                    <span>Metode: <strong><?= esc(metode_bayar_label($pesanan['pembayaran'])) ?></strong></span>
                </div>
                <p class="text-xs"><strong>Alamat / Pemenuhan:</strong> <?= esc($pesanan['alamat']) ?></p>
                <p class="text-xs"><strong>Status Pengiriman:</strong> <?= esc($pesanan['catatan_tracking'] ?? '-') ?></p>

                <table class="w-full text-xs mt-3">
                    <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-right">Harga</th>
                            <th class="px-3 py-2 text-right">Qty</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                        <?php foreach ($pesanan['items'] ?? [] as $it): ?>
                            <tr>
                                <td class="px-3 py-2 font-bold"><?= esc($it['nmproduk']) ?></td>
                                <td class="px-3 py-2 text-right"><?= rupiah($it['harga']) ?></td>
                                <td class="px-3 py-2 text-right"><?= (int) $it['qty'] ?></td>
                                <td class="px-3 py-2 text-right font-extrabold"><?= rupiah((int) $it['subtotal_item'] ?: ((int) $it['harga'] * (int) $it['qty'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="border-t border-slate-100 dark:border-forest-800 pt-3 space-y-1 text-xs">
                    <div class="flex justify-between"><span>Subtotal</span><span><?= rupiah($pesanan['subtotal']) ?></span></div>
                    <?php if ((int) $pesanan['diskon'] > 0): ?>
                        <div class="flex justify-between text-emerald-600"><span>Diskon <?= esc($pesanan['kode_kupon']) ?></span><span>-<?= rupiah($pesanan['diskon']) ?></span></div>
                    <?php endif; ?>
                    <?php if ((int) ($pesanan['ongkir'] ?? 0) > 0): ?>
                        <div class="flex justify-between"><span>Ongkir</span><span><?= rupiah($pesanan['ongkir']) ?></span></div>
                    <?php endif; ?>
                    <div class="flex justify-between text-base font-extrabold pt-1">
                        <span>Total</span>
                        <span class="text-forest-900 dark:text-limebrand-400"><?= rupiah($pesanan['total']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kontrol Admin & Bukti Bayar -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Bukti Pembayaran + Verifikasi Lunas -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Bukti Pembayaran</h3>
                <?php if (! empty($pesanan['bukti_bayar'])): ?>
                    <img src="<?= base_url($pesanan['bukti_bayar']) ?>" alt="Bukti Bayar"
                         @click="openLightbox('Bukti Bayar: <?= esc($pesanan['nama_pelanggan'], 'js') ?>', '<?= esc($pesanan['kode_invoice'], 'js') ?>', '<?= base_url($pesanan['bukti_bayar']) ?>')"
                         class="w-full max-h-60 object-contain rounded-xl bg-forest-50 dark:bg-forest-950 border cursor-pointer">
                <?php else: ?>
                    <p class="text-xs text-slate-500">Belum ada gambar bukti pembayaran terunggah.</p>
                <?php endif; ?>

                <?php if ($canManage && ($pesanan['status_bayar'] ?? 'unpaid') === 'unpaid' && $pesanan['status'] !== 'Dibatalkan'): ?>
                    <form action="<?= site_url('admin/transaksi/verifikasi/' . (int) $pesanan['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold">
                            <i class="bi bi-patch-check-fill mr-1"></i> Verifikasi Pembayaran LUNAS
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Update Status Pesanan (Khusus Admin) -->
            <?php if ($canManage && ! empty($nextOpts)): ?>
                <form action="<?= site_url('admin/transaksi/status/' . (int) $pesanan['id']) ?>" method="post"
                      class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
                    <?= csrf_field() ?>
                    <h3 class="font-extrabold text-sm">Update Status Pesanan</h3>
                    <div>
                        <label class="block font-bold mb-1">Status Baru</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                            <?php foreach ($nextOpts as $opt): ?>
                                <option value="<?= esc($opt) ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Catatan Pengiriman (opsional)</label>
                        <input type="text" name="catatan_tracking" placeholder="Misal: Pesanan sedang diantar kurir warung"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                        Simpan Status Pesanan
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
