<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;

class RfmAnalyticsModel
{
    protected BaseConnection $db;

    public const SEGMENTS = [
        'champions' => [
            'key'    => 'champions',
            'label'  => 'Champions',
            'range'  => '13–15',
            'tone'   => 'success',
            'color'  => '#22c55e',
            'desc'   => 'Baru berbelanja, sangat sering membeli sembako/jajanan, dan total belanja tinggi.',
            'action' => 'Berikan voucher eksklusif CHAMP15, prioritas limit bon, dan bonus poin loyalitas.',
        ],
        'loyal' => [
            'key'    => 'loyal',
            'label'  => 'Loyal Customers',
            'range'  => '10–12',
            'tone'   => 'primary',
            'color'  => '#84cc16',
            'desc'   => 'Rutin berbelanja kebutuhan harian & jajanan dengan nilai belanja stabil.',
            'action' => 'Tawarkan paket hemat sembako + snack atau voucher LOYAL12 untuk menjaga AOV.',
        ],
        'potential' => [
            'key'    => 'potential',
            'label'  => 'Potential Loyalist',
            'range'  => '7–9',
            'tone'   => 'info',
            'color'  => '#0ea5e9',
            'desc'   => 'Pelanggan baru atau menengah yang berpotensi menjadi pelanggan tetap warung.',
            'action' => 'Kirim voucher POTEN5K agar terbiasa belanja rutin di Warung Kembar.',
        ],
        'at_risk' => [
            'key'    => 'at_risk',
            'label'  => 'At Risk',
            'range'  => '5–6',
            'tone'   => 'warning',
            'color'  => '#f59e0b',
            'desc'   => 'Pernah aktif berbelanja namun sudah cukup lama belum kembali bertransaksi.',
            'action' => 'Kirim promo win-back WINBACK10K via WhatsApp untuk menarik kembali.',
        ],
        'lost' => [
            'key'    => 'lost',
            'label'  => 'Lost / Hibernating',
            'range'  => '3–4',
            'tone'   => 'danger',
            'color'  => '#ef4444',
            'desc'   => 'Jeda transaksi sangat lama dengan frekuensi dan nominal belanja rendah.',
            'action' => 'Libatkan pada kampanye promo umum bulanan & info stok jajanan baru.',
        ],
    ];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public static function scoreRecency(?int $days, array $config = []): int
    {
        if ($days === null) {
            return 1;
        }
        $r = $config['recency'] ?? ProfilTokoModel::defaultRfmConfig()['recency'];
        if ($days <= (int) ($r['s5'] ?? 7)) {
            return 5;
        }
        if ($days <= (int) ($r['s4'] ?? 14)) {
            return 4;
        }
        if ($days <= (int) ($r['s3'] ?? 30)) {
            return 3;
        }
        if ($days <= (int) ($r['s2'] ?? 60)) {
            return 2;
        }
        return 1;
    }

    public static function scoreFrequency(int $count, array $config = []): int
    {
        $f = $config['frequency'] ?? ProfilTokoModel::defaultRfmConfig()['frequency'];
        if ($count >= (int) ($f['s5'] ?? 8)) {
            return 5;
        }
        if ($count >= (int) ($f['s4'] ?? 5)) {
            return 4;
        }
        if ($count >= (int) ($f['s3'] ?? 3)) {
            return 3;
        }
        if ($count >= (int) ($f['s2'] ?? 2)) {
            return 2;
        }
        return 1;
    }

    public static function scoreMonetary(int $total, array $config = []): int
    {
        $m = $config['monetary'] ?? ProfilTokoModel::defaultRfmConfig()['monetary'];
        if ($total >= (int) ($m['s5'] ?? 500000)) {
            return 5;
        }
        if ($total >= (int) ($m['s4'] ?? 250000)) {
            return 4;
        }
        if ($total >= (int) ($m['s3'] ?? 100000)) {
            return 3;
        }
        if ($total >= (int) ($m['s2'] ?? 40000)) {
            return 2;
        }
        return 1;
    }

