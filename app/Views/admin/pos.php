<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<script>
function posKasir() {
    return {
        search: '',
        produkList: <?= json_encode(array_map(static fn ($p) => [
            'id'       => (int) $p['id'],
            'kdproduk' => $p['kdproduk'],
            'nmproduk' => $p['nmproduk'],
            'kategori' => $p['kategori'],
            'satuan'   => $p['satuan'],
            'harga'    => (int) $p['harga'],
            'stok'     => (int) $p['stok'],
            'gambar'   => produk_img_url($p['gambar'] ?? ''),
        ], $produk ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        members: <?= json_encode($members ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        promos: <?= json_encode($promos ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        cart: [],
        memberId: '',
        namaPembeli: 'Pembeli Langsung',
        noHpPembeli: '',
        pembayaran: 'tunai',
        jatuhTempoBon: '<?= date('Y-m-d', strtotime('+7 days')) ?>',
        kodeKupon: '',
        rupiah(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); },
        get filteredProduk() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.produkList;
            return this.produkList.filter(p => p.nmproduk.toLowerCase().includes(q) || p.kdproduk.toLowerCase().includes(q) || p.kategori.toLowerCase().includes(q));
        },
        addItem(p) {
            const found = this.cart.find(c => c.id === p.id);
            if (found) {
                if (found.qty < p.stok) found.qty++;
            } else {
                this.cart.push({ ...p, qty: 1, catatan: '' });
            }
        },
        incQty(id) {
            const item = this.cart.find(c => c.id === id);
            if (item && item.qty < item.stok) item.qty++;
        },
        decQty(id) {
            const idx = this.cart.findIndex(c => c.id === id);
            if (idx === -1) return;
            if (this.cart[idx].qty > 1) this.cart[idx].qty--;
            else this.cart.splice(idx, 1);
        },
        get subtotal() {
            return this.cart.reduce((s, c) => s + (c.harga * c.qty), 0);
        },
        get selectedMember() {
            if (!this.memberId) return null;
            return this.members.find(m => String(m.id) === String(this.memberId)) || null;
        },
        onMemberChange() {
            if (this.selectedMember) {
                this.namaPembeli = this.selectedMember.nama;
                this.noHpPembeli = this.selectedMember.no_hp || '';
            } else {
                this.namaPembeli = 'Pembeli Langsung';
                this.noHpPembeli = '';
            }
        },
        get diskonPromo() {
            const k = this.kodeKupon.trim().toUpperCase();
            if (!k) return 0;
            const p = this.promos.find(pr => pr.kode === k);
            if (!p || this.subtotal < p.min_belanja) return 0;
            const seg = this.selectedMember ? this.selectedMember.segment_key : 'non_member';
            if (p.target_segment === 'non_member' && this.selectedMember) return 0;
            if (p.target_segment !== 'all' && p.target_segment !== 'non_member' && p.target_segment !== seg) return 0;
            let d = p.jenis === 'persen' ? Math.floor(this.subtotal * (p.nilai / 100)) : p.nilai;
            if (p.jenis === 'persen' && p.maks_diskon > 0 && d > p.maks_diskon) d = p.maks_diskon;
            return Math.min(this.subtotal, d);
        },
        get grandTotal() {
            return Math.max(0, this.subtotal - this.diskonPromo);
        }
    };
}
</script>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6" x-data="posKasir()">
    <!-- Kiri: Katalog Cepat Kasir (+ / -) -->
    <div class="lg:col-span-7 space-y-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-base text-forest-900 dark:text-white">Kasir Penjualan Langsung</h2>
                <p class="text-xs text-slate-500">Klik produk untuk menambahkan ke struk kasir. Mendukung Tunai &amp; Buku Bon.</p>
            </div>
            <input type="text" x-model="search" placeholder="Cari produk / kode..."
                   class="w-full sm:w-56 px-3.5 py-2 rounded-xl text-xs bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <template x-for="p in filteredProduk" :key="p.id">
                <button type="button" @click="addItem(p)"
                        class="text-left rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-3 hover:border-limebrand-500 hover:shadow-md transition flex flex-col justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <img :src="p.gambar" :alt="p.nmproduk" class="w-11 h-11 rounded-xl object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold line-clamp-2 leading-snug" x-text="p.nmproduk"></p>
                            <p class="text-[10px] text-slate-400" x-text="p.kdproduk + ' • Stok ' + p.stok"></p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-1 border-t border-slate-100 dark:border-forest-800">
                        <span class="text-xs font-extrabold text-forest-700 dark:text-limebrand-400" x-text="rupiah(p.harga)"></span>
                        <span class="w-6 h-6 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 flex items-center justify-center text-xs font-bold">+</span>
                    </div>
                </button>
            </template>
        </div>
    </div>

    <!-- Kanan: Keranjang POS & Checkout Kasir -->
    <div class="lg:col-span-5">
        <form action="<?= site_url('admin/kasir/proses') ?>" method="post"
              class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 shadow-sm sticky top-20">
            <?= csrf_field() ?>
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-forest-800 pb-3">
                <h3 class="font-extrabold text-sm"><i class="bi bi-receipt mr-1.5"></i> Struk Transaksi Kasir</h3>
                <button type="button" @click="cart = []" x-show="cart.length > 0" class="text-xs text-rose-500 font-bold">Reset</button>
            </div>

            <!-- Daftar Item Dipilih -->
            <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 dark:divide-forest-800">
                <template x-if="cart.length === 0">
                    <p class="py-6 text-center text-xs text-slate-400">Belum ada produk dipilih. Klik produk di sebelah kiri.</p>
                </template>
                <template x-for="item in cart" :key="item.id">
                    <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
                        <input type="hidden" name="produk_id[]" :value="item.id">
                        <input type="hidden" name="qty[]" :value="item.qty">
                        <input type="hidden" name="catatan_item[]" :value="item.catatan">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold truncate" x-text="item.nmproduk"></p>
                            <p class="text-[11px] text-slate-400" x-text="rupiah(item.harga)"></p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="decQty(item.id)" class="w-7 h-7 rounded-lg border border-slate-200 dark:border-forest-700 font-bold">-</button>
                            <span class="w-6 text-center font-extrabold" x-text="item.qty"></span>
                            <button type="button" @click="incQty(item.id)" class="w-7 h-7 rounded-lg border border-slate-200 dark:border-forest-700 font-bold">+</button>
                        </div>
                        <p class="w-20 text-right font-extrabold" x-text="rupiah(item.harga * item.qty)"></p>
                    </div>
                </template>
            </div>

            <!-- Pembeli: Member atau Non-Member -->
            <div class="space-y-3 pt-2 border-t border-slate-100 dark:border-forest-800 text-xs">
                <div>
                    <label class="block font-bold mb-1">Pilih Member (atau biarkan Non-Member)</label>
                    <select name="member_id" x-model="memberId" @change="onMemberChange()"
                            class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="">— Pembeli Non-Member / Umum —</option>
                        <template x-for="m in members" :key="m.id">
                            <option :value="m.id" x-text="m.nama + ' (@' + m.username + ' • ' + m.segment_label + ')'"></option>
                        </template>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block font-bold mb-1">Nama Pembeli</label>
                        <input type="text" name="nama_pelanggan" x-model="namaPembeli" required
                               class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">No. HP / WA (untuk Bon)</label>
                        <input type="text" name="no_hp_pelanggan" x-model="noHpPembeli" placeholder="08..."
                               class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    </div>
                </div>

                <!-- Voucher Kasir -->
                <div>
                    <label class="block font-bold mb-1">Voucher Promo (misal: NONMEMBER2K / KEMBAR10)</label>
                    <div class="flex gap-2">
                        <input type="text" name="kode_kupon" x-model="kodeKupon" placeholder="Kode promo..."
                               class="flex-1 px-3 py-2 rounded-xl uppercase font-bold bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <button type="button" @click="kodeKupon = 'NONMEMBER2K'" x-show="!memberId"
                                class="px-2.5 py-2 rounded-xl bg-limebrand-500/20 text-forest-800 dark:text-limebrand-400 font-bold">
                            NONMEMBER2K
                        </button>
                    </div>
                </div>

                <!-- Metode Pembayaran Kasir (Tunai / Transfer / QRIS / Bon) -->
                <div>
                    <label class="block font-bold mb-1.5">Metode Pembayaran</label>
                    <div class="grid grid-cols-4 gap-1.5">
                        <?php foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'bon' => 'Bon / Hutang'] as $val => $lbl): ?>
                            <label @click="pembayaran = '<?= $val ?>'"
                                   class="cursor-pointer rounded-xl border py-2 px-1 text-center font-bold transition"
                                   :class="pembayaran === '<?= $val ?>' ? 'border-forest-900 dark:border-limebrand-500 bg-limebrand-500/20' : 'border-slate-200 dark:border-forest-700'">
                                <input type="radio" name="pembayaran" value="<?= $val ?>" x-model="pembayaran" class="sr-only">
                                <span><?= $lbl ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tanggal Jatuh Tempo Bon -->
                <div x-show="pembayaran === 'bon'" x-cloak class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 p-3 space-y-1.5">
                    <label class="block font-bold text-amber-900 dark:text-amber-300">Tanggal Jatuh Tempo Bon *</label>
                    <input type="date" name="jatuh_tempo_bon" x-model="jatuhTempoBon"
                           class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-forest-900 border border-amber-300 dark:border-amber-700">
                    <p class="text-[11px] text-amber-800/80 dark:text-amber-200/80">Otomatis masuk ke menu Buku Hutang (Bon) dengan pengingat jatuh tempo.</p>
                </div>
            </div>

            <!-- Total & Submit -->
            <div class="pt-3 border-t border-slate-100 dark:border-forest-800 space-y-1.5 text-xs">
                <div class="flex justify-between"><span>Subtotal</span><strong x-text="rupiah(subtotal)"></strong></div>
                <div class="flex justify-between text-emerald-600" x-show="diskonPromo > 0" x-cloak>
                    <span>Potongan Voucher</span><strong>-<span x-text="rupiah(diskonPromo)"></span></strong>
                </div>
                <div class="flex justify-between items-center text-base font-extrabold pt-1">
                    <span>Total Tagihan</span>
                    <span class="text-forest-900 dark:text-limebrand-400" x-text="rupiah(grandTotal)"></span>
                </div>
            </div>

            <button type="submit" :disabled="cart.length === 0"
                    class="w-full py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm disabled:opacity-40 transition">
                <i class="bi bi-check2-circle mr-1"></i> Proses Transaksi &amp; Cetak Struk
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
