<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-forest-900 to-forest-700 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-limebrand-500/20 text-limebrand-400 text-xs font-bold mb-2">Program Loyalitas Member</span>
            <h1 class="text-2xl font-extrabold">Promo &amp; Voucher Aktif Warung Kembar</h1>
            <p class="text-xs text-emerald-100/80 mt-1">Gunakan kode voucher sesuai level keanggotaan Anda saat checkout atau saat berbelanja di warung.</p>
        </div>
        <?php if (! empty($memberData)): ?>
            <?php $katPel = (string) ($memberData['kategori_pelanggan'] ?? 'Baru'); ?>
            <div class="rounded-2xl bg-white/10 border border-white/15 px-4 py-3 text-xs shrink-0 space-y-0.5">
                <p class="text-emerald-200">Status Pelanggan Anda:</p>
                <p class="text-base font-extrabold text-limebrand-400">
                    <?= esc($katPel) ?> <?= ! empty($rfmProfile['segment_label']) ? '&middot; ' . esc($rfmProfile['segment_label']) : '' ?>
                </p>
                <p class="text-[11px] text-emerald-100/80">
                    <?= $katPel === 'VIP' ? 'Bebas pilih promo VIP & Champions!' : ($katPel === 'Loyal' ? 'Cocok dengan voucher pelanggan setia!' : 'Gunakan voucher selamat datang untuk belanja lebih hemat!') ?>
                </p>
            </div>
        <?php elseif (! empty($rfmProfile)): ?>
            <div class="rounded-2xl bg-white/10 border border-white/15 px-4 py-3 text-xs shrink-0">
                <p class="text-emerald-200">Level Member Anda Saat Ini:</p>
                <p class="text-base font-extrabold text-limebrand-400 mt-0.5"><?= esc($rfmProfile['segment_label']) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach (($kuponList ?? []) as $k): ?>
            <?php
            $target = (string) ($k['target_segment'] ?? 'all');
            $segLabel = \App\Models\KuponModel::SEGMENT_LABELS[$target] ?? $target;
            $nilaiText = ($k['jenis'] === 'persen')
                ? (int) $k['nilai'] . '%' . ((int) $k['maks_diskon'] > 0 ? ' (maks ' . rupiah($k['maks_diskon']) . ')' : '')
                : rupiah($k['nilai']);
            ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 flex flex-col justify-between gap-4 shadow-xs">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg text-[11px] font-bold bg-limebrand-500/20 text-forest-800 dark:text-limebrand-400">
                            <?= esc($segLabel) ?>
                        </span>
                        <span class="text-xs font-extrabold text-forest-700 dark:text-limebrand-400"><?= esc($nilaiText) ?></span>
                    </div>
                    <h2 class="font-extrabold text-base text-forest-900 dark:text-white"><?= esc($k['judul']) ?></h2>
                    <p class="text-xs text-slate-600 dark:text-emerald-200/80"><?= esc($k['deskripsi'] ?: 'Berlaku untuk pembelian produk Warung Kembar.') ?></p>
                    <p class="text-[11px] text-slate-500 dark:text-emerald-300/70">
                        Min. belanja: <strong><?= rupiah($k['min_belanja']) ?></strong>
                        <?php if (! empty($k['sampai_tanggal'])): ?>
                            &middot; s/d <?= esc(indo_date($k['sampai_tanggal'])) ?>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="pt-3 border-t border-dashed border-slate-200 dark:border-forest-700 flex items-center justify-between gap-2">
                    <code class="px-3 py-1.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 font-extrabold text-sm tracking-wider text-forest-900 dark:text-limebrand-400">
                        <?= esc($k['kode']) ?>
                    </code>
                    <button type="button" @click="copyText('<?= esc($k['kode']) ?>', 'Kode voucher disalin')"
                            class="px-3.5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold hover:opacity-95 transition">
                        <i class="bi bi-clipboard-check mr-1"></i> Salin
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