    public static function resolveSegmentKey(int $totalScore, int $frequency): string
    {
        if ($frequency <= 0) {
            return 'lost';
        }
        if ($totalScore >= 13) {
            return 'champions';
        }
        if ($totalScore >= 10) {
            return 'loyal';
        }
        if ($totalScore >= 7) {
            return 'potential';
        }
        if ($totalScore >= 5) {
            return 'at_risk';
        }
        return 'lost';
    }

    /**
     * Menghitung matriks RFM + Gamifikasi PBL seluruh member dari transaksi Selesai.
     */
    public function getCustomerMatrix(): array
    {
        $config = (new ProfilTokoModel())->getRfmConfig();

        $members = $this->db->table('members')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $aggRows = $this->db->table('pesanan')
            ->select('member_id, COUNT(*) AS freq, COALESCE(SUM(total), 0) AS monetary, MAX(COALESCE(received_at, created_at)) AS last_order_at')
            ->where('status', 'Selesai')
            ->where('member_id IS NOT NULL', null, false)
            ->groupBy('member_id')
            ->get()
            ->getResultArray();

        $aggMap = [];
        foreach ($aggRows as $row) {
            $aggMap[(int) $row['member_id']] = $row;
        }

        // Hitung sisa bon aktif per member untuk konteks Warung Kembar
        $bonRows = $this->db->table('hutang_pelanggan')
            ->select('member_id, COALESCE(SUM(sisa_hutang), 0) AS sisa_bon')
            ->where('member_id IS NOT NULL', null, false)
            ->where('status !=', 'lunas')
            ->groupBy('member_id')
            ->get()
            ->getResultArray();

        $bonMap = [];
        foreach ($bonRows as $b) {
            $bonMap[(int) $b['member_id']] = (int) $b['sisa_bon'];
        }

        $nowTs  = time();
        $result = [];

        foreach ($members as $m) {
            $mid        = (int) $m['id'];
            $agg        = $aggMap[$mid] ?? null;
            $freq       = (int) ($agg['freq'] ?? 0);
            $monetary   = (int) ($agg['monetary'] ?? 0);
            $lastOrder  = $agg['last_order_at'] ?? null;
            $recencyDay = null;

            if (! empty($lastOrder)) {
                $ts = strtotime((string) $lastOrder);
                if ($ts !== false) {
                    $recencyDay = max(0, (int) floor(($nowTs - $ts) / 86400));
                }
            }

            $rScore     = self::scoreRecency($recencyDay, $config);
            $fScore     = self::scoreFrequency($freq, $config);
            $mScore     = self::scoreMonetary($monetary, $config);
            $totalScore = $rScore + $fScore + $mScore;
            $segKey     = self::resolveSegmentKey($totalScore, $freq);
            $segMeta    = self::SEGMENTS[$segKey];
            $tierInfo   = tier_member_info($monetary);

            $result[] = [
                'member_id'     => $mid,
                'nama'          => $m['nama'],
                'username'      => $m['username'] ?? '',
                'email'         => $m['email'] ?? '',
                'no_hp'         => $m['no_hp'] ?? '',
                'alamat'        => $m['alamat'] ?? '',
                'poin'               => (int) ($m['poin'] ?? 0),
                'limit_bon'          => (int) ($m['limit_bon'] ?? 150000),
                'sisa_bon'           => $bonMap[$mid] ?? 0,
                'tanggal_lahir'      => $m['tanggal_lahir'] ?? null,
                'kategori_pelanggan' => ($m['kategori_pelanggan'] ?? '') !== '' ? $m['kategori_pelanggan'] : self::deriveCategory($freq, $monetary),
                'pipeline_stage'     => ($m['pipeline_stage'] ?? '') !== '' ? $m['pipeline_stage'] : self::derivePipelineStage($freq, $monetary),
                'pipeline_notes'     => $m['pipeline_notes'] ?? '',
                'created_at'         => $m['created_at'] ?? null,
                'recency_days'  => $recencyDay,
                'last_order_at' => $lastOrder,
                'frequency'     => $freq,
                'monetary'      => $monetary,
                'aov'           => $freq > 0 ? (int) round($monetary / $freq) : 0,
                'r_score'       => $rScore,
                'f_score'       => $fScore,
                'm_score'       => $mScore,
                'rfm_total'     => $totalScore,
                'segment_key'   => $segKey,
                'segment_label' => $segMeta['label'],
                'segment_tone'  => $segMeta['tone'],
                'segment_color' => $segMeta['color'],
                'segment_action'=> $segMeta['action'],
                'tier'          => $tierInfo,
            ];
        }

        usort($result, static function (array $a, array $b): int {
            if ($b['rfm_total'] !== $a['rfm_total']) {
                return $b['rfm_total'] <=> $a['rfm_total'];
            }
            return $b['monetary'] <=> $a['monetary'];
        });

        return $result;
    }

