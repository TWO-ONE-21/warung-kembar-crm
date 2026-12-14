<?php

use App\Models\ProfilTokoModel;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $angka): string
    {
        return 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
    }
}

if (! function_exists('indo_date')) {
    function indo_date(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '-';
        }
        $bulan = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];
        $tgl = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        return $withTime ? $tgl . ' ' . date('H:i', $ts) : $tgl;
    }
}

if (! function_exists('is_toko_field_filled')) {
    function is_toko_field_filled(?string $value): bool
    {
        $v = trim((string) $value);
        return $v !== '' && strtolower($v) !== 'xyz';
    }
}

if (! function_exists('toko_profil')) {
    function toko_profil(bool $fresh = false): array
    {
        static $cached = null;
        if ($cached === null || $fresh) {
            $cached = (new ProfilTokoModel())->getProfil();
        }
        return $cached;
    }
}

if (! function_exists('bank_toko_list')) {
    /**
     * @return array<string, array{kode: string, bank: string, nomor: string, atas_nama: string}>
     */
    function bank_toko_list(): array
    {
        $profil = toko_profil();
        $raw    = json_decode((string) ($profil['rekening_json'] ?? ''), true);
        if (! is_array($raw) || empty($raw)) {
            $raw = ProfilTokoModel::defaultRekening();
        }
        $map = [];
        foreach ($raw as $item) {
            $kode = strtolower(trim((string) ($item['kode'] ?? '')));
            if ($kode === '') {
                continue;
            }
            $map[$kode] = [
                'kode'      => $kode,
                'bank'      => (string) ($item['bank'] ?? strtoupper($kode)),
                'nomor'     => (string) ($item['nomor'] ?? 'xyz'),
                'atas_nama' => (string) ($item['atas_nama'] ?? 'xyz'),
            ];
        }
        return $map;
    }
}

if (! function_exists('bank_toko_info')) {
    function bank_toko_info(?string $kode): ?array
    {
        if (! $kode) {
            return null;
        }
        $list = bank_toko_list();
        return $list[strtolower($kode)] ?? null;
    }
}

if (! function_exists('kategori_warung_list')) {
    /**
     * Kategori produk khas UMKM Warung Kembar.
     *
     * @return array<string, string>
     */
    function kategori_warung_list(): array
    {
        return [
            'Sembako'                    => 'Sembako',
            'Jajanan Pasar & Kue Basah'  => 'Jajanan Pasar & Kue Basah',
            'Jajanan Anak & Renceng'     => 'Jajanan Anak & Renceng',
            'Snack Kiloan & Kemasan'     => 'Snack Kiloan & Kemasan',
            'Minuman'                    => 'Minuman',
            'Frozen Food & Siap Santap'  => 'Frozen Food & Siap Santap',
        ];
    }
}

if (! function_exists('satuan_produk_list')) {
    /**
     * @return list<string>
     */
    function satuan_produk_list(): array
    {
        return ['pcs', 'pack', 'bungkus', 'renceng', 'kg', 'liter', 'botol', 'box', 'mika'];
    }
}

if (! function_exists('kurir_lokal_list')) {
    /**
     * @return array<string, array{label: string, ongkir: int}>
     */
    function kurir_lokal_list(): array
    {
        return [
            'tetangga' => ['label' => 'Antar Sekitar Warung (15–30 mnt)', 'ongkir' => 3000],
            'reguler'  => ['label' => 'Kurir Lokal Reguler (30–45 mnt)', 'ongkir' => 6000],
            'express'  => ['label' => 'Kurir Lokal Cepat (15–20 mnt)', 'ongkir' => 10000],
        ];
    }
}

if (! function_exists('status_pesanan_badge')) {
    /**
     * @return array{label: string, tone: string}
     */
    function status_pesanan_badge(string $status): array
    {
        return match ($status) {
            'Menunggu Konfirmasi', 'Menunggu Pembayaran' => ['label' => $status, 'tone' => 'warning'],
            'Diproses'     => ['label' => 'Diproses', 'tone' => 'info'],
            'Siap Diambil' => ['label' => 'Siap Diambil', 'tone' => 'primary'],
            'Dikirim'      => ['label' => 'Sedang Diantar', 'tone' => 'primary'],
            'Selesai'      => ['label' => 'Selesai', 'tone' => 'success'],
            'Dibatalkan'   => ['label' => 'Dibatalkan', 'tone' => 'danger'],
            default        => ['label' => $status, 'tone' => 'secondary'],
        };
    }
}

