<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{
    pendingCount: <?= (int) ($pendingCount ?? 0) ?>,
    activeCount: <?= (int) ($activeCount ?? 0) ?>,
    proofPending: <?= (int) ($proofPending ?? 0) ?>,
    todayOrders: <?= (int) ($todayOrders ?? 0) ?>,
    todayRevenueFmt: '<?= esc(rupiah($todayRevenue ?? 0)) ?>',
    activeCarts: <?= (int) ($activeCarts ?? 0) ?>,
    init() {
        setInterval(async () => {
            try {
                const res = await fetch('<?= site_url('admin/dashboard/data') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) return;
                const d = await res.json();
                if (d.ok) {
                    this.pendingCount = d.pendingCount;
                    this.activeCount = d.activeCount;
                    this.proofPending = d.proofPending;
                    this.todayOrders = d.todayOrders;
                    this.todayRevenueFmt = d.todayRevenueFmt;
                    this.activeCarts = d.activeCarts;
                }
            } catch (e) {}
        }, 12000);
    }
}">
    <!-- Hero Operasional -->
    <div class="rounded-3xl bg-gradient-to-r from-forest-900 via-forest-800 to-forest-700 text-white p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-lg">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-limebrand-500/20 text-limebrand-400 text-xs font-bold mb-2">Operasional Penjaga Warung</span>
            <h2 class="text-xl sm:text-2xl font-extrabold">Selamat Bertugas, <?= esc($staffNama ?? 'Admin') ?></h2>
            <p class="text-xs text-emerald-100/80 mt-1">Kelola kasir harian, buku bon pelanggan, kulakan stok, verifikasi bukti bayar, serta pantau jajanan mendekati kedaluwarsa.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?= site_url('admin/kasir') ?>" class="inline-flex items-center whitespace-nowrap px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow">
                <i class="bi bi-calculator-fill mr-1"></i> Buka Kasir
            </a>
            <a href="<?= site_url('admin/hutang') ?>" class="inline-flex items-center whitespace-nowrap px-4 py-2.5 rounded-xl bg-white/15 border border-white/20 text-white text-xs font-bold">
                <i class="bi bi-journal-bookmark-fill mr-1"></i> Buku Bon
            </a>
        </div>
    </div>

    <!-- KPI Harian (Live Polling) -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] text-slate-500 font-bold uppercase">Perlu Konfirmasi</p>
            <p class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-1" x-text="pendingCount"></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] text-slate-500 font-bold uppercase">Sedang Diproses</p>
            <p class="text-2xl font-extrabold text-sky-600 dark:text-sky-400 mt-1" x-text="activeCount"></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] text-slate-500 font-bold uppercase">Verifikasi Bukti</p>
            <p class="text-2xl font-extrabold text-rose-600 dark:text-rose-400 mt-1" x-text="proofPending"></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] text-slate-500 font-bold uppercase">Omzet Hari Ini</p>
            <p class="text-lg font-extrabold text-forest-900 dark:text-limebrand-400 mt-1" x-text="todayRevenueFmt"></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] text-slate-500 font-bold uppercase">Piutang Bon Aktif</p>
            <p class="text-lg font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= rupiah($bonSummary['total_sisa_hutang'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] text-slate-500 font-bold uppercase">Keranjang Aktif</p>
            <p class="text-2xl font-extrabold text-forest-900 dark:text-white mt-1" x-text="activeCarts"></p>
        </div>
    </div>

    <!-- 3 Panel Alert Kritis Warung Kembar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Alert 1: Bon Jatuh Tempo / Overdue -->
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-rose-200 dark:border-rose-900/60 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-sm text-rose-700 dark:text-rose-400"><i class="bi bi-alarm-fill mr-1"></i> Bon Jatuh Tempo &amp; Overdue</h3>
                <a href="<?= site_url('admin/hutang?status=aktif') ?>" class="text-xs font-bold hover:underline">Kelola &rarr;</a>
            </div>
            <?php if (empty($dueBonList)): ?>
                <p class="text-xs text-slate-500">Tidak ada bon jatuh tempo dalam 3 hari ke depan.</p>
            <?php else: ?>
                <div class="space-y-2">
                    <?php foreach ($dueBonList as $b): ?>
                        <?php $hb = status_hutang_badge($b); ?>
                        <a href="<?= site_url('admin/hutang/' . (int) $b['id']) ?>"
                           class="block rounded-xl bg-rose-50/70 dark:bg-forest-950 p-3 border border-rose-100 dark:border-forest-800 hover:border-rose-400 transition text-xs">
                            <div class="flex justify-between font-bold">
                                <span><?= esc($b['nama_pelanggan']) ?></span>
                                <span class="text-rose-600"><?= rupiah($b['sisa_hutang']) ?></span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5"><?= esc($hb['label']) ?> &middot; Tempo <?= esc(indo_date($b['jatuh_tempo'])) ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Alert 2: Kontrol Kedaluwarsa (Expired Date) -->
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-amber-200 dark:border-amber-900/60 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-sm text-amber-700 dark:text-amber-400"><i class="bi bi-calendar-x-fill mr-1"></i> Produk Segera / Sudah Expired</h3>
                <a href="<?= site_url('admin/produk?filter=expired') ?>" class="text-xs font-bold hover:underline">Lihat &rarr;</a>
            </div>
            <?php if (empty($expiringList)): ?>
                <p class="text-xs text-slate-500">Semua produk dalam masa kedaluwarsa aman.</p>
            <?php else: ?>
                <div class="space-y-2">
                    <?php foreach ($expiringList as $ep): ?>
                        <?php $eb = expired_status_badge($ep['tanggal_expired']); ?>
                        <div class="rounded-xl bg-amber-50/70 dark:bg-forest-950 p-3 border border-amber-100 dark:border-forest-800 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold truncate"><?= esc($ep['nmproduk']) ?></p>
                                <p class="text-[11px] text-slate-500">Stok: <?= (int) $ep['stok'] ?> <?= esc($ep['satuan']) ?></p>
                            </div>
                            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-extrabold shrink-0 <?= $eb['status'] === 'expired' ? 'bg-rose-600 text-white' : 'bg-amber-400 text-forest-950' ?>">
                                <?= esc($eb['label']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Alert 3: Stok Menipis & Tombol Kulakan -->
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-sm text-forest-900 dark:text-limebrand-400"><i class="bi bi-box-seam-fill mr-1"></i> Stok Menipis (Perlu Kulakan)</h3>
                <a href="<?= site_url('admin/kulakan') ?>" class="text-xs font-bold hover:underline">Kulakan &rarr;</a>
            </div>
            <?php if (empty($lowStocks)): ?>
                <p class="text-xs text-slate-500">Seluruh stok produk masih mencukupi batas minimum.</p>
            <?php else: ?>
                <div class="space-y-2">
                    <?php foreach ($lowStocks as $ls): ?>
                        <div class="rounded-xl bg-forest-50 dark:bg-forest-950 p-3 border border-slate-100 dark:border-forest-800 flex items-center justify-between text-xs">
                            <div class="min-w-0">
                                <p class="font-bold truncate"><?= esc($ls['nmproduk']) ?></p>
                                <p class="text-[11px] text-slate-500">Min. stok: <?= (int) $ls['min_stok'] ?> <?= esc($ls['satuan']) ?></p>
                            </div>
                            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300 font-extrabold shrink-0">
                                Sisa <?= (int) $ls['stok'] ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
            <h3 class="font-extrabold text-sm">Transaksi Terbaru (Klik Nama untuk Cek Bukti Bayar)</h3>
            <a href="<?= site_url('admin/transaksi') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Semua Transaksi &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Invoice</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Bayar</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach (($recentOrders ?? []) as $o): ?>
                        <?php
                        $sb = status_bayar_badge($o);
                        $sp = status_pesanan_badge($o['status']);
                        $buktiUrl = ! empty($o['bukti_bayar']) ? base_url($o['bukti_bayar']) : '';
                        ?>
                        <tr class="hover:bg-forest-50/50 dark:hover:bg-forest-800/40">
                            <td class="px-4 py-3 font-extrabold whitespace-nowrap"><?= esc($o['kode_invoice']) ?></td>
                            <td class="px-4 py-3 min-w-[150px]">
                                <button type="button"
                                        @click="openLightbox('Bukti Bayar: <?= esc($o['nama_pelanggan'], 'js') ?>', '<?= esc($o['kode_invoice'], 'js') ?> • <?= esc($sb['label'], 'js') ?>', '<?= esc($buktiUrl, 'js') ?>', '<?= site_url('admin/transaksi/' . (int) $o['id']) ?>')"
                                        class="font-bold text-left text-forest-700 dark:text-limebrand-400 hover:underline inline-flex items-center gap-1.5">
                                    <span><?= esc($o['nama_pelanggan']) ?></span>
                                    <?php if ($buktiUrl): ?><i class="bi bi-image"></i><?php endif; ?>
                                </button>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap"><?= esc($sb['label']) ?></td>
                            <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap"><?= rupiah($o['total']) ?></td>
                            <td class="px-4 py-3 whitespace-nowrap"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200 font-bold"><?= esc($sp['label']) ?></span></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= site_url('admin/transaksi/' . (int) $o['id']) ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Kelola</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?= $this->include('shared/executive_indicators_card') ?>
</div>
<?= $this->endSection() ?>