    public static function deriveCategory(int $freq, int $monetary): string
    {
        if ($monetary >= 350000 || $freq >= 8) {
            return 'VIP';
        }
        if ($freq >= 3 || $monetary >= 120000) {
            return 'Loyal';
        }
        return 'Baru';
    }

    public static function derivePipelineStage(int $freq, int $monetary): string
    {
        if ($freq >= 3 || $monetary >= 120000) {
            return 'loyal';
        }
        if ($freq >= 1) {
            return 'deal';
        }
        return 'prospek';
    }

    public function getCustomerProfile(int $memberId): ?array
    {
        foreach ($this->getCustomerMatrix() as $row) {
            if ((int) $row['member_id'] === $memberId) {
                return $row;
            }
        }
        return null;
    }

    /**
     * Distribusi segmen RFM untuk grafik donut Chart.js.
     */
    public function getSegmentDistribution(?array $matrix = null): array
    {
        $matrix ??= $this->getCustomerMatrix();
        $counts = [];
        foreach (self::SEGMENTS as $key => $meta) {
            $counts[$key] = [
                'key'   => $key,
                'label' => $meta['label'],
                'color' => $meta['color'],
                'tone'  => $meta['tone'],
                'count' => 0,
            ];
        }

        foreach ($matrix as $row) {
            $k = $row['segment_key'];
            if (isset($counts[$k])) {
                $counts[$k]['count']++;
            }
        }

        return array_values($counts);
    }

    /**
     * Gamifikasi PBL Leaderboard (diurutkan berdasarkan Poin lalu Total Belanja).
     */
    public function getLeaderboard(int $limit = 10, ?array $matrix = null): array
    {
        $matrix ??= $this->getCustomerMatrix();
        usort($matrix, static function (array $a, array $b): int {
            if ($b['poin'] !== $a['poin']) {
                return $b['poin'] <=> $a['poin'];
            }
            return $b['monetary'] <=> $a['monetary'];
        });

        return array_slice($matrix, 0, $limit);
    }