if (! function_exists('status_bayar_badge')) {
    /**
     * @return array{label: string, tone: string}
     */
    function status_bayar_badge(array $pesanan): array
    {
        $metode   = (string) ($pesanan['pembayaran'] ?? 'cod');
        $stBayar  = (string) ($pesanan['status_bayar'] ?? 'unpaid');
        $adaBukti = ! empty($pesanan['bukti_bayar']);

        if ($stBayar === 'paid') {
            return ['label' => $metode === 'qris' ? 'QRIS Lunas' : 'Lunas', 'tone' => 'success'];
        }
        if ($stBayar === 'bon' || $metode === 'bon') {
            return ['label' => 'Masuk Buku Bon', 'tone' => 'warning'];
        }
        if ($metode === 'transfer') {
            return $adaBukti
                ? ['label' => 'Bukti Transfer Terunggah', 'tone' => 'info']
                : ['label' => 'Menunggu Transfer', 'tone' => 'warning'];
        }
        if ($metode === 'qris') {
            return $adaBukti
                ? ['label' => 'Bukti QRIS Terunggah', 'tone' => 'info']
                : ['label' => 'Menunggu Bayar QRIS', 'tone' => 'warning'];
        }
        return ['label' => 'Bayar di Tempat / COD', 'tone' => 'secondary'];
    }
}

if (! function_exists('metode_bayar_label')) {
    function metode_bayar_label(?string $metode): string
    {
        return match ($metode) {
            'transfer' => 'Transfer Bank',
            'qris'     => 'QRIS Statis',
            'tunai'    => 'Tunai (Kasir)',
            'bon'      => 'Buku Bon / Paylater',
            default    => 'COD / Bayar di Warung',
        };
    }
}

if (! function_exists('status_hutang_badge')) {
    /**
     * @return array{label: string, tone: string, overdue: bool}
     */
    function status_hutang_badge(array $bon): array
    {
        $status = (string) ($bon['status'] ?? 'belum_lunas');
        if ($status === 'lunas' || (int) ($bon['sisa_hutang'] ?? 0) <= 0) {
            return ['label' => 'Lunas', 'tone' => 'success', 'overdue' => false];
        }

        $today   = date('Y-m-d');
        $tempo   = (string) ($bon['jatuh_tempo'] ?? '');
        $overdue = $tempo !== '' && $tempo < $today;
        $soon    = $tempo !== '' && ! $overdue && $tempo <= date('Y-m-d', strtotime('+3 days'));

        if ($overdue) {
            return ['label' => 'Lewat Jatuh Tempo', 'tone' => 'danger', 'overdue' => true];
        }
        if ($soon) {
            return ['label' => 'Jatuh Tempo ≤ 3 Hari', 'tone' => 'warning', 'overdue' => false];
        }
        if ($status === 'dicicil') {
            return ['label' => 'Dicicil', 'tone' => 'info', 'overdue' => false];
        }
        return ['label' => 'Belum Lunas', 'tone' => 'secondary', 'overdue' => false];
    }
}

if (! function_exists('expired_status_badge')) {
    /**
     * Mengecek status kedaluwarsa produk jajanan/sembako Warung Kembar.
     *
     * @return array{status: string, label: string, tone: string, days_left: ?int}
     */
    function expired_status_badge(?string $tanggalExpired): array
    {
        if (empty($tanggalExpired)) {
            return ['status' => 'none', 'label' => 'Tanpa Exp.', 'tone' => 'secondary', 'days_left' => null];
        }
        $expTs   = strtotime($tanggalExpired);
        $todayTs = strtotime(date('Y-m-d'));
        if ($expTs === false) {
            return ['status' => 'none', 'label' => '-', 'tone' => 'secondary', 'days_left' => null];
        }
        $diffDays = (int) floor(($expTs - $todayTs) / 86400);
        if ($diffDays < 0) {
            return ['status' => 'expired', 'label' => 'Sudah Expired', 'tone' => 'danger', 'days_left' => $diffDays];
        }
        if ($diffDays <= 14) {
            return ['status' => 'warning', 'label' => 'Exp. ' . $diffDays . ' hr lagi', 'tone' => 'warning', 'days_left' => $diffDays];
        }
        return ['status' => 'safe', 'label' => 'Aman (' . indo_date($tanggalExpired) . ')', 'tone' => 'success', 'days_left' => $diffDays];
    }
}

