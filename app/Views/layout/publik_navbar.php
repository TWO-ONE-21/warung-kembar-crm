<header class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-forest-900/90 backdrop-blur border-b border-slate-200/80 dark:border-forest-800">
    <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
        <!-- Kiri: Hamburger + Pencarian Cepat -->
        <div class="flex items-center gap-3 flex-1 min-w-0">
            <button type="button" @click="sidebarOpen = true"
                    class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-forest-700 text-slate-700 dark:text-emerald-100 hover:bg-slate-100 dark:hover:bg-forest-800">
                <i class="bi bi-list text-lg"></i>
            </button>

            <form action="<?= site_url('/') ?>" method="get" class="hidden sm:flex items-center flex-1 max-w-md relative">
                <i class="bi bi-search absolute left-3.5 text-slate-400 text-sm"></i>
                <input type="text" name="q" value="<?= esc($keyword ?? '') ?>"
                       placeholder="Cari beras, minyak, risol, snack kiloan..."
                       class="w-full pl-10 pr-4 py-2 text-sm rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700 focus:outline-none focus:ring-2 focus:ring-limebrand-500">
            </form>
        </div>

        <!-- Kanan: Dark Mode + Notifikasi + Keranjang + Akun -->
        <div class="flex items-center gap-2">
            <!-- Toggle Dark / Light Mode -->
            <button type="button" @click="toggleDark()" title="Ubah Tema Gelap / Terang"
                    class="w-10 h-10 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 text-slate-700 dark:text-limebrand-400 hover:bg-slate-100 dark:hover:bg-forest-700 flex items-center justify-center transition">
                <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-stars-fill'"></i>
            </button>

            <!-- Lonceng Notifikasi Real-Time Member -->
            <?php if (! empty($memberLoggedIn)): ?>
                <div class="relative" @click.outside="notifOpen = false">
                    <button type="button" @click="notifOpen = !notifOpen; if(notifOpen) pollNotif();"
                            class="relative w-10 h-10 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 text-slate-700 dark:text-emerald-100 hover:bg-slate-100 dark:hover:bg-forest-700 flex items-center justify-center transition">
                        <i class="bi bi-bell-fill"></i>
                        <span x-show="unreadNotif > 0" x-cloak x-text="unreadNotif"
                              class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-rose-600 text-white text-[11px] font-bold flex items-center justify-center"></span>
                    </button>

                    <div x-show="notifOpen" x-cloak x-transition
                         class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 shadow-2xl overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
                            <span class="font-bold text-sm">Notifikasi Member</span>
                            <button type="button" @click="markAllNotifRead()" class="text-xs font-semibold text-forest-700 dark:text-limebrand-400 hover:underline">
                                Tandai semua dibaca
                            </button>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-forest-800">
                            <template x-if="notifItems.length === 0">
                                <p class="p-5 text-center text-xs text-slate-500 dark:text-emerald-300/70">Belum ada notifikasi.</p>
                            </template>
                            <template x-for="n in notifItems" :key="n.id">
                                <button type="button" @click="markNotifRead(n.id, n.link_url)"
                                        class="w-full text-left px-4 py-3 hover:bg-forest-50 dark:hover:bg-forest-800/70 transition flex gap-3"
                                        :class="Number(n.is_read) === 0 ? 'bg-limebrand-500/10' : ''">
                                    <span class="mt-1 w-2 h-2 rounded-full shrink-0"
                                          :class="Number(n.is_read) === 0 ? 'bg-limebrand-600' : 'bg-slate-300 dark:bg-forest-700'"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold truncate" x-text="n.judul"></p>
                                        <p class="text-xs text-slate-600 dark:text-emerald-200/80 mt-0.5 line-clamp-2" x-text="n.pesan"></p>
                                        <p class="text-[11px] text-slate-400 mt-1" x-text="n.waktu"></p>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Dropdown Keranjang AJAX -->
            <div class="relative" @click.outside="cartOpen = false">
                <button type="button" @click="cartOpen = !cartOpen"
                        class="relative w-10 h-10 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 text-slate-700 dark:text-emerald-100 hover:bg-slate-100 dark:hover:bg-forest-700 flex items-center justify-center transition">
                    <i class="bi bi-cart3 text-base"></i>
                    <span x-show="cartTotalQty > 0" x-cloak x-text="cartTotalQty"
                          class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-limebrand-500 text-forest-900 text-[11px] font-extrabold flex items-center justify-center shadow"></span>
                </button>

                <div x-show="cartOpen" x-cloak x-transition
                     class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 shadow-2xl overflow-hidden z-50">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
                        <span class="font-bold text-sm">Keranjang (<span x-text="cartTotalQty"></span>)</span>
                        <a href="<?= site_url('checkout') ?>" class="text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Buka Checkout</a>
                    </div>
                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-forest-800">
                        <template x-if="cartItems.length === 0">
                            <p class="p-6 text-center text-xs text-slate-500 dark:text-emerald-300/70">Keranjang belanja masih kosong.</p>
                        </template>
                        <template x-for="item in cartItems" :key="item.id">
                            <div class="p-3.5 flex items-center gap-3">
                                <img :src="item.gambar" :alt="item.nmproduk" class="w-12 h-12 rounded-xl object-cover bg-forest-50 dark:bg-forest-800 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold truncate" x-text="item.nmproduk"></p>
                                    <p class="text-xs font-semibold text-forest-700 dark:text-limebrand-400" x-text="formatRupiah(item.harga)"></p>
                                    <div class="flex items-center gap-2 mt-1.5">
                                        <button type="button" @click="updateCartQty(item.id, item.qty - 1)"
                                                class="w-6 h-6 rounded-lg border border-slate-300 dark:border-forest-700 text-xs font-bold hover:bg-slate-100 dark:hover:bg-forest-800">-</button>
                                        <span class="text-xs font-bold w-5 text-center" x-text="item.qty"></span>
                                        <button type="button" @click="updateCartQty(item.id, item.qty + 1)"
                                                class="w-6 h-6 rounded-lg border border-slate-300 dark:border-forest-700 text-xs font-bold hover:bg-slate-100 dark:hover:bg-forest-800">+</button>
                                    </div>
                                </div>
                                <button type="button" @click="removeCartItem(item.id)" class="p-1.5 text-slate-400 hover:text-rose-500">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                    <div x-show="cartItems.length > 0" x-cloak class="p-4 bg-forest-50 dark:bg-forest-950/70 border-t border-slate-100 dark:border-forest-800 space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600 dark:text-emerald-200/80">Subtotal</span>
                            <span class="font-extrabold" x-text="formatRupiah(cartSubtotal)"></span>
                        </div>
                        <a href="<?= site_url('checkout') ?>"
                           class="block w-full text-center py-2.5 px-4 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-bold text-sm hover:opacity-95 transition">
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Akun Member -->
            <?php if (! empty($memberLoggedIn) && ! empty($memberData)): ?>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                            class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 hover:bg-slate-50 dark:hover:bg-forest-700 transition">
                        <span class="w-8 h-8 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-xs flex items-center justify-center">
                            <?= esc(strtoupper(mb_substr((string) $memberData['nama'], 0, 1))) ?>
                        </span>
                        <div class="hidden md:block text-left">
                            <p class="text-xs font-bold leading-tight max-w-28 truncate"><?= esc($memberData['nama']) ?></p>
                            <p class="text-[11px] font-semibold text-forest-700 dark:text-limebrand-400"><?= number_format((int) $memberData['poin'], 0, ',', '.') ?> pts</p>
                        </div>
                    </button>

                    <div x-show="open" x-cloak x-transition
                         class="absolute right-0 mt-2 w-56 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 shadow-2xl py-2 text-sm z-50">
                        <div class="px-4 py-2 border-b border-slate-100 dark:border-forest-800">
                            <p class="font-bold text-xs truncate"><?= esc($memberData['nama']) ?></p>
                            <p class="text-[11px] text-slate-500 dark:text-emerald-300/70">@<?= esc($memberData['username']) ?></p>
                        </div>
                        <a href="<?= site_url('pesanan') ?>" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium hover:bg-forest-50 dark:hover:bg-forest-800">
                            <i class="bi bi-receipt"></i> Pesanan Saya
                        </a>
                        <a href="<?= site_url('member/hutang') ?>" class="flex items-center justify-between px-4 py-2 text-xs font-medium hover:bg-forest-50 dark:hover:bg-forest-800">
                            <span class="flex items-center gap-2.5"><i class="bi bi-journal-bookmark"></i> Buku Bon Saya</span>
                            <?php if (($sisaBonMember ?? 0) > 0): ?>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800"><?= rupiah($sisaBonMember) ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?= site_url('member/profil') ?>" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium hover:bg-forest-50 dark:hover:bg-forest-800">
                            <i class="bi bi-person-badge"></i> Profil &amp; Loyalitas
                        </a>
                        <form action="<?= site_url('member/logout') ?>" method="post" class="border-t border-slate-100 dark:border-forest-800 mt-1 pt-1">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                <i class="bi bi-box-arrow-right"></i> Logout Member
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= site_url('member/login') ?>"
                   class="px-3.5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 text-xs font-bold hover:opacity-95 transition">
                    Login Member
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
