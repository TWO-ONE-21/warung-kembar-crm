<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$t      = $ticket ?? [];
$stBadge = match ($t['status'] ?? 'terbuka') {
    'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
    'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
    default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
};
?>
<div class="space-y-6">
    <div>
        <a href="<?= site_url($prefix . '/komplain') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Pusat Komplain</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Info Pelapor & Merge Lintas Saluran -->
        <div class="lg:col-span-4 space-y-5 text-xs">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-mono font-extrabold text-forest-700 dark:text-limebrand-400"><?= esc($t['nomor_tiket']) ?></span>
                    <span class="px-2.5 py-0.5 rounded-full font-bold uppercase <?= esc($stBadge) ?>"><?= esc($statuses[$t['status']] ?? $t['status']) ?></span>
                </div>
                <h2 class="text-base font-extrabold text-forest-900 dark:text-white"><?= esc($t['judul']) ?></h2>
                <p><strong>Saluran Asal:</strong> <?= esc($channels[$t['channel']] ?? $t['channel']) ?></p>
                <p><strong>Kategori:</strong> <?= esc($t['kategori_masalah']) ?> &middot; <strong>Prioritas:</strong> <?= esc(strtoupper((string) $t['prioritas'])) ?></p>
                <hr class="border-slate-100 dark:border-forest-800">
                <p><strong>Pelapor:</strong> <?= esc($t['member_nama'] ?: $t['pelapor_nama']) ?></p>
                <p><strong>No. HP/WA:</strong> <?= esc($t['member_hp'] ?: ($t['pelapor_hp'] ?: '-')) ?></p>
                <p><strong>Email:</strong> <?= esc($t['member_email'] ?: ($t['pelapor_email'] ?: '-')) ?></p>
                <?php if (! empty($t['pelapor_sosmed'])): ?>
                    <p><strong>Sosial Media:</strong> <?= esc($t['pelapor_sosmed']) ?></p>
                <?php endif; ?>
                <?php if (! empty($t['member_id'])): ?>
                    <a href="<?= site_url($prefix . '/pelanggan/' . (int) $t['member_id']) ?>"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400 font-bold">
                        <i class="bi bi-person-check"></i> Buka Profil Pelanggan Terhubung
                    </a>
                <?php endif; ?>
                <?php if (! empty($t['pesanan_id']) && ! empty($t['kode_invoice'])): ?>
                    <p class="pt-1">
                        <strong>Invoice Terkait:</strong>
                        <a href="<?= site_url($prefix . '/transaksi/' . (int) $t['pesanan_id']) ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
                            <?= esc($t['kode_invoice']) ?>
                        </a> (<?= rupiah($t['order_total'] ?? 0) ?>)
                    </p>
                <?php endif; ?>
            </div>

            <?php if (empty($t['merged_into_id']) && ! empty($mergeCandidates)): ?>
                <form action="<?= site_url($prefix . '/komplain/merge/' . (int) $t['id']) ?>" method="post"
                      class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 shadow-sm">
                    <?= csrf_field() ?>
                    <h3 class="font-extrabold text-sm">Gabungkan Tiket Lintas Saluran</h3>
                    <p class="text-[11px] text-slate-500">Jika pelanggan yang sama juga melapor via IG/WA/Email pada tiket lain, gabungkan ke tiket utama agar tidak dobel.</p>
                    <select name="target_ticket_id" required class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="">-- Pilih Tiket Tujuan --</option>
                        <?php foreach ($mergeCandidates as $mc): ?>
                            <option value="<?= (int) $mc['id'] ?>"><?= esc($mc['nomor_tiket']) ?> &middot; <?= esc($mc['judul']) ?> (<?= esc($mc['channel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="w-full py-2 rounded-xl border border-forest-700 dark:border-limebrand-500 text-forest-800 dark:text-limebrand-400 font-bold">
                        Gabungkan ke Tiket Terpilih
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Thread & Balasan Staff -->
        <div class="lg:col-span-8 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-4 shadow-sm">
            <h3 class="font-extrabold text-base">Riwayat Penanganan &amp; Percakapan</h3>

            <div class="space-y-3">
                <?php foreach ($replies ?? [] as $r): ?>
                    <?php $isStaff = ($r['sender_type'] ?? '') === 'staff'; ?>
                    <div class="p-4 rounded-2xl text-xs <?= $isStaff ? 'bg-limebrand-500/15 border border-limebrand-500/30 ml-6' : 'bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-800 mr-6' ?>">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="font-extrabold text-slate-900 dark:text-white">
                                <?= esc($r['sender_name']) ?> <?= $isStaff ? '(Staff)' : '(Pelanggan)' ?>
                            </span>
                            <span class="text-[11px] text-slate-400"><?= esc(indo_date($r['created_at'], true)) ?></span>
                        </div>
                        <p class="text-slate-700 dark:text-emerald-100 leading-relaxed"><?= nl2br(esc($r['pesan'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <form action="<?= site_url($prefix . '/komplain/balas/' . (int) $t['id']) ?>" method="post" class="pt-4 border-t border-slate-100 dark:border-forest-800 space-y-3 text-xs">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block font-bold mb-1">Balasan untuk Pelanggan</label>
                        <textarea name="pesan" rows="3" required placeholder="Tulis solusi atau pembaruan penanganan komplain..."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Update Status</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                            <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                                <option value="<?= esc($sk) ?>" <?= ($t['status'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="w-full mt-3 py-2.5 px-4 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                            Kirim &amp; Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