if (! function_exists('tier_member_info')) {
    /**
     * Gamifikasi PBL (Badge Tier berdasarkan total belanja selesai di Warung Kembar).
     *
     * @return array{label: string, tone: string, min: int, next_label: ?string, next_min: ?int}
     */
    function tier_member_info(int $totalBelanja): array
    {
        if ($totalBelanja >= 1000000) {
            return ['label' => 'Platinum', 'tone' => 'primary', 'min' => 1000000, 'next_label' => null, 'next_min' => null];
        }
        if ($totalBelanja >= 500000) {
            return ['label' => 'Gold', 'tone' => 'warning', 'min' => 500000, 'next_label' => 'Platinum', 'next_min' => 1000000];
        }
        if ($totalBelanja >= 150000) {
            return ['label' => 'Silver', 'tone' => 'info', 'min' => 150000, 'next_label' => 'Gold', 'next_min' => 500000];
        }
        return ['label' => 'Bronze', 'tone' => 'secondary', 'min' => 0, 'next_label' => 'Silver', 'next_min' => 150000];
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $noWa, string $text = ''): string
    {
        $raw = trim((string) $noWa);
        if ($raw === '' || strtolower($raw) === 'xyz') {
            return '#';
        }
        $digits = preg_replace('/\D+/', '', $raw);
        if ($digits === '' || $digits === null) {
            return '#';
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }
        $url = 'https://wa.me/' . $digits;
        if ($text !== '') {
            $url .= '?text=' . rawurlencode($text);
        }
        return $url;
    }
}

if (! function_exists('staff_home_url')) {
    function staff_home_url(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'owner' => site_url('owner/dashboard'),
            'cs'    => site_url('cs/dashboard'),
            default => site_url('admin/dashboard'),
        };
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'owner'  => 'OWNER',
            'admin'  => 'ADMIN',
            'cs'     => 'CS / SALES',
            'member' => 'MEMBER',
            default  => 'TAMU',
        };
    }
}

if (! function_exists('kategori_pelanggan_badge')) {
    function kategori_pelanggan_badge(?string $kategori): array
    {
        return match ($kategori) {
            'VIP'   => ['label' => 'VIP', 'tone' => 'warning', 'bg' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'],
            'Loyal' => ['label' => 'Loyal', 'tone' => 'primary', 'bg' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300'],
            default => ['label' => 'Baru', 'tone' => 'info', 'bg' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300'],
        };
    }
}

if (! function_exists('pipeline_stage_meta')) {
    function pipeline_stage_meta(?string $stage): array
    {
        return match ($stage) {
            'negosiasi' => ['key' => 'negosiasi', 'label' => 'Negosiasi', 'tone' => 'warning', 'bg' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300', 'desc' => 'Menanyakan stok, harga, atau bon'],
            'deal'      => ['key' => 'deal', 'label' => 'Deal', 'tone' => 'info', 'bg' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300', 'desc' => 'Sudah menyetujui & membuat pesanan'],
            'loyal'     => ['key' => 'loyal', 'label' => 'Loyal', 'tone' => 'success', 'bg' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300', 'desc' => 'Pelanggan rutin Warung Kembar'],
            default     => ['key' => 'prospek', 'label' => 'Prospek', 'tone' => 'secondary', 'bg' => 'bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200', 'desc' => 'Lead / member baru terdaftar'],
        };
    }
}

if (! function_exists('produk_img_url')) {
    function produk_img_url(?string $gambar): string
    {
        $file = trim((string) $gambar);
        if ($file === '') {
            $file = 'noimage.jpg';
        }
        if (str_starts_with($file, 'uploads/')) {
            return base_url($file);
        }
        return base_url('uploads/produk/' . rawurlencode($file));
    }
}

if (! function_exists('qris_toko_url')) {
    function qris_toko_url(?array $profil = null): string
    {
        $profil ??= toko_profil();
        $img = trim((string) ($profil['qris_image'] ?? ''));
        if ($img === '' || $img === 'uploads/toko/qris.svg' || $img === 'uploads/toko/qris-statis.svg') {
            $ver = strtotime((string) ($profil['updated_at'] ?? '')) ?: 1;
            return site_url('qris-kode') . '?v=' . $ver;
        }
        return base_url($img);
    }
}
