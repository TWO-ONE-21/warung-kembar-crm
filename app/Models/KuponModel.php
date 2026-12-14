<?php

namespace App\Models;

use CodeIgniter\Model;

class KuponModel extends Model
{
    protected $table         = 'kupon';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode',
        'judul',
        'deskripsi',
        'jenis',
        'nilai',
        'maks_diskon',
        'min_belanja',
        'kuota',
        'terpakai',
        'target_segment',
        'mulai_tanggal',
        'sampai_tanggal',
        'aktif',
    ];

    public const SEGMENT_LABELS = [
        'all'        => 'Semua Pelanggan',
        'non_member' => 'Khusus Non-Member (Kasir)',
        'champions'  => 'Khusus Champions',
        'loyal'      => 'Khusus Loyal Customers',
        'potential'  => 'Khusus Potential Loyalist',
        'at_risk'    => 'Khusus At Risk',
        'lost'       => 'Khusus Lost / Hibernating',
    ];

    public function getAktifPublik(): array
    {
        $today = date('Y-m-d');
        return $this->where('aktif', 'Y')
            ->groupStart()
                ->where('mulai_tanggal IS NULL', null, false)
                ->orWhere('mulai_tanggal <=', $today)
            ->groupEnd()
            ->groupStart()
                ->where('sampai_tanggal IS NULL', null, false)
                ->orWhere('sampai_tanggal >=', $today)
            ->groupEnd()
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Validasi kupon terhadap subtotal, periode, kuota, dan segmen RFM / Non-Member.
     *
     * @return array{ok: bool, message: string, kupon?: array, diskon?: int}
     */
    public function validateForCheckout(string $kode, int $subtotal, ?string $memberSegment, bool $isMember): array
    {
        $clean = strtoupper(trim($kode));
        if ($clean === '') {
            return ['ok' => false, 'message' => 'Kode voucher belum diisi.'];
        }

        $kupon = $this->where('kode', $clean)->first();
        if (! $kupon || ($kupon['aktif'] ?? 'N') !== 'Y') {
            return ['ok' => false, 'message' => 'Kode voucher tidak ditemukan atau sedang nonaktif.'];
        }

        $today = date('Y-m-d');
        if (! empty($kupon['mulai_tanggal']) && $today < $kupon['mulai_tanggal']) {
            return ['ok' => false, 'message' => 'Voucher belum memasuki masa berlaku.'];
        }
        if (! empty($kupon['sampai_tanggal']) && $today > $kupon['sampai_tanggal']) {
            return ['ok' => false, 'message' => 'Voucher sudah melewati masa berlaku.'];
        }

        $kuota    = (int) ($kupon['kuota'] ?? 0);
        $terpakai = (int) ($kupon['terpakai'] ?? 0);
        if ($kuota > 0 && $terpakai >= $kuota) {
            return ['ok' => false, 'message' => 'Kuota pemakaian voucher sudah habis.'];
        }

        $target = (string) ($kupon['target_segment'] ?? 'all');
        if ($target === 'non_member' && $isMember) {
            return ['ok' => false, 'message' => 'Voucher ini khusus pembeli non-member di Kasir.'];
        }
        if (! in_array($target, ['all', 'non_member'], true)) {
            if (! $isMember) {
                return ['ok' => false, 'message' => 'Voucher ini khusus member (' . (self::SEGMENT_LABELS[$target] ?? $target) . ').'];
            }
            if ($memberSegment !== $target) {
                $labelTarget = self::SEGMENT_LABELS[$target] ?? $target;
                return ['ok' => false, 'message' => 'Voucher ini belum tersedia untuk level akun Anda (' . $labelTarget . ').'];
            }
        }

        $minBelanja = (int) ($kupon['min_belanja'] ?? 0);
        if ($subtotal < $minBelanja) {
            return ['ok' => false, 'message' => 'Minimal belanja untuk voucher ini adalah ' . rupiah($minBelanja) . '.'];
        }

        $diskon = 0;
        if (($kupon['jenis'] ?? 'persen') === 'persen') {
            $diskon = (int) floor($subtotal * ((int) $kupon['nilai'] / 100));
            $maks   = (int) ($kupon['maks_diskon'] ?? 0);
            if ($maks > 0 && $diskon > $maks) {
                $diskon = $maks;
            }
        } else {
            $diskon = (int) ($kupon['nilai'] ?? 0);
        }
        $diskon = min($subtotal, max(0, $diskon));

        return [
            'ok'      => true,
            'message' => 'Voucher ' . $kupon['kode'] . ' berhasil diterapkan (hemat ' . rupiah($diskon) . ').',
            'kupon'   => $kupon,
            'diskon'  => $diskon,
        ];
    }

    public function incrementTerpakai(int $kuponId): void
    {
        if ($kuponId <= 0) {
            return;
        }
        $this->db->table($this->table)
            ->where('id', $kuponId)
            ->set('terpakai', 'terpakai + 1', false)
            ->update();
    }

    public function getEligibleUntukSegmen(string $segmentKey, bool $isMember): array
    {
        $all  = $this->getAktifPublik();
        $list = [];
        foreach ($all as $k) {
            $kuota = (int) ($k['kuota'] ?? 0);
            if ($kuota > 0 && (int) ($k['terpakai'] ?? 0) >= $kuota) {
                continue;
            }
            $target = (string) ($k['target_segment'] ?? 'all');
            if ($target === 'all') {
                $list[] = $k;
            } elseif ($target === 'non_member' && ! $isMember) {
                $list[] = $k;
            } elseif ($isMember && $target === $segmentKey) {
                $list[] = $k;
            }
        }
        return $list;
    }
}
