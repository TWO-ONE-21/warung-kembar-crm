<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<script>
function keranjangPage() {
    return {
        cnt: <?= count($carts ?? []) ?>,
        init() {
            setInterval(async () => {
                try {
                    const res = await fetch('<?= site_url($prefix . '/keranjang/data') ?>', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const d = await res.json();
                    if (d.ok && Number(d.count) !== this.cnt) window.location.reload();
                } catch (e) {}
            }, 12000);
        }
    };
}
</script>
<div class="space-y-5" x-data="keranjangPage()">
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 flex items-center justify-between">
        <div>
            <h2 class="text-base font-extrabold">Keranjang Belanja Belum Checkout</h2>
            <p class="text-xs text-slate-500">Pantau pelanggan yang sudah memasukkan produk ke keranjang agar bisa segera di-follow up via WhatsApp.</p>
        </div>
        <span class="px-3 py-1 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold"><?= count($carts ?? []) ?> Keranjang Aktif</span>
    </div>

    <?php if (empty($carts)): ?>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-10 text-center text-sm text-slate-400">
            Saat ini tidak ada keranjang pelanggan yang tertinggal.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($carts as $c): ?>
                <?php
                $waMsg = 'Halo ' . $c['member_nama'] . ', kami lihat masih ada ' . (int) $c['jumlah_item']
                       . ' barang di keranjang Anda di ' . ($profilToko['nama_toko'] ?? 'Warung Kembar')
                       . '. Mau dibantu proses pengantaran atau pakai voucher KEMBAR10?';
                $waUrl = wa_link($c['member_no_hp'] ?? '', $waMsg);
                ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
                    <div class="flex items-start justify-between gap-2 border-b border-slate-100 dark:border-forest-800 pb-3">
                        <div>
                            <p class="font-extrabold text-sm"><?= esc($c['member_nama']) ?> (@<?= esc($c['member_username']) ?>)</p>
                            <p class="text-[11px] text-slate-400">Terakhir aktif: <?= esc(indo_date($c['updated_at'], true)) ?></p>
                        </div>
                        <span class="font-extrabold text-sm text-forest-700 dark:text-limebrand-400"><?= rupiah($c['subtotal']) ?></span>
                    </div>

                    <ul class="space-y-1">
                        <?php foreach (($c['items'] ?? []) as $it): ?>
                            <li class="flex justify-between">
                                <span><strong><?= (int) ($it['qty'] ?? 1) ?>x</strong> <?= esc($it['nmproduk'] ?? 'Produk') ?></span>
                                <span><?= rupiah((int) ($it['harga'] ?? 0) * (int) ($it['qty'] ?? 1)) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="pt-2 flex justify-between items-center">
                        <a href="<?= site_url($prefix . '/pelanggan/' . (int) $c['member_id']) ?>" class="font-bold hover:underline">Profil Member</a>
                        <?php if ($waUrl !== '#'): ?>
                            <a href="<?= esc($waUrl) ?>" target="_blank" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white font-bold">
                                <i class="bi bi-whatsapp mr-1"></i> Follow-Up WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
