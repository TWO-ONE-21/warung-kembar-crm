<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$m         = $memberData ?? [];
$rfm       = $rfmProfile ?? [];
$tier      = $rfm['tier'] ?? tier_member_info((int) ($rfm['monetary'] ?? 0));
$monetary  = (int) ($rfm['monetary'] ?? 0);
$nextMin   = $tier['next_min'] ?? null;
$pct       = $nextMin ? min(100, round(($monetary / $nextMin) * 100)) : 100;
$limitBon  = (int) ($m['limit_bon'] ?? 150000);
$sisaBon   = (int) ($sisaBonMember ?? 0);
?>
<div class="space-y-6">
    <!-- Kartu Loyalitas & Segmen Member -->
    <div class="rounded-3xl bg-gradient-to-br from-forest-900 via-forest-800 to-forest-700 text-white p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-7 space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-limebrand-500 text-forest-900 text-xs font-extrabold">
                    Badge <?= esc($tier['label']) ?>
                </span>
                <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold">
                    Level Member: <?= esc($rfm['segment_label'] ?? 'Pelanggan Baru') ?>
                </span>
            </div>
            <h1 class="text-2xl font-extrabold"><?= esc($m['nama'] ?? 'Member') ?></h1>
            <p class="text-xs text-emerald-100/80">@<?= esc($m['username'] ?? '-') ?> &middot; <?= esc($m['email'] ?? '-') ?></p>

            <div class="pt-2 space-y-1.5 max-w-md">
                <div class="flex justify-between text-xs">
                    <span>Total Belanja Selesai: <strong><?= rupiah($monetary) ?></strong></span>
                    <?php if ($nextMin): ?>
                        <span>Menuju <?= esc($tier['next_label']) ?>: <?= rupiah($nextMin) ?></span>
                    <?php else: ?>
                        <span class="text-limebrand-400 font-bold">Tier Tertinggi!</span>
                    <?php endif; ?>
                </div>
                <div class="h-2.5 rounded-full bg-white/15 overflow-hidden">
                    <div class="h-full rounded-full bg-limebrand-500" style="width: <?= $pct ?>%"></div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-3 text-xs">
            <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                <p class="text-emerald-200">Poin Loyalitas</p>
                <p class="text-2xl font-extrabold text-limebrand-400 mt-1"><?= number_format((int) ($m['poin'] ?? 0), 0, ',', '.') ?> pts</p>
                <p class="text-[11px] text-emerald-100/75">Senilai <?= rupiah((int) ($m['poin'] ?? 0) * 100) ?></p>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                <p class="text-emerald-200">Sisa Limit Bon</p>
                <p class="text-xl font-extrabold text-white mt-1"><?= rupiah(max(0, $limitBon - $sisaBon)) ?></p>
                <p class="text-[11px] text-emerald-100/75">Bon aktif: <?= rupiah($sisaBon) ?></p>
            </div>
        </div>
    </div>

    <!-- Form Edit Profil -->
    <div class="max-w-2xl rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 shadow-xs">
        <h2 class="text-base font-extrabold text-forest-900 dark:text-white mb-4">Perbarui Data Diri Member</h2>
        <form action="<?= site_url('member/profil/simpan') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= esc($m['nama'] ?? '') ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">No. WhatsApp</label>
                    <input type="text" name="no_hp" value="<?= esc($m['no_hp'] ?? '') ?>"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= esc($m['tanggal_lahir'] ?? '') ?>"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1.5">Alamat Pengiriman</label>
                <textarea name="alamat" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc($m['alamat'] ?? '') ?></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100 dark:border-forest-800">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Password Baru (opsional)</label>
                    <input type="password" name="password_baru" placeholder="Kosongkan jika tidak diganti"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_konfirmasi"
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
