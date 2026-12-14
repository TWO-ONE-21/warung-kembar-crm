<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix       = $routePrefix ?? 'admin';
$m            = $member ?? [];
$r            = $rfm ?? [];
$katBadge     = kategori_pelanggan_badge((string) ($m['kategori_pelanggan'] ?? ($r['kategori_pelanggan'] ?? 'Baru')));
$pipeMeta     = pipeline_stage_meta((string) ($m['pipeline_stage'] ?? ($r['pipeline_stage'] ?? 'prospek')));
$interactions = $interactions ?? [];
$complaints   = $complaints ?? [];
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="<?= site_url($prefix . '/pelanggan') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">&larr; Kembali ke Data Pelanggan</a>
            <div class="flex flex-wrap items-center gap-2 mt-1">
                <h2 class="text-xl font-extrabold"><?= esc($m['nama'] ?? '-') ?> (@<?= esc($m['username'] ?? '-') ?>)</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?= esc($katBadge['bg']) ?>"><?= esc($katBadge['label']) ?></span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?= esc($pipeMeta['bg']) ?>">Pipeline: <?= esc($pipeMeta['label']) ?></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Kolom Kiri: Profil & Edit Pelanggan -->
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-2.5 text-xs">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-forest-800">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-limebrand-500 text-forest-900 font-extrabold"><?= esc($r['segment_label'] ?? '-') ?> (Skor <?= (int) ($r['rfm_total'] ?? 0) ?>/15)</span>
                    <span class="font-bold">Badge: <?= esc($r['tier']['label'] ?? 'Bronze') ?></span>
                </div>
                <p><strong>Email:</strong> <?= esc($m['email'] ?? '-') ?></p>
                <p><strong>No. WA:</strong> <?= esc($m['no_hp'] ?? '-') ?></p>
                <p><strong>Tanggal Lahir:</strong> <?= ! empty($m['tanggal_lahir']) ? esc(indo_date($m['tanggal_lahir'])) : '-' ?></p>
                <p><strong>Alamat:</strong> <?= esc($m['alamat'] ?? '-') ?></p>
                <p><strong>Poin Loyalitas:</strong> <?= number_format((int) ($m['poin'] ?? 0), 0, ',', '.') ?> pts</p>
                <p><strong>Limit Bon / Sisa Bon Aktif:</strong> <?= rupiah($m['limit_bon'] ?? 150000) ?> / <strong class="text-rose-600"><?= rupiah($r['sisa_bon'] ?? 0) ?></strong></p>
                <p><strong>Catatan Pipeline:</strong> <?= esc($m['pipeline_notes'] ?: '-') ?></p>
                <p class="text-slate-500 pt-1"><strong>Rekomendasi Tindakan:</strong> <?= esc($r['segment_action'] ?? '-') ?></p>
            </div>

            <!-- Edit Data Lengkap Pelanggan -->
            <form action="<?= site_url($prefix . '/pelanggan/update/' . (int) $m['id']) ?>" method="post"
                  class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
                <?= csrf_field() ?>
                <h3 class="font-extrabold text-sm">Edit Data, Kategori &amp; Pipeline Pelanggan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= esc($m['nama'] ?? '') ?>" required class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Email</label>
                        <input type="email" name="email" value="<?= esc($m['email'] ?? '') ?>" required class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">No. WhatsApp</label>
                        <input type="text" name="no_hp" value="<?= esc($m['no_hp'] ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?= esc($m['tanggal_lahir'] ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Kategori Pelanggan</label>
                        <select name="kategori_pelanggan" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                            <?php $curKat = (string) ($m['kategori_pelanggan'] ?? 'Baru'); ?>
                            <option value="Baru" <?= $curKat === 'Baru' ? 'selected' : '' ?>>Baru</option>
                            <option value="Loyal" <?= $curKat === 'Loyal' ? 'selected' : '' ?>>Loyal</option>
                            <option value="VIP" <?= $curKat === 'VIP' ? 'selected' : '' ?>>VIP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Sales Pipeline</label>
                        <select name="pipeline_stage" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                            <?php $curPipe = (string) ($m['pipeline_stage'] ?? 'prospek'); ?>
                            <option value="prospek" <?= $curPipe === 'prospek' ? 'selected' : '' ?>>Prospek</option>
                            <option value="negosiasi" <?= $curPipe === 'negosiasi' ? 'selected' : '' ?>>Negosiasi</option>
                            <option value="deal" <?= $curPipe === 'deal' ? 'selected' : '' ?>>Deal</option>
                            <option value="loyal" <?= $curPipe === 'loyal' ? 'selected' : '' ?>>Loyal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Limit Bon (Rp)</label>
                        <input type="number" name="limit_bon" value="<?= (int) ($m['limit_bon'] ?? 150000) ?>" min="0" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Reset Password (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tetap" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                </div>
                <div>
                    <label class="block font-bold mb-1">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc($m['alamat'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block font-bold mb-1">Catatan Pipeline</label>
                    <input type="text" name="pipeline_notes" value="<?= esc($m['pipeline_notes'] ?? '') ?>" placeholder="Mis. Tertarik paket sembako mingguan" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Perubahan</button>
            </form>

            <!-- Catat Interaksi Langsung -->
            <form action="<?= site_url($prefix . '/interaksi/simpan') ?>" method="post"
                  class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
                <?= csrf_field() ?>
                <input type="hidden" name="member_id" value="<?= (int) $m['id'] ?>">
                <input type="hidden" name="redirect_to" value="<?= esc(site_url($prefix . '/pelanggan/' . (int) $m['id'])) ?>">
                <h3 class="font-extrabold text-sm">Catat Interaksi / Janji / Follow-Up Baru</h3>
                <div class="grid grid-cols-2 gap-2.5">
                    <select name="channel" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="whatsapp">WhatsApp</option>
                        <option value="warung">Langsung di Warung</option>
                        <option value="instagram">Instagram</option>
                        <option value="email">Email</option>
                        <option value="web">Website / Live Chat</option>
                        <option value="telepon">Telepon</option>
                    </select>
                    <select name="interaction_type" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="chat">Chat / Konsultasi</option>
                        <option value="janji">Janji / Pesanan Khusus</option>
                        <option value="follow_up">Follow-Up Penjualan</option>
                        <option value="penawaran">Penawaran Promo</option>
                        <option value="pembayaran">Konfirmasi Bon</option>
                        <option value="komplain">Komplain / Keluhan</option>
                    </select>
                </div>
                <textarea name="ringkasan" rows="2" required placeholder="Isi percakapan, permintaan, atau janji pelanggan..." class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <input type="text" name="hasil_komitmen" placeholder="Tindak lanjut / komitmen warung" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <select name="status_tindak_lanjut" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="perlu_tindak_lanjut">Perlu Tindak Lanjut</option>
                        <option value="dalam_proses">Dalam Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold">Simpan Jejak Komunikasi</button>
            </form>
        </div>

        <!-- Kolom Kanan: Riwayat Interaksi, Pesanan, Komplain & Bon -->
        <div class="lg:col-span-7 space-y-5">
            <!-- Jejak Komunikasi Pelanggan -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Jejak Komunikasi &amp; Interaksi Pelanggan (<?= count($interactions) ?>)</h3>
                <?php if (empty($interactions)): ?>
                    <p class="text-xs text-slate-400">Belum ada catatan interaksi untuk pelanggan ini.</p>
                <?php else: ?>
                    <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                        <?php foreach ($interactions as $ix): ?>
                            <div class="py-3 space-y-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-bold text-forest-800 dark:text-limebrand-400 uppercase"><?= esc($ix['channel']) ?> &middot; <?= esc($ix['interaction_type']) ?></span>
                                    <span class="text-[11px] text-slate-400"><?= esc(indo_date($ix['created_at'], true)) ?> oleh <?= esc($ix['staff_nama'] ?: 'Tim Warung') ?></span>
                                </div>
                                <p class="text-slate-700 dark:text-emerald-100"><?= esc($ix['ringkasan']) ?></p>
                                <?php if (! empty($ix['hasil_komitmen'])): ?>
                                    <p class="text-[11px] text-slate-500"><strong>Komitmen:</strong> <?= esc($ix['hasil_komitmen']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Riwayat Pesanan -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Riwayat Pembelian / Pesanan (<?= count($orders ?? []) ?>)</h3>
                <?php if (empty($orders)): ?>
                    <p class="text-xs text-slate-400">Belum ada riwayat pesanan.</p>
                <?php else: ?>
                    <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                        <?php foreach (($orders ?? []) as $o): ?>
                            <?php $buktiUrl = ! empty($o['bukti_bayar']) ? base_url($o['bukti_bayar']) : ''; ?>
                            <div class="py-2.5 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <a href="<?= site_url($prefix . '/transaksi/' . (int) $o['id']) ?>" class="font-extrabold text-forest-700 dark:text-limebrand-400 hover:underline"><?= esc($o['kode_invoice']) ?></a>
                                    <p class="text-[11px] text-slate-400"><?= esc(indo_date($o['created_at'], true)) ?> &middot; <?= esc($o['status']) ?></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <?php if ($buktiUrl): ?>
                                        <button type="button" @click="openLightbox('Bukti Bayar <?= esc($m['nama'], 'js') ?>', '<?= esc($o['kode_invoice'], 'js') ?>', '<?= esc($buktiUrl, 'js') ?>')"
                                                class="px-2.5 py-1 rounded-lg bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400 font-bold">
                                            Lihat Bukti
                                        </button>
                                    <?php endif; ?>
                                    <strong class="text-sm"><?= rupiah($o['total']) ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($prefix !== 'cs'): ?>
            <!-- Riwayat Bon -->
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3">
                <h3 class="font-extrabold text-sm">Riwayat Buku Hutang (Bon)</h3>
                <?php if (empty($bonList)): ?>
                    <p class="text-xs text-slate-400">Tidak ada catatan bon untuk pelanggan ini.</p>
                <?php else: ?>
                    <div class="divide-y divide-slate-100 dark:divide-forest-800 text-xs">
                        <?php foreach ($bonList as $b): ?>
                            <?php $hb = status_hutang_badge($b); ?>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <a href="<?= site_url($prefix . '/hutang/' . (int) $b['id']) ?>" class="font-bold hover:underline"><?= esc($b['kode_bon']) ?></a>
                                    <p class="text-[11px] text-slate-400">Tempo <?= esc(indo_date($b['jatuh_tempo'])) ?> &middot; <?= esc($hb['label']) ?></p>
                                </div>
                                <strong class="<?= $b['status'] === 'lunas' ? 'text-emerald-600' : 'text-rose-600' ?>">
                                    Sisa <?= rupiah($b['sisa_hutang']) ?>
                                </strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