    /**
     * Ringkasan KPI Eksekutif Owner (12 KPI + Arus Kas + Piutang + Expired Alert).
     */
    public function getOwnerKpis(?array $matrix = null): array
    {
        $matrix ??= $this->getCustomerMatrix();
        $tahun    = (int) date('Y');
        $bulan    = (int) date('n');
        $startBln = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
        $endBln   = date('Y-m-t 23:59:59');

        $omzetBulanRow = $this->db->table('pesanan')
            ->select('COALESCE(SUM(total), 0) AS omzet, COUNT(*) AS trx')
            ->where('status', 'Selesai')
            ->where('created_at >=', $startBln)
            ->where('created_at <=', $endBln)
            ->get()
            ->getRowArray();

        $allCompletedRow = $this->db->table('pesanan')
            ->select('COALESCE(SUM(total), 0) AS total_omzet, COUNT(*) AS total_trx')
            ->where('status', 'Selesai')
            ->get()
            ->getRowArray();

        $omzetBulan = (int) ($omzetBulanRow['omzet'] ?? 0);
        $targetBln  = (new TargetPenjualanModel())->getTargetFor($tahun, $bulan);
        $persenTgt  = $targetBln > 0 ? round(($omzetBulan / $targetBln) * 100, 1) : 0;

        $totalOmzet = (int) ($allCompletedRow['total_omzet'] ?? 0);
        $totalTrx   = (int) ($allCompletedRow['total_trx'] ?? 0);
        $aov        = $totalTrx > 0 ? (int) round($totalOmzet / $totalTrx) : 0;

        $totalMembers = count($matrix);
        $repeatCount  = 0;
        $rfmSum       = 0;
        foreach ($matrix as $row) {
            if ($row['frequency'] >= 2) {
                $repeatCount++;
            }
            $rfmSum += (int) $row['rfm_total'];
        }
        $repeatRate = $totalMembers > 0 ? round(($repeatCount / $totalMembers) * 100, 1) : 0;
        $avgRfm     = $totalMembers > 0 ? round($rfmSum / $totalMembers, 1) : 0;

        $pendingVerif = (int) $this->db->table('pesanan')
            ->where('status_bayar', 'unpaid')
            ->whereIn('pembayaran', ['transfer', 'qris'])
            ->where('status !=', 'Dibatalkan')
            ->countAllResults();

        $lowStockCount = (int) $this->db->table('produk')
            ->where('aktif', 'Y')
            ->where('stok <= min_stok', null, false)
            ->countAllResults();

        $expSoonCount = (int) $this->db->table('produk')
            ->where('aktif', 'Y')
            ->where('tanggal_expired IS NOT NULL', null, false)
            ->where('tanggal_expired <=', date('Y-m-d', strtotime('+14 days')))
            ->countAllResults();

        $activeCartCount = (int) $this->db->table('keranjang_aktif')
            ->where('jumlah_item >', 0)
            ->countAllResults();

        $ratingSummary = (new UlasanPesananModel())->getSummary();
        $hutangSummary = (new HutangPelangganModel())->getSummary();
        $kasBulanIni   = (new ArusKasModel())->getSummary(date('Y-m-01'), date('Y-m-t'));

        return [
            'omzet_bulan_ini'      => $omzetBulan,
            'target_bulan_ini'     => $targetBln,
            'pencapaian_target'    => $persenTgt,
            'trx_bulan_ini'        => (int) ($omzetBulanRow['trx'] ?? 0),
            'total_omzet'          => $totalOmzet,
            'total_trx_selesai'    => $totalTrx,
            'aov'                  => $aov,
            'pelanggan_aktif'      => $totalMembers,
            'repeat_rate'          => $repeatRate,
            'avg_rfm'              => $avgRfm,
            'rating_rata_rata'     => $ratingSummary['rata_rata'],
            'rating_total'         => $ratingSummary['total'],
            'menunggu_verifikasi'  => $pendingVerif,
            'stok_menipis'         => $lowStockCount,
            'produk_expired_alert' => $expSoonCount,
            'keranjang_aktif'      => $activeCartCount,
            'total_piutang_bon'    => $hutangSummary['total_sisa_hutang'],
            'bon_overdue_count'    => $hutangSummary['jumlah_overdue'],
            'bon_aktif_count'      => $hutangSummary['jumlah_aktif'],
            'kas_masuk_bulan'      => $kasBulanIni['total_masuk'],
            'kas_keluar_bulan'     => $kasBulanIni['total_keluar'],
            'estimasi_laba_bulan'  => $kasBulanIni['saldo_bersih'],
        ];
    }

