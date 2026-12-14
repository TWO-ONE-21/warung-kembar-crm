<header class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-forest-900/90 backdrop-blur border-b border-slate-200/80 dark:border-forest-800">
    <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" @click="sidebarOpen = true"
                    class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-forest-700 text-slate-700 dark:text-emerald-100">
                <i class="bi bi-list text-lg"></i>
            </button>
            <div class="min-w-0">
                <h1 class="text-sm sm:text-base font-extrabold truncate text-forest-900 dark:text-white"><?= esc($title ?? 'Panel Staff') ?></h1>
                <p class="hidden sm:block text-[11px] text-slate-500 dark:text-emerald-300/70">
                    <?= esc($profilToko['nama_toko'] ?? 'Warung Kembar') ?> &middot; Panel Manajemen Warung
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <!-- Toggle Dark / Light Mode -->
            <button type="button" @click="toggleDark()" title="Ubah Tema Gelap / Terang"
                    class="w-10 h-10 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 text-slate-700 dark:text-limebrand-400 hover:bg-slate-100 dark:hover:bg-forest-700 flex items-center justify-center transition">
                <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-stars-fill'"></i>
            </button>

            <!-- Notifikasi Live Polling Staff -->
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
                        <span class="font-bold text-sm">Notifikasi <?= strtoupper($staffRole ?? 'STAFF') ?></span>
                        <button type="button" @click="markAllNotifRead()" class="text-xs font-semibold text-forest-700 dark:text-limebrand-400 hover:underline">
                            Tandai dibaca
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

            <!-- Akun Staff Dropdown -->
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 hover:bg-slate-50 dark:hover:bg-forest-700 transition">
                    <span class="w-8 h-8 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-xs flex items-center justify-center">
                        <?= esc(strtoupper(mb_substr((string) ($staffNama ?? 'S'), 0, 1))) ?>
                    </span>
                    <div class="hidden md:block text-left">
                        <p class="text-xs font-bold leading-tight max-w-28 truncate"><?= esc($staffNama ?? 'Staff') ?></p>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-forest-700 dark:text-limebrand-400"><?= esc(role_label((string) ($staffRole ?? 'admin'))) ?></p>
                    </div>
                </button>

                <div x-show="open" x-cloak x-transition
                     class="absolute right-0 mt-2 w-48 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 shadow-2xl py-2 text-xs z-50">
                    <a href="<?= site_url('akun') ?>" class="flex items-center gap-2.5 px-4 py-2 font-medium hover:bg-forest-50 dark:hover:bg-forest-800">
                        <i class="bi bi-person-gear"></i> Pengaturan Akun
                    </a>
                    <a href="<?= site_url('logout') ?>" class="flex items-center gap-2.5 px-4 py-2 font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border-t border-slate-100 dark:border-forest-800 mt-1 pt-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
