<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<script>
function pesananPage() {
    return {
        orders: <?= json_encode(array_map(static fn ($o) => [
            'id'           => (int) $o['id'],
            'status'       => $o['status'],
            'status_bayar' => $o['status_bayar'],
        ], $daftar ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        init() {
            setInterval(async () => {
                try {
                    const res = await fetch('<?= site_url('pesanan/data') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!res.ok) return;
                    const d = await res.json();
                    if (d.ok && Array.isArray(d.orders)) {
                        const changed = d.orders.some((o, i) => !this.orders[i] || o.status !== this.orders[i].status || o.status_bayar !== this.orders[i].status_bayar);
                        if (changed) window.location.reload();
                    }
                } catch (e) {}
            }, 12000);
        }
    };
}
</script>
<div class="space-y-6" x-data="pesananPage()">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-forest-900 dark:text-white">Pesanan Saya</h1>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Pantau status pesanan Anda, unggah bukti bayar, dan konfirmasi saat barang sudah diterima.</p>
        </div>
        <?php if (! empty($rfm)): ?>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 text-xs">
                <span class="font-bold">Level:</span>
                <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded-lg bg-limebrand-500 text-forest-900 font-extrabold"><?= esc($rfm['segment_label']) ?></span>
                <span>&middot; <strong><?= number_format((int) $rfm['poin'], 0, ',', '.') ?> pts</strong></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($daftar)): ?>
        <div class="rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-12 text-center space-y-3">
            <i class="bi bi-bag text-5xl text-slate-300 dark:text-forest-700"></i>
            <p class="font-bold text-sm">Belum ada riwayat pesanan.</p>
            <a href="<?= site_url('/') ?>" class="inline-block px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
                Belanja di Warung Kembar
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($daftar as $o): ?>
                <?php
                $st     = status_pesanan_badge($o['status']);
                $stByr  = status_bayar_badge($o);
                $bisaTerima = in_array($o['status'], ['Siap Diambil', 'Dikirim'], true);
                ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-forest-800 pb-3">
                        <div>
                            <a href="<?= site_url('pesanan/' . (int) $o['id']) ?>" class="font-extrabold text-sm text-forest-900 dark:text-limebrand-400 hover:underline">
                                <?= esc($o['kode_invoice']) ?>
                            </a>
                            <p class="text-[11px] text-slate-500 dark:text-emerald-300/70">
                                <?= esc(indo_date($o['created_at'], true)) ?> &middot; <?= esc(metode_bayar_label($o['pembayaran'])) ?>
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-forest-800 text-slate-700 dark:text-emerald-200"><?= esc($stByr['label']) ?></span>
                            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg <?= $st['tone'] === 'success' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : ($st['tone'] === 'danger' ? 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' : 'bg-limebrand-500/25 text-forest-900 dark:text-limebrand-400') ?>">
                                <?= esc($st['label']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 text-xs">
                            <?php foreach (array_slice($o['items'] ?? [], 0, 3) as $it): ?>
                                <p class="text-slate-700 dark:text-emerald-100/90">
                                    <strong><?= (int) $it['qty'] ?>x</strong> <?= esc($it['nmproduk']) ?>
                                </p>
                            <?php endforeach; ?>
                            <?php if (count($o['items'] ?? []) > 3): ?>
                                <p class="text-slate-400">+<?= count($o['items']) - 3 ?> item lainnya</p>
                            <?php endif; ?>
                            <p class="text-[11px] text-slate-500 dark:text-emerald-300/70 pt-1"><?= esc($o['catatan_tracking'] ?? '') ?></p>
                        </div>

                        <div class="flex flex-col sm:items-end gap-2.5">
                            <div class="sm:text-right">
                                <p class="text-[11px] text-slate-400">Total Belanja</p>
                                <p class="text-lg font-extrabold text-forest-900 dark:text-limebrand-400"><?= rupiah($o['total']) ?></p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <?php if ($bisaTerima): ?>
                                    <form action="<?= site_url('pesanan/terima/' . (int) $o['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="px-3.5 py-2 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 text-xs font-extrabold shadow">
                                            <i class="bi bi-check2-circle mr-1"></i> Pesanan Diterima
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <a href="<?= site_url('pesanan/' . (int) $o['id']) ?>"
                                   class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-forest-700 text-xs font-bold hover:bg-forest-50 dark:hover:bg-forest-800">
                                    Detail &amp; Lacak
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