    /**
     * 4 Indikator Analisis Pelanggan & Penjualan Utama.
     */
    public function getExecutiveIndicators(?array $matrix = null): array
    {
        $matrix ??= $this->getCustomerMatrix();
        $monthStart = date('Y-m-01 00:00:00');
        $monthEnd   = date('Y-m-t 23:59:59');

        $newMembersMonth = (int) $this->db->table('members')
            ->where('created_at >=', $monthStart)
            ->where('created_at <=', $monthEnd)
            ->countAllResults();

        $activeSorted = $matrix;
        usort($activeSorted, static function (array $a, array $b): int {
            if ((int) $b['frequency'] !== (int) $a['frequency']) {
                return (int) $b['frequency'] <=> (int) $a['frequency'];
            }
            return (int) $b['monetary'] <=> (int) $a['monetary'];
        });
        $mostActive = array_slice(array_filter($activeSorted, static fn ($m) => (int) $m['frequency'] > 0), 0, 5);

        $topProducts = $this->db->table('pesanan_item pi')
            ->select('pi.produk_id, pi.nmproduk, SUM(pi.qty) AS total_qty, SUM(pi.subtotal_item) AS total_omzet')
            ->join('pesanan p', 'p.id = pi.pesanan_id', 'inner')
            ->where('p.status', 'Selesai')
            ->groupBy('pi.produk_id, pi.nmproduk')
            ->orderBy('total_qty', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $cutoff30 = strtotime('-30 days');
        $inactive = [];
        foreach ($matrix as $row) {
            if ($row['recency_days'] !== null && (int) $row['recency_days'] >= 30) {
                $inactive[] = $row;
            } elseif ($row['recency_days'] === null && ! empty($row['created_at'])) {
                $createdTs = strtotime((string) $row['created_at']);
                if ($createdTs !== false && $createdTs <= $cutoff30) {
                    $inactive[] = $row;
                }
            }
        }
        usort($inactive, static fn ($a, $b) => ((int) ($b['recency_days'] ?? 999)) <=> ((int) ($a['recency_days'] ?? 999)));

        return [
            'pelanggan_baru_bulan_ini' => $newMembersMonth,
            'pelanggan_paling_aktif'   => $mostActive,
            'produk_paling_laku'       => $topProducts,
            'pelanggan_pasif_30_hari'  => array_slice($inactive, 0, 8),
            'total_pasif_30_hari'      => count($inactive),
        ];
    }

    public function getLaporanPenjualan(string $startDate, string $endDate, string $channel = 'all'): array
    {
        $start = $startDate . ' 00:00:00';
        $end   = $endDate . ' 23:59:59';

        $builder = $this->db->table('pesanan p')
            ->select('p.*, m.username AS member_username')
            ->join('members m', 'm.id = p.member_id', 'left')
            ->where('p.status', 'Selesai')
            ->where('p.created_at >=', $start)
            ->where('p.created_at <=', $end);

        if (in_array($channel, ['online', 'kasir'], true)) {
            $builder->where('p.channel', $channel);
        }

        $orders = $builder->orderBy('p.created_at', 'DESC')->get()->getResultArray();

        $totalBruto  = 0;
        $totalDiskon = 0;
        $totalNetto  = 0;
        $onlineOmzet = 0;
        $kasirOmzet  = 0;

        foreach ($orders as $o) {
            $totalBruto  += (int) ($o['subtotal'] ?? 0);
            $totalDiskon += (int) ($o['diskon'] ?? 0);
            $net          = (int) ($o['total'] ?? 0);
            $totalNetto  += $net;
            if (($o['channel'] ?? '') === 'kasir') {
                $kasirOmzet += $net;
            } else {
                $onlineOmzet += $net;
            }
        }

        $topBuilder = $this->db->table('pesanan_item pi')
            ->select('pi.nmproduk, SUM(pi.qty) AS total_qty, SUM(pi.subtotal_item) AS total_omzet')
            ->join('pesanan p', 'p.id = pi.pesanan_id', 'inner')
            ->where('p.status', 'Selesai')
            ->where('p.created_at >=', $start)
            ->where('p.created_at <=', $end);
        if (in_array($channel, ['online', 'kasir'], true)) {
            $topBuilder->where('p.channel', $channel);
        }
        $topProducts = $topBuilder->groupBy('pi.nmproduk')
            ->orderBy('total_omzet', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return [
            'orders'       => $orders,
            'count'        => count($orders),
            'total_bruto'  => $totalBruto,
            'total_diskon' => $totalDiskon,
            'total_netto'  => $totalNetto,
            'online_omzet' => $onlineOmzet,
            'kasir_omzet'  => $kasirOmzet,
            'top_products' => $topProducts,
        ];
    }
}
