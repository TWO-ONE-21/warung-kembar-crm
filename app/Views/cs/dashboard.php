<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Ringkasan Layanan CS & Sales -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Total Pelanggan</p>
            <p class="text-3xl font-extrabold text-forest-900 dark:text-white mt-1"><?= (int) ($totalPelanggan ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Komplain Perlu Ditangani</p>
            <p class="text-3xl font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= (int) ($openComplaints ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Pesan Masuk Baru</p>
            <p class="text-3xl font-extrabold text-sky-600 dark:text-sky-400 mt-1"><?= (int) ($unreadInbox ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Prospek &amp; Negosiasi</p>
            <p class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-1"><?= (int) ($prospekCount ?? 0) + (int) ($negosiasiCount ?? 0) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <h2 class="text-base font-extrabold text-forest-900 dark:text-white mb-3">Pelanggan Terdaftar Terbaru</h2>
            <div class="divide-y divide-slate-100 dark:divide-forest-800">
                <?php foreach ($recentPelanggan ?? [] as $m): ?>
                    <?php $badge = kategori_pelanggan_badge((string) ($m['kategori_pelanggan'] ?? 'Baru')); ?>
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-sm text-slate-900 dark:text-white"><?= esc($m['nama']) ?></p>
                            <p class="text-xs text-slate-500 dark:text-emerald-300/70"><?= esc($m['no_hp'] ?: $m['email']) ?></p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= esc($badge['bg']) ?>"><?= esc($badge['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 shadow-sm">
            <h2 class="text-base font-extrabold text-forest-900 dark:text-white mb-3">Antrean Tiket Komplain</h2>
            <?php if (empty($recentComplaints)): ?>
                <p class="text-xs text-slate-500 dark:text-emerald-300/70 py-6 text-center">Belum ada tiket komplain pelanggan.</p>
            <?php else: ?>
                <div class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach ($recentComplaints as $c): ?>
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-sm text-slate-900 dark:text-white"><?= esc($c['judul']) ?></p>
                                <p class="text-xs text-slate-500 dark:text-emerald-300/70"><?= esc($c['member_nama'] ?: 'Pelanggan') ?> &middot; <?= esc(strtoupper((string) $c['channel'])) ?></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-forest-800"><?= esc(ucfirst((string) $c['status'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
