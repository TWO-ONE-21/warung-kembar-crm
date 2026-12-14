<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix        = $routePrefix ?? 'admin';
$segmentLabels = $segmentLabels ?? \App\Models\KuponModel::SEGMENT_LABELS;
?>
<div class="space-y-6" x-data="{
    showForm: false,
    editId: null,
    formAction: '<?= site_url($prefix . '/promo/simpan') ?>',
    kode: '',
    judul: '',
    deskripsi: '',
    jenis: 'persen',
    nilai: 10,
    maks_diskon: 15000,
    min_belanja: 30000,
    kuota: 100,
    target_segment: 'all',
    mulai_tanggal: '<?= date('Y-m-d') ?>',
    sampai_tanggal: '<?= date('Y-m-d', strtotime('+30 days')) ?>',
    aktif: 'Y',
    openAdd() {
        this.editId = null;
        this.formAction = '<?= site_url($prefix . '/promo/simpan') ?>';
        this.kode = ''; this.judul = ''; this.deskripsi = '';
        this.jenis = 'persen'; this.nilai = 10; this.maks_diskon = 15000;
        this.min_belanja = 30000; this.kuota = 100; this.target_segment = 'all';
        this.aktif = 'Y';
        this.showForm = true;
    },
    openEdit(k) {
        this.editId = k.id;
        this.formAction = '<?= site_url($prefix . '/promo/update/') ?>' + k.id;
        this.kode = k.kode; this.judul = k.judul; this.deskripsi = k.deskripsi || '';
        this.jenis = k.jenis; this.nilai = k.nilai; this.maks_diskon = k.maks_diskon || 0;
        this.min_belanja = k.min_belanja || 0; this.kuota = k.kuota || 0;
        this.target_segment = k.target_segment || 'all';
        this.mulai_tanggal = k.mulai_tanggal || ''; this.sampai_tanggal = k.sampai_tanggal || '';
        this.aktif = k.aktif || 'Y';
        this.showForm = true;
    }
}">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold">Manajemen Voucher &amp; Promo Pelanggan</h2>
            <p class="text-xs text-slate-500">Buat kupon untuk semua pelanggan, pembeli langsung di kasir, atau segmen pelanggan tertentu.</p>
        </div>
        <button type="button" @click="openAdd()" class="px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow">
            <i class="bi bi-plus-circle-fill mr-1"></i> Tambah Voucher Baru
        </button>
    </div>

    <form x-show="showForm" x-cloak :action="formAction" method="post"
          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs shadow-sm">
        <?= csrf_field() ?>
        <h3 class="font-extrabold text-sm" x-text="editId ? 'Edit Voucher Promo' : 'Buat Voucher Promo Baru'"></h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="kode" x-model="kode" required placeholder="KODE VOUCHER *" class="px-3 py-2 rounded-xl uppercase font-bold bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="judul" x-model="judul" required placeholder="Judul Promo *" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <select name="target_segment" x-model="target_segment" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <?php foreach ($segmentLabels as $sk => $sl): ?>
                    <option value="<?= esc($sk) ?>"><?= esc($sl) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="jenis" x-model="jenis" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="persen">Diskon Persen (%)</option>
                <option value="nominal">Potongan Nominal (Rp)</option>
            </select>
            <input type="number" name="nilai" x-model="nilai" min="1" required placeholder="Nilai Diskon" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="number" name="maks_diskon" x-model="maks_diskon" min="0" placeholder="Maks Diskon (Rp)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="number" name="min_belanja" x-model="min_belanja" min="0" placeholder="Min Belanja (Rp)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="number" name="kuota" x-model="kuota" min="0" placeholder="Kuota (0 = bebas)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <select name="aktif" x-model="aktif" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="Y">Aktif</option>
                <option value="N">Nonaktif</option>
            </select>
            <input type="date" name="mulai_tanggal" x-model="mulai_tanggal" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="date" name="sampai_tanggal" x-model="sampai_tanggal" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="deskripsi" x-model="deskripsi" placeholder="Deskripsi singkat promo" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Voucher</button>
            <button type="button" @click="showForm = false" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-forest-700 font-bold">Batal</button>
        </div>
    </form>

    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode &amp; Judul</th>
                        <th class="px-4 py-3 text-left">Target Segmen</th>
                        <th class="px-4 py-3 text-left">Potongan</th>
                        <th class="px-4 py-3 text-right">Terpakai</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach (($promotions ?? []) as $pr): ?>
                        <tr>
                            <td class="px-4 py-3 min-w-[200px]">
                                <code class="font-extrabold text-sm text-forest-900 dark:text-limebrand-400"><?= esc($pr['kode']) ?></code>
                                <p class="text-[11px] text-slate-500"><?= esc($pr['judul']) ?></p>
                            </td>
                            <td class="px-4 py-3 font-semibold whitespace-nowrap"><?= esc($segmentLabels[$pr['target_segment']] ?? $pr['target_segment']) ?></td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?= $pr['jenis'] === 'persen' ? (int) $pr['nilai'] . '%' : rupiah($pr['nilai']) ?>
                                <p class="text-[11px] text-slate-400">Min <?= rupiah($pr['min_belanja']) ?></p>
                            </td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap"><?= (int) $pr['terpakai'] ?> / <?= (int) $pr['kuota'] ?: '∞' ?></td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <form action="<?= site_url($prefix . '/promo/toggle/' . (int) $pr['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold <?= ($pr['aktif'] ?? 'Y') === 'Y' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-slate-200 text-slate-600 dark:bg-forest-800 dark:text-slate-300' ?>">
                                        <?= ($pr['aktif'] ?? 'Y') === 'Y' ? 'Aktif' : 'Nonaktif' ?>
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-3">
                                    <button type="button"
                                            data-item="<?= esc(json_encode($pr), 'attr') ?>"
                                            @click="openEdit(JSON.parse($el.dataset.item))"
                                            class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Edit</button>
                                    <form action="<?= site_url($prefix . '/promo/hapus/' . (int) $pr['id']) ?>" method="post" class="inline" onsubmit="return confirm('Hapus voucher ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="font-bold text-rose-600 dark:text-rose-400 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
