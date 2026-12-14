<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$st         = status_pesanan_badge($pesanan['status']);
$stByr      = status_bayar_badge($pesanan);
$bankInfo   = ($pesanan['pembayaran'] ?? '') === 'transfer' ? bank_toko_info($pesanan['bank_tujuan'] ?? null) : null;
$bisaBukti  = in_array($pesanan['pembayaran'], ['transfer', 'qris'], true) && $pesanan['status'] !== 'Dibatalkan' && ($pesanan['status_bayar'] ?? 'unpaid') !== 'paid';
$bisaTerima = in_array($pesanan['status'], ['Siap Diambil', 'Dikirim'], true);
$bisaBatal  = in_array($pesanan['status'], ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses'], true);
?>
<div class="space-y-6" x-data="{
    statusNow: '<?= esc($pesanan['status']) ?>',
    statusBayarNow: '<?= esc($pesanan['status_bayar']) ?>',
    init() {
        setInterval(async () => {
            try {
                const res = await fetch('<?= site_url('pesanan/status/' . (int) $pesanan['id']) ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) return;
                const d = await res.json();
                if (d.ok && (d.status !== this.statusNow || d.status_bayar !== this.statusBayarNow)) {
                    window.location.reload();
                }
            } catch (e) {}
        }, 10000);
    }
}">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="<?= site_url('pesanan') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Pesanan Saya</a>
            <h1 class="text-2xl font-extrabold text-forest-900 dark:text-white mt-1"><?= esc($pesanan['kode_invoice']) ?></h1>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70"><?= esc(indo_date($pesanan['created_at'], true)) ?></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= site_url('pesanan/struk/' . (int) $pesanan['id']) ?>" target="_blank"
               class="px-4 py-2 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-900 text-xs font-bold">
                <i class="bi bi-printer mr-1"></i> Cetak Struk
            </a>
            <?php if ($bisaTerima): ?>
                <form action="<?= site_url('pesanan/terima/' . (int) $pesanan['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 text-xs font-extrabold shadow">
                        <i class="bi bi-check2-circle mr-1"></i> Pesanan Diterima
                    </button>
                </form>
            <?php endif; ?>
            <?php if ($bisaBatal): ?>
                <form action="<?= site_url('pesanan/batal/' . (int) $pesanan['id']) ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 text-rose-600 text-xs font-bold border border-rose-200 dark:border-rose-800">
                        Batalkan
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status & Tracking -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-lg bg-limebrand-500/25 text-forest-900 dark:text-limebrand-400">Status: <?= esc($st['label']) ?></span>
                <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-lg bg-slate-100 dark:bg-forest-800"><?= esc($stByr['label']) ?></span>
            </div>
            <span class="text-xs text-slate-500">Metode: <strong><?= esc(metode_bayar_label($pesanan['pembayaran'])) ?></strong></span>
        </div>
        <p class="text-sm text-slate-700 dark:text-emerald-100/90"><i class="bi bi-geo-alt-fill text-forest-700 dark:text-limebrand-400 mr-1"></i> <?= esc($pesanan['catatan_tracking'] ?? '-') ?></p>
        <p class="text-xs text-slate-500 dark:text-emerald-300/70">Alamat / Pemenuhan: <?= esc($pesanan['alamat']) ?></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Rincian Produk -->
        <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4">
            <h2 class="font-extrabold text-sm border-b border-slate-100 dark:border-forest-800 pb-2.5">Rincian Item Belanja</h2>
            <div class="divide-y divide-slate-100 dark:divide-forest-800 text-sm">
                <?php foreach ($pesanan['items'] ?? [] as $it): ?>
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold"><?= esc($it['nmproduk']) ?></p>
                            <p class="text-xs text-slate-500"><?= (int) $it['qty'] ?> x <?= rupiah($it['harga']) ?></p>
                        </div>
                        <p class="font-extrabold"><?= rupiah((int) $it['subtotal_item'] ?: ((int) $it['harga'] * (int) $it['qty'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="border-t border-slate-100 dark:border-forest-800 pt-3 space-y-1.5 text-xs">
                <div class="flex justify-between"><span>Subtotal</span><span><?= rupiah($pesanan['subtotal']) ?></span></div>
                <?php if ((int) $pesanan['diskon'] > 0): ?>
                    <div class="flex justify-between text-emerald-600"><span>Diskon Voucher (<?= esc($pesanan['kode_kupon']) ?>)</span><span>-<?= rupiah($pesanan['diskon']) ?></span></div>
                <?php endif; ?>
                <?php if ((int) $pesanan['poin_dipakai'] > 0): ?>
                    <div class="flex justify-between text-emerald-600"><span>Potongan Poin (<?= (int) $pesanan['poin_dipakai'] ?> pts)</span><span>-<?= rupiah((int) $pesanan['poin_dipakai'] * \App\Models\PesananModel::NILAI_POIN) ?></span></div>
                <?php endif; ?>
                <?php if ((int) ($pesanan['ongkir'] ?? 0) > 0): ?>
                    <div class="flex justify-between"><span>Ongkos Kirim</span><span><?= rupiah($pesanan['ongkir']) ?></span></div>
                <?php endif; ?>
                <div class="flex justify-between text-base font-extrabold pt-2 border-t border-slate-100 dark:border-forest-800">
                    <span>Total Bayar</span>
                    <span class="text-forest-900 dark:text-limebrand-400"><?= rupiah($pesanan['total']) ?></span>
                </div>
            </div>
        </div>

        <!-- Kolom Pembayaran / Bukti / Rating -->
        <div class="lg:col-span-5 space-y-5">
            <?php if ($bisaBukti): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4">
                    <h2 class="font-extrabold text-sm">Instruksi &amp; Upload Bukti Pembayaran</h2>
                    <?php if ($bankInfo): ?>
                        <div class="rounded-xl bg-forest-50 dark:bg-forest-950 p-3.5 text-xs space-y-1">
                            <p class="font-bold"><?= esc($bankInfo['bank']) ?></p>
                            <?php if (is_toko_field_filled($bankInfo['nomor'] ?? '')): ?>
                                <p class="text-base font-extrabold text-forest-900 dark:text-limebrand-400"><?= esc($bankInfo['nomor']) ?></p>
                                <?php if (is_toko_field_filled($bankInfo['atas_nama'] ?? '')): ?>
                                    <p class="text-slate-500">a.n. <?= esc($bankInfo['atas_nama']) ?></p>
                                <?php endif; ?>
                                <button type="button" @click="copyText('<?= esc($bankInfo['nomor']) ?>', 'No. Rekening disalin')"
                                        class="mt-1 inline-flex items-center whitespace-nowrap px-3 py-1 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-bold">
                                    Salin Rekening
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php elseif (($pesanan['pembayaran'] ?? '') === 'qris'): ?>
                        <div class="text-center space-y-2">
                            <img src="<?= esc(qris_toko_url($profilToko)) ?>" alt="QRIS Statis" class="w-48 mx-auto rounded-xl border bg-white p-1.5">
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('pesanan/bukti/' . (int) $pesanan['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-3">
                        <?= csrf_field() ?>
                        <input type="file" name="bukti_bayar" required accept=".jpg,.jpeg,.png,.webp,.svg,.pdf"
                               class="block w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:font-bold file:bg-forest-900 file:text-limebrand-400">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
                            <i class="bi bi-cloud-arrow-up-fill mr-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if (! empty($pesanan['bukti_bayar'])): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-2.5">
                    <h3 class="font-extrabold text-sm">Bukti Pembayaran Terunggah</h3>
                    <img src="<?= base_url($pesanan['bukti_bayar']) ?>" alt="Bukti Bayar" class="w-full max-h-64 object-contain rounded-xl bg-forest-50 dark:bg-forest-950 border">
                </div>
            <?php endif; ?>

            <!-- Rating & Ulasan -->
            <div id="ulasan" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h2 class="font-extrabold text-sm">Rating &amp; Ulasan Pelanggan</h2>
                <?php if (! empty($ulasan)): ?>
                    <div class="flex items-center gap-1 text-amber-400 text-base">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <i class="bi <?= $s <= (int) $ulasan['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                        <?php endfor; ?>
                        <span class="text-xs font-bold text-slate-600 dark:text-emerald-200 ml-1">(<?= (int) $ulasan['rating'] ?>/5)</span>
                    </div>
                    <p class="text-sm text-slate-700 dark:text-emerald-100/90"><?= esc($ulasan['ulasan'] ?: '-') ?></p>
                    <?php if (! empty($ulasan['balasan_admin'])): ?>
                        <div class="rounded-xl bg-forest-50 dark:bg-forest-950 border-l-4 border-limebrand-500 p-3 text-xs">
                            <p class="font-bold text-forest-900 dark:text-limebrand-400">Balasan Warung Kembar:</p>
                            <p class="mt-0.5"><?= esc($ulasan['balasan_admin']) ?></p>
                        </div>
                    <?php endif; ?>
                <?php elseif ($pesanan['status'] === 'Selesai'): ?>
                    <form action="<?= site_url('pesanan/rating/' . (int) $pesanan['id']) ?>" method="post" class="space-y-3" x-data="{ stars: 5 }">
                        <?= csrf_field() ?>
                        <input type="hidden" name="rating" :value="stars">
                        <div class="flex items-center gap-2 text-2xl">
                            <template x-for="n in [1,2,3,4,5]" :key="n">
                                <button type="button" @click="stars = n" class="focus:outline-none">
                                    <i class="bi" :class="n <= stars ? 'bi-star-fill text-amber-400' : 'bi-star text-slate-300'"></i>
                                </button>
                            </template>
                        </div>
                        <textarea name="ulasan" rows="2" placeholder="Bagikan pengalaman belanja Anda di Warung Kembar..."
                                  class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
                            Kirim Ulasan
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-xs text-slate-500">Ulasan dapat dikirim setelah pesanan selesai diterima.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
