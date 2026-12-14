<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix  = $routePrefix ?? 'admin';
$sum     = $summary ?? [];
$members = $members ?? [];
?>
<script>
function hutangPage() {
    return {
        showAdd: false,
        memberId: '',
        nama: '',
        noHp: '',
        membersMap: <?= json_encode(array_column($members, null, 'id'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        onMemberPick() {
            const m = this.membersMap[this.memberId];
            if (m) {
                this.nama = m.nama;
                this.noHp = m.no_hp || '';
            }
        }
    };
}
</script>
<div class="space-y-6" x-data="hutangPage()">
    <!-- Summary Cards Buku Hutang -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Total Piutang Tertahan</p>
            <p class="text-xl font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= rupiah($sum['total_sisa_hutang'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-400">Bon Aktif</p>
            <p class="text-2xl font-extrabold text-forest-900 dark:text-white mt-1"><?= (int) ($sum['jumlah_aktif'] ?? 0) ?> catatan</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-rose-200 dark:border-rose-900/60 p-4">
            <p class="text-[11px] font-bold uppercase text-rose-500">Lewat Jatuh Tempo</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1"><?= (int) ($sum['jumlah_overdue'] ?? 0) ?> bon</p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-amber-200 dark:border-amber-900/60 p-4">
            <p class="text-[11px] font-bold uppercase text-amber-600">Jatuh Tempo &le; 3 Hari</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1"><?= (int) ($sum['jumlah_jatuh_tempo'] ?? 0) ?> bon</p>
        </div>
    </div>

    <!-- Filter & Tombol Tambah Bon -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="get" class="flex flex-wrap items-center gap-2 text-xs">
            <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari kode bon / nama..."
                   class="px-3.5 py-2 rounded-xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700">
            <select name="status" class="px-3.5 py-2 rounded-xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700">
                <option value="semua" <?= ($status ?? 'semua') === 'semua' ? 'selected' : '' ?>>Semua Status</option>
                <option value="aktif" <?= ($status ?? '') === 'aktif' ? 'selected' : '' ?>>Semua Belum Lunas</option>
                <option value="overdue" <?= ($status ?? '') === 'overdue' ? 'selected' : '' ?>>Lewat Jatuh Tempo (Overdue)</option>
                <option value="jatuh_tempo" <?= ($status ?? '') === 'jatuh_tempo' ? 'selected' : '' ?>>Jatuh Tempo &le; 3 Hari</option>
                <option value="dicicil" <?= ($status ?? '') === 'dicicil' ? 'selected' : '' ?>>Sedang Dicicil</option>
                <option value="lunas" <?= ($status ?? '') === 'lunas' ? 'selected' : '' ?>>Lunas</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Filter</button>
        </form>

        <button type="button" @click="showAdd = !showAdd"
                class="px-4 py-2.5 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 text-xs font-extrabold shadow">
            <i class="bi bi-plus-circle-fill mr-1"></i> Catat Bon Pelanggan Baru
        </button>
    </div>

    <!-- Form Tambah Bon Manual -->
    <form x-show="showAdd" x-cloak x-transition action="<?= site_url($prefix . '/hutang/simpan') ?>" method="post"
          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 text-xs shadow-sm">
        <?= csrf_field() ?>
        <h3 class="font-extrabold text-sm">Tambah Catatan Buku Hutang (Bon)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block font-bold mb-1">Member Terdaftar (opsional)</label>
                <select name="member_id" x-model="memberId" @change="onMemberPick()"
                        class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">— Pelanggan Non-Member / Tetangga —</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (@<?= esc($m['username']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Nama Pelanggan *</label>
                <input type="text" name="nama_pelanggan" x-model="nama" required placeholder="Nama tetangga / pembeli"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">No. WhatsApp</label>
                <input type="text" name="no_hp" x-model="noHp" placeholder="08xxxxxxxxxx"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Total Nominal Hutang (Rp) *</label>
                <input type="number" name="total_hutang" min="1000" required placeholder="50000"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Tanggal Berutang</label>
                <input type="date" name="tanggal_hutang" value="<?= date('Y-m-d') ?>"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Tanggal Jatuh Tempo *</label>
                <input type="date" name="jatuh_tempo" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block font-bold mb-1">Rincian Barang yang Diambil *</label>
                <input type="text" name="rincian_barang" required placeholder="Contoh: Beras 5Kg (1), Minyak 1L (1)"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Catatan Tambahan</label>
                <input type="text" name="catatan" placeholder="Catatan kesepakatan pembayaran..."
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
            Simpan Catatan Bon
        </button>
    </form>

    <!-- Tabel Buku Hutang -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode Bon</th>
                        <th class="px-4 py-3 text-left">Pelanggan &amp; Rincian</th>
                        <th class="px-4 py-3 text-right">Total Bon</th>
                        <th class="px-4 py-3 text-right">Sisa Tagihan</th>
                        <th class="px-4 py-3 text-left">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($bonList)): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada data buku hutang.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bonList as $b): ?>
                            <?php
                            $hb    = status_hutang_badge($b);
                            $waMsg = 'Halo ' . $b['nama_pelanggan'] . ', pengingat ramah dari ' . ($profilToko['nama_toko'] ?? 'Warung Kembar')
                                   . ' untuk bon ' . $b['kode_bon'] . ' sebesar ' . rupiah($b['sisa_hutang'])
                                   . ' (jatuh tempo ' . indo_date($b['jatuh_tempo']) . '). Terima kasih.';
                            $waUrl = wa_link($b['no_hp'] ?? '', $waMsg);
                            $badgeClass = $hb['tone'] === 'success'
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300'
                                : ($hb['tone'] === 'danger'
                                    ? 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300'
                                    : ($hb['tone'] === 'warning'
                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300'
                                        : 'bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200'));
                            ?>
                            <tr class="hover:bg-forest-50/50 dark:hover:bg-forest-800/40">
                                <td class="px-4 py-3 font-extrabold whitespace-nowrap"><?= esc($b['kode_bon']) ?></td>
                                <td class="px-4 py-3 min-w-[200px]">
                                    <p class="font-bold"><?= esc($b['nama_pelanggan']) ?></p>
                                    <p class="text-[11px] text-slate-500 line-clamp-1"><?= esc($b['rincian_barang']) ?></p>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap"><?= rupiah($b['total_hutang']) ?></td>
                                <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap text-rose-600 dark:text-rose-400"><?= rupiah($b['sisa_hutang']) ?></td>
                                <td class="px-4 py-3 whitespace-nowrap <?= $hb['overdue'] ? 'text-rose-600 dark:text-rose-400 font-bold' : '' ?>"><?= esc(indo_date($b['jatuh_tempo'])) ?></td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold <?= $badgeClass ?>">
                                        <?= esc($hb['label']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <?php if ($b['status'] !== 'lunas' && $waUrl !== '#'): ?>
                                            <a href="<?= esc($waUrl) ?>" target="_blank" title="Ingatkan via WhatsApp"
                                               class="w-8 h-8 rounded-lg inline-flex items-center justify-center bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/25 transition">
                                                <i class="bi bi-whatsapp"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= site_url($prefix . '/hutang/' . (int) $b['id']) ?>"
                                           class="inline-flex items-center whitespace-nowrap px-3.5 py-1.5 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold hover:opacity-90 transition">
                                            <?= $b['status'] === 'lunas' ? 'Detail' : 'Bayar / Cicil' ?>
                                        </a>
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
