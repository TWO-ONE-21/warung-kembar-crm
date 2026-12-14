<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<script>
function transaksiPage() {
    return {
        ordersSnapshot: <?= json_encode(array_map(static fn ($o) => [
            'id'           => (int) $o['id'],
            'status'       => $o['status'],
            'status_bayar' => $o['status_bayar'],
        ], $orders ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        init() {
            setInterval(async () => {
                try {
                    const res = await fetch('<?= site_url($prefix . '/transaksi/data') ?>' + window.location.search, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const d = await res.json();
                    if (d.ok && Array.isArray(d.orders)) {
                        const changed = d.orders.length !== this.ordersSnapshot.length ||
                            d.orders.some((o, i) => !this.ordersSnapshot[i] || o.id !== this.ordersSnapshot[i].id || o.status !== this.ordersSnapshot[i].status || o.status_bayar !== this.ordersSnapshot[i].status_bayar);
                        if (changed) window.location.reload();
                    }
                } catch (e) {}
            }, 12000);
        }
    };
}
</script>
<div class="space-y-5" x-data="transaksiPage()">
    <!-- Filter Bar -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
        <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari invoice atau nama..."
               class="px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">

        <select name="status" class="px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <option value="semua">Semua Status Pesanan</option>
            <?php foreach (\App\Models\PesananModel::ALLOWED_STATUSES as $st): ?>
                <option value="<?= esc($st) ?>" <?= ($status ?? 'semua') === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="channel" class="px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <option value="semua">Semua Channel</option>
            <option value="online" <?= ($channel ?? '') === 'online' ? 'selected' : '' ?>>Pesanan Online</option>
            <option value="kasir" <?= ($channel ?? '') === 'kasir' ? 'selected' : '' ?>>Kasir Warung</option>
        </select>

        <select name="status_bayar" class="px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <option value="semua">Semua Status Bayar</option>
            <option value="proof_uploaded" <?= ($statusBayar ?? '') === 'proof_uploaded' ? 'selected' : '' ?>>Bukti Terunggah (<?= (int) ($proofPending ?? 0) ?>)</option>
            <option value="unpaid" <?= ($statusBayar ?? '') === 'unpaid' ? 'selected' : '' ?>>Belum Lunas</option>
            <option value="paid" <?= ($statusBayar ?? '') === 'paid' ? 'selected' : '' ?>>Lunas</option>
            <option value="bon" <?= ($statusBayar ?? '') === 'bon' ? 'selected' : '' ?>>Masuk Buku Bon</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
            <i class="bi bi-funnel-fill mr-1"></i> Terapkan Filter
        </button>
    </form>

    <!-- Tabel Transaksi -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
            <p class="text-xs font-bold text-slate-500">
                Klik <strong>nama pelanggan</strong> untuk melihat pratinjau bukti pembayaran.
            </p>
            <span class="text-xs font-extrabold"><?= count($orders ?? []) ?> transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-3 py-3 text-left">Invoice / Tanggal</th>
                        <th class="px-3 py-3 text-left">Nama Pelanggan</th>
                        <th class="px-3 py-3 text-left">Channel &amp; Metode</th>
                        <th class="px-3 py-3 text-left">Status Bayar</th>
                        <th class="px-3 py-3 text-right">Total</th>
                        <th class="px-3 py-3 text-left">Status Pesanan</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada transaksi sesuai filter.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                            <?php
                            $sb       = status_bayar_badge($o);
                            $sp       = status_pesanan_badge($o['status']);
                            $buktiUrl = ! empty($o['bukti_bayar']) ? base_url($o['bukti_bayar']) : '';
                            $sbClass  = $sb['tone'] === 'success'
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300'
                                : ($sb['tone'] === 'info'
                                    ? 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-300'
                                    : ($sb['tone'] === 'warning'
                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300'
                                        : 'bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200'));
                            ?>
                            <tr class="hover:bg-forest-50/50 dark:hover:bg-forest-800/40">
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <p class="font-extrabold"><?= esc($o['kode_invoice']) ?></p>
                                    <p class="text-[11px] text-slate-400"><?= esc(indo_date($o['created_at'], true)) ?></p>
                                </td>
                                <td class="px-3 py-3">
                                    <button type="button"
                                            @click="openLightbox('Bukti Pembayaran: <?= esc($o['nama_pelanggan'], 'js') ?>', '<?= esc($o['kode_invoice'], 'js') ?> • <?= esc(rupiah($o['total']), 'js') ?>', '<?= esc($buktiUrl, 'js') ?>', '<?= site_url($prefix . '/transaksi/' . (int) $o['id']) ?>')"
                                            class="font-extrabold text-left text-forest-700 dark:text-limebrand-400 hover:underline inline-flex items-center flex-wrap gap-1.5">
                                        <span><?= esc($o['nama_pelanggan']) ?></span>
                                        <?php if ($buktiUrl): ?>
                                            <span class="inline-flex items-center gap-1 whitespace-nowrap px-2 py-0.5 rounded-md bg-limebrand-500/25 text-forest-900 dark:text-limebrand-400 text-[10px]">
                                                <i class="bi bi-image"></i> Lihat Bukti
                                            </span>
                                        <?php endif; ?>
                                    </button>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <p class="uppercase font-extrabold"><?= esc($o['channel']) ?></p>
                                    <p class="text-[11px] text-slate-400"><?= esc(metode_bayar_label($o['pembayaran'])) ?></p>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold <?= $sbClass ?>">
                                        <?= esc($sb['label']) ?>
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right font-extrabold whitespace-nowrap"><?= rupiah($o['total']) ?></td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200"><?= esc($sp['label']) ?></span>
                                </td>
                                <td class="px-3 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2.5">
                                        <a href="<?= site_url($prefix . '/transaksi/' . (int) $o['id']) ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Detail</a>
                                        <a href="<?= site_url($prefix . '/transaksi/struk/' . (int) $o['id']) ?>" target="_blank" class="text-slate-500 hover:text-forest-900 dark:hover:text-limebrand-400"><i class="bi bi-printer"></i></a>
                                    </div>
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
