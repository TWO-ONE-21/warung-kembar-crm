<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$t       = $ticket ?? [];
$stColor = match ($t['status'] ?? 'terbuka') {
    'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
    'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
    default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
};
?>
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="<?= site_url('komplain') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Daftar Komplain</a>
    </div>

    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 shadow-xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="font-mono text-xs font-bold text-forest-700 dark:text-limebrand-400"><?= esc($t['nomor_tiket']) ?></span>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?= esc($stColor) ?>"><?= esc($t['status']) ?></span>
        </div>
        <h1 class="text-xl font-extrabold text-forest-900 dark:text-white"><?= esc($t['judul']) ?></h1>
        <p class="text-xs text-slate-500 dark:text-emerald-300/70">
            Kategori: <strong><?= esc($t['kategori_masalah']) ?></strong> &middot; Saluran: <strong><?= esc(strtoupper((string) $t['channel'])) ?></strong>
            <?= ! empty($t['kode_invoice']) ? ' &middot; Invoice: <strong>' . esc($t['kode_invoice']) . '</strong>' : '' ?>
        </p>
    </div>

    <!-- Thread Balasan -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-4">
        <h2 class="text-sm font-extrabold">Riwayat Percakapan</h2>
        <div class="space-y-3">
            <?php foreach ($replies ?? [] as $r): ?>
                <?php $isStaff = ($r['sender_type'] ?? '') === 'staff'; ?>
                <div class="p-4 rounded-2xl text-xs <?= $isStaff ? 'bg-limebrand-500/15 border border-limebrand-500/30 ml-4' : 'bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-800 mr-4' ?>">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="font-extrabold <?= $isStaff ? 'text-forest-900 dark:text-limebrand-400' : 'text-slate-900 dark:text-white' ?>">
                            <?= esc($r['sender_name']) ?> <?= $isStaff ? '(Tim Warung Kembar)' : '(Anda)' ?>
                        </span>
                        <span class="text-[11px] text-slate-400"><?= esc(indo_date($r['created_at'], true)) ?></span>
                    </div>
                    <p class="text-slate-700 dark:text-emerald-100 leading-relaxed"><?= nl2br(esc($r['pesan'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <form action="<?= site_url('komplain/balas/' . (int) $t['id']) ?>" method="post" class="pt-4 border-t border-slate-100 dark:border-forest-800 space-y-3 text-xs">
            <?= csrf_field() ?>
            <label class="block font-bold">Kirim Pesan / Konfirmasi Lanjutan</label>
            <textarea name="pesan" rows="3" required placeholder="Tulis balasan Anda untuk tim CS Warung Kembar..."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                Kirim Balasan
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
