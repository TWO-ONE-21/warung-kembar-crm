<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$items       = $items ?? [];
$subtotal    = (int) ($subtotal ?? 0);
$diskon      = (int) ($diskon ?? 0);
$kuponAktif  = $kuponAktif ?? null;
$member      = $memberData ?? null;
$poinMember  = (int) ($member['poin'] ?? 0);
$nilaiPoin   = \App\Models\PesananModel::NILAI_POIN;
$bankOptions = $bankOptions ?? [];
$kurirOpts   = $kurirOptions ?? [];
$sisaLimit   = (int) ($sisaLimitBon ?? 0);
$limitBon    = (int) ($limitBon ?? 150000);
$sisaAktif   = (int) ($sisaAktifBon ?? 0);
?>
<script>
function checkoutPage() {
    return {
        pemenuhan: '<?= old('metode_pemenuhan', 'pickup') === 'antar' ? 'antar' : 'pickup' ?>',
        kurirKey: '<?= esc(old('kurir_key', array_key_first($kurirOpts) ?: 'tetangga')) ?>',
        kurirOngkir: <?= json_encode(array_map(static fn ($v) => (int) $v['ongkir'], $kurirOpts)) ?>,
        pembayaran: '<?= esc(old('pembayaran', 'transfer')) ?>',
        bankTujuan: '<?= esc(old('bank_tujuan', array_key_first($bankOptions) ?: 'bri')) ?>',
        banks: <?= json_encode($bankOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        subtotal: <?= $subtotal ?>,
        diskon: <?= $diskon ?>,
        kodeKupon: '<?= esc($kuponAktif['kode'] ?? '') ?>',
        kuponMsg: '',
        kuponValid: <?= $kuponAktif ? 'true' : 'false' ?>,
        pakaiPoin: false,
        poinMember: <?= $poinMember ?>,
        nilaiPoin: <?= $nilaiPoin ?>,
        sisaLimitBon: <?= $sisaLimit ?>,
        get ongkir() {
            return this.pemenuhan === 'antar' ? (this.kurirOngkir[this.kurirKey] || 0) : 0;
        },
        get potonganPoin() {
            if (!this.pakaiPoin || this.poinMember <= 0) return 0;
            const sisa = Math.max(0, this.subtotal - this.diskon);
            const maxPoin = Math.floor(sisa / this.nilaiPoin);
            return Math.min(this.poinMember, maxPoin) * this.nilaiPoin;
        },
        get grandTotal() {
            return Math.max(0, this.subtotal - this.diskon - this.potonganPoin) + this.ongkir;
        },
        get selectedBank() {
            return this.banks[this.bankTujuan] || Object.values(this.banks)[0] || { bank: 'Bank', nomor: 'xyz', atas_nama: 'xyz' };
        },
        async cekPromo(kodeOverride = null) {
            const kode = (kodeOverride !== null ? kodeOverride : this.kodeKupon).trim().toUpperCase();
            this.kodeKupon = kode;
            try {
                const fd = new FormData();
                fd.append('kupon', kode);
                fd.append('<?= csrf_token() ?>', this.getCsrfToken());
                const res = await fetch('<?= site_url('checkout/cek-promo') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: fd
                });
                const data = await res.json();
                if (data.csrf_hash) this.syncCsrf(data.csrf_hash);
                this.kuponValid = !!data.valid;
                this.diskon = Number(data.diskon || 0);
                this.kuponMsg = data.message || '';
                if (!data.valid && kode !== '') {
                    this.showToast(data.message || 'Voucher tidak valid.', 'error');
                } else if (data.valid) {
                    this.showToast(data.message || 'Voucher diterapkan!');
                }
            } catch (e) {
                this.showToast('Gagal memeriksa kode voucher.', 'error');
            }
        }
    };
}
</script>
<div class="space-y-6" x-data="checkoutPage()">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-forest-900 dark:text-white">Keranjang &amp; Checkout</h1>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Atur jumlah belanja, gunakan voucher member, pilih metode bayar &amp; pengiriman.</p>
        </div>
        <a href="<?= site_url('/') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
            &larr; Tambah Produk Lain
        </a>
    </div>

    <?php if (empty($items)): ?>
        <div class="rounded-3xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-12 text-center space-y-3">
            <i class="bi bi-cart-x text-5xl text-slate-300 dark:text-forest-700"></i>
            <h2 class="text-lg font-extrabold">Keranjang Anda Masih Kosong</h2>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Silakan pilih sembako, jajanan pasar, atau snack favorit di katalog Warung Kembar.</p>
            <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
                <i class="bi bi-shop"></i> Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Kolom Kiri: Daftar Item & Form Checkout -->
            <div class="lg:col-span-7 space-y-5">
                <!-- Daftar Item Keranjang -->
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
                    <div class="px-5 py-3.5 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
                        <h2 class="font-extrabold text-sm">Item Belanja (<?= count($items) ?> produk)</h2>
                        <form action="<?= site_url('keranjang/kosongkan') ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Kosongkan</button>
                        </form>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-forest-800">
                        <?php foreach ($items as $item): ?>
                            <div class="p-4 flex items-center gap-4">
                                <img src="<?= esc($item['gambar']) ?>" alt="<?= esc($item['nmproduk']) ?>"
                                     class="w-16 h-16 rounded-xl object-cover bg-forest-50 dark:bg-forest-950 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-sm truncate"><?= esc($item['nmproduk']) ?></p>
                                    <p class="text-xs text-forest-700 dark:text-limebrand-400 font-semibold">
                                        <?= rupiah($item['harga']) ?> / <?= esc($item['satuan'] ?? 'pcs') ?>
                                    </p>
                                    <div class="flex items-center gap-2 mt-2">
                                        <form action="<?= site_url('keranjang/ubah/' . (int) $item['id']) ?>" method="post" class="inline-flex items-center gap-1.5">
                                            <?= csrf_field() ?>
                                            <button type="submit" name="qty" value="<?= (int) $item['qty'] - 1 ?>"
                                                    class="w-7 h-7 rounded-lg border border-slate-200 dark:border-forest-700 text-xs font-bold hover:bg-forest-50 dark:hover:bg-forest-800">-</button>
                                            <span class="w-6 text-center text-xs font-extrabold"><?= (int) $item['qty'] ?></span>
                                            <button type="submit" name="qty" value="<?= (int) $item['qty'] + 1 ?>"
                                                    class="w-7 h-7 rounded-lg border border-slate-200 dark:border-forest-700 text-xs font-bold hover:bg-forest-50 dark:hover:bg-forest-800">+</button>
                                        </form>
                                        <form action="<?= site_url('keranjang/hapus/' . (int) $item['id']) ?>" method="post" class="ml-2">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="text-xs text-rose-500 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="text-right font-extrabold text-sm">
                                    <?= rupiah((int) $item['harga'] * (int) $item['qty']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Form Checkout (Hanya aktif penuh jika Member login) -->
                <?php if (empty($memberLoggedIn)): ?>
                    <div class="rounded-2xl bg-forest-900 text-white p-6 space-y-3 shadow-lg">
                        <p class="text-xs font-bold uppercase tracking-wider text-limebrand-400">Langkah Terakhir Sebelum Checkout</p>
                        <h3 class="text-lg font-extrabold">Login atau Daftar Member untuk Membuat Pesanan</h3>
                        <p class="text-xs text-emerald-100/85">Keranjang belanja Anda aman tersimpan otomatis dan langsung muncul kembali setelah login.</p>
                        <div class="flex flex-wrap gap-3 pt-1">
                            <a href="<?= site_url('member/login') ?>" class="px-5 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold text-xs">Login Member</a>
                            <a href="<?= site_url('member/daftar') ?>" class="px-5 py-2.5 rounded-xl bg-white/10 border border-white/20 text-white font-bold text-xs">Daftar Member Baru (+10 Poin)</a>
                        </div>
                    </div>
                <?php else: ?>
                    <form id="checkoutForm" action="<?= site_url('pesanan/buat') ?>" method="post" enctype="multipart/form-data"
                          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 sm:p-6 space-y-5 shadow-xs">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kode_kupon" :value="kuponValid ? kodeKupon : ''">

                        <h2 class="font-extrabold text-base text-forest-900 dark:text-white border-b border-slate-100 dark:border-forest-800 pb-3">
                            1. Pengambilan / Pengiriman
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label @click="pemenuhan = 'pickup'"
                                   class="cursor-pointer rounded-2xl border p-4 transition flex items-start gap-3"
                                   :class="pemenuhan === 'pickup' ? 'border-forest-900 dark:border-limebrand-500 bg-limebrand-500/10' : 'border-slate-200 dark:border-forest-700'">
                                <input type="radio" name="metode_pemenuhan" value="pickup" x-model="pemenuhan" class="mt-1">
                                <div class="text-xs">
                                    <p class="font-extrabold text-sm">Ambil di Warung (Pickup)</p>
                                    <p class="text-slate-500 dark:text-emerald-200/75 mt-0.5">Gratis ongkir, ambil langsung saat siap.</p>
                                </div>
                            </label>
                            <label @click="pemenuhan = 'antar'"
                                   class="cursor-pointer rounded-2xl border p-4 transition flex items-start gap-3"
                                   :class="pemenuhan === 'antar' ? 'border-forest-900 dark:border-limebrand-500 bg-limebrand-500/10' : 'border-slate-200 dark:border-forest-700'">
                                <input type="radio" name="metode_pemenuhan" value="antar" x-model="pemenuhan" class="mt-1">
                                <div class="text-xs">
                                    <p class="font-extrabold text-sm">Antar Kurir Lokal</p>
                                    <p class="text-slate-500 dark:text-emerald-200/75 mt-0.5">Diantar langsung ke alamat sekitar warung.</p>
                                </div>
                            </label>
                        </div>

                        <div x-show="pemenuhan === 'antar'" x-cloak class="space-y-3 rounded-2xl bg-forest-50 dark:bg-forest-950 p-4 border border-slate-200 dark:border-forest-800">
                            <div>
                                <label class="block text-xs font-bold mb-1.5">Pilih Layanan Kurir Lokal</label>
                                <select name="kurir_key" x-model="kurirKey"
                                        class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700">
                                    <?php foreach ($kurirOpts as $key => $info): ?>
                                        <option value="<?= esc($key) ?>"><?= esc($info['label']) ?> — <?= rupiah($info['ongkir']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold mb-1.5">Alamat Lengkap Pengiriman</label>
                                <textarea name="alamat" rows="2" placeholder="Tulis gang, nomor rumah, atau patokan..."
                                          class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700"><?= esc(old('alamat', $member['alamat'] ?? '')) ?></textarea>
                            </div>
                        </div>

                        <h2 class="font-extrabold text-base text-forest-900 dark:text-white border-b border-slate-100 dark:border-forest-800 pb-3 pt-2">
                            2. Metode Pembayaran
                        </h2>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                            <?php foreach ([
                                ['transfer', 'bi-bank', 'Transfer Bank'],
                                ['qris', 'bi-qr-code-scan', 'QRIS Statis'],
                                ['cod', 'bi-cash-coin', 'COD / Tunai'],
                                ['bon', 'bi-journal-bookmark-fill', 'Bon Member'],
                            ] as [$val, $icon, $lbl]): ?>
                                <label @click="pembayaran = '<?= $val ?>'"
                                       class="cursor-pointer rounded-2xl border p-3 text-center transition space-y-1"
                                       :class="pembayaran === '<?= $val ?>' ? 'border-forest-900 dark:border-limebrand-500 bg-limebrand-500/15 font-extrabold' : 'border-slate-200 dark:border-forest-700 font-semibold'">
                                    <input type="radio" name="pembayaran" value="<?= $val ?>" x-model="pembayaran" class="sr-only">
                                    <i class="bi <?= $icon ?> text-lg block"></i>
                                    <span><?= $lbl ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <!-- Panel Transfer Bank (Salin Rekening + Upload Bukti) -->
                        <div x-show="pembayaran === 'transfer'" x-cloak class="rounded-2xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-800 p-4 space-y-3 text-xs">
                            <div>
                                <label class="block font-bold mb-1.5">Pilih Bank Tujuan Warung Kembar</label>
                                <select name="bank_tujuan" x-model="bankTujuan"
                                        class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700">
                                    <?php foreach ($bankOptions as $kode => $b): ?>
                                        <option value="<?= esc($kode) ?>">
                                            <?= esc($b['bank']) ?><?= is_toko_field_filled($b['nomor'] ?? '') ? ' — ' . esc($b['nomor']) . (is_toko_field_filled($b['atas_nama'] ?? '') ? ' (a.n. ' . esc($b['atas_nama']) . ')' : '') : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="rounded-xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 p-3.5 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-bold text-sm" x-text="selectedBank.bank"></p>
                                    <p class="text-base font-extrabold tracking-wider text-forest-900 dark:text-limebrand-400"
                                       x-text="selectedBank.nomor && selectedBank.nomor.toLowerCase() !== 'xyz' ? selectedBank.nomor : '-'"></p>
                                    <p class="text-[11px] text-slate-500"
                                       x-show="selectedBank.atas_nama && selectedBank.atas_nama.toLowerCase() !== 'xyz'">
                                        a.n. <span x-text="selectedBank.atas_nama"></span>
                                    </p>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button"
                                            x-show="selectedBank.nomor && selectedBank.nomor.toLowerCase() !== 'xyz'"
                                            @click="copyText(selectedBank.nomor, 'No. Rekening disalin')"
                                            class="px-3 py-1.5 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-bold">
                                        <i class="bi bi-clipboard"></i> Salin Rekening
                                    </button>
                                    <button type="button" @click="copyText(String(grandTotal), 'Nominal disalin')"
                                            class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-forest-700 font-bold">
                                        Salin Nominal
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Panel QRIS Statis -->
                        <div x-show="pembayaran === 'qris'" x-cloak class="rounded-2xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-800 p-4 text-center space-y-2 text-xs">
                            <p class="font-extrabold text-sm">Scan QRIS Statis <?= esc($profilToko['nama_toko'] ?? 'Warung Kembar') ?></p>
                            <img src="<?= esc(qris_toko_url($profilToko)) ?>" alt="QRIS Statis Warung Kembar"
                                 class="w-56 mx-auto rounded-2xl border border-slate-200 dark:border-forest-700 bg-white p-2 shadow-xs">
                            <p class="text-slate-500 dark:text-emerald-200/75">Masukkan nominal manual sebesar <strong class="text-forest-900 dark:text-limebrand-400" x-text="formatRupiah(grandTotal)"></strong> lalu unggah bukti bayar di bawah.</p>
                        </div>

                        <!-- Upload Bukti Bayar (Transfer / QRIS) -->
                        <div x-show="pembayaran === 'transfer' || pembayaran === 'qris'" x-cloak class="rounded-2xl border border-dashed border-forest-700/50 p-4 text-xs space-y-2">
                            <label class="block font-bold">Unggah Bukti Pembayaran (JPG/PNG/WEBP/PDF, maks. 3MB)</label>
                            <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                   class="block w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-forest-900 file:text-limebrand-400">
                            <p class="text-[11px] text-slate-500">Bisa diunggah sekarang atau menyusul dari halaman Detail Pesanan.</p>
                        </div>

                        <!-- Panel Bon / Paylater Member -->
                        <div x-show="pembayaran === 'bon'" x-cloak class="rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 p-4 text-xs space-y-1.5">
                            <p class="font-extrabold text-amber-900 dark:text-amber-300"><i class="bi bi-journal-bookmark-fill mr-1"></i> Catat ke Buku Bon Member (Paylater Warung)</p>
                            <p>Limit Bon Anda: <strong><?= rupiah($limitBon) ?></strong> &middot; Bon Aktif: <strong><?= rupiah($sisaAktif) ?></strong> &middot; Sisa Limit: <strong class="text-emerald-700 dark:text-limebrand-400"><?= rupiah($sisaLimit) ?></strong>.</p>
                            <p class="text-[11px] text-amber-800/80 dark:text-amber-200/80">Jatuh tempo otomatis 7 hari sejak pesanan dibuat dan tercatat di menu Buku Bon Saya.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1.5">Catatan Pesanan (opsional)</label>
                            <input type="text" name="catatan" value="<?= esc(old('catatan')) ?>"
                                   placeholder="Misal: pilih telur yang besar, plastik dipisah..."
                                   class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        </div>

                        <button type="submit"
                                class="w-full py-3.5 rounded-2xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition shadow-lg">
                            Buat Pesanan Sekarang (<span x-text="formatRupiah(grandTotal)"></span>)
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Kolom Kanan: Voucher RFM, Poin & Ringkasan -->
            <div class="lg:col-span-5 space-y-5">
                <!-- Voucher & Promo -->
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 shadow-xs">
                    <div class="flex items-center justify-between">
                        <h3 class="font-extrabold text-sm"><i class="bi bi-ticket-perforated-fill text-forest-700 dark:text-limebrand-400 mr-1.5"></i> Voucher &amp; Promo</h3>
                        <?php if (! empty($rfm)): ?>
                            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-limebrand-500/20 text-forest-800 dark:text-limebrand-400">
                                <?= esc($rfm['segment_label']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-2">
                        <input type="text" x-model="kodeKupon" placeholder="Masukkan kode voucher..."
                               class="flex-1 px-3.5 py-2 rounded-xl text-xs font-bold uppercase bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <button type="button" @click="cekPromo()"
                                class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-extrabold">
                            Pakai
                        </button>
                    </div>

                    <p x-show="kuponMsg !== ''" x-cloak x-text="kuponMsg"
                       class="text-xs font-semibold" :class="kuponValid ? 'text-emerald-600 dark:text-limebrand-400' : 'text-rose-500'"></p>

                    <?php if (! empty($eligiblePromo)): ?>
                        <div class="space-y-2 pt-1">
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Voucher Tersedia Untuk Anda:</p>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($eligiblePromo as $ep): ?>
                                    <button type="button" @click="cekPromo('<?= esc($ep['kode']) ?>')"
                                            class="px-3 py-1.5 rounded-xl border border-dashed border-forest-700/50 dark:border-limebrand-500/40 text-xs font-bold hover:bg-limebrand-500/15 transition">
                                        <?= esc($ep['kode']) ?> (min <?= rupiah($ep['min_belanja']) ?>)
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tukar Poin Loyalitas -->
                <?php if (! empty($memberLoggedIn) && $poinMember > 0): ?>
                    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-2 shadow-xs">
                        <label class="flex items-center justify-between cursor-pointer gap-3">
                            <div class="text-xs">
                                <p class="font-extrabold text-sm">Tukar Poin Loyalitas</p>
                                <p class="text-slate-500 dark:text-emerald-200/75">Anda punya <strong><?= number_format($poinMember, 0, ',', '.') ?> pts</strong> (senilai <?= rupiah($poinMember * $nilaiPoin) ?>)</p>
                            </div>
                            <input type="checkbox" form="checkoutForm" name="pakai_poin" value="1" x-model="pakaiPoin"
                                   class="w-5 h-5 accent-forest-800">
                        </label>
                    </div>
                <?php endif; ?>

                <!-- Ringkasan Tagihan -->
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-sm shadow-xs">
                    <h3 class="font-extrabold border-b border-slate-100 dark:border-forest-800 pb-2.5">Ringkasan Pembayaran</h3>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500">Subtotal Produk</span>
                        <span class="font-bold" x-text="formatRupiah(subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-xs" x-show="diskon > 0" x-cloak>
                        <span class="text-emerald-600">Diskon Voucher (<span x-text="kodeKupon"></span>)</span>
                        <span class="font-bold text-emerald-600">-<span x-text="formatRupiah(diskon)"></span></span>
                    </div>
                    <div class="flex justify-between text-xs" x-show="potonganPoin > 0" x-cloak>
                        <span class="text-emerald-600">Potongan Poin Loyalitas</span>
                        <span class="font-bold text-emerald-600">-<span x-text="formatRupiah(potonganPoin)"></span></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500">Ongkos Kirim</span>
                        <span class="font-bold" x-text="ongkir > 0 ? formatRupiah(ongkir) : 'Gratis'"></span>
                    </div>
                    <div class="border-t border-slate-100 dark:border-forest-800 pt-3 flex justify-between items-center">
                        <span class="font-extrabold">Total Bayar</span>
                        <span class="text-xl font-extrabold text-forest-900 dark:text-limebrand-400" x-text="formatRupiah(grandTotal)"></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
