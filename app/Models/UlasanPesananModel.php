<?php

namespace App\Models;

use CodeIgniter\Model;

class UlasanPesananModel extends Model
{
    protected $table         = 'ulasan_pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pesanan_id',
        'member_id',
        'rating',
        'ulasan',
        'balasan_admin',
        'dibalas_oleh',
        'role_pembalas',
        'replied_at',
        'created_at',
    ];

    public function getListWithDetails(int $limit = 60, ?int $bintang = null, bool $belumDibalas = false): array
    {
        $builder = $this->select('ulasan_pesanan.*, members.nama AS member_nama, members.username AS member_username, pesanan.kode_invoice, pesanan.total AS pesanan_total, users.nama AS nama_pembalas')
            ->join('members', 'members.id = ulasan_pesanan.member_id', 'left')
            ->join('pesanan', 'pesanan.id = ulasan_pesanan.pesanan_id', 'left')
            ->join('users', 'users.id = ulasan_pesanan.dibalas_oleh', 'left');

        if ($bintang !== null && $bintang >= 1 && $bintang <= 5) {
            $builder->where('ulasan_pesanan.rating', $bintang);
        }
        if ($belumDibalas) {
            $builder->groupStart()
                ->where('ulasan_pesanan.balasan_admin IS NULL', null, false)
                ->orWhere('ulasan_pesanan.balasan_admin', '')
                ->groupEnd();
        }

        return $builder->orderBy('ulasan_pesanan.id', 'DESC')->findAll($limit);
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function simpanBalasanDanNotif(int $ulasanId, int $staffId, string $role, string $teks): array
    {
        $clean = trim($teks);
        if ($clean === '') {
            return ['ok' => false, 'message' => 'Teks balasan tidak boleh kosong.'];
        }

        $row = $this->find($ulasanId);
        if (! $row) {
            return ['ok' => false, 'message' => 'Ulasan tidak ditemukan.'];
        }

        $this->update($ulasanId, [
            'balasan_admin' => $clean,
            'dibalas_oleh'  => $staffId,
            'role_pembalas' => $role,
            'replied_at'    => date('Y-m-d H:i:s'),
        ]);

        if (! empty($row['member_id'])) {
            $pesanan = (new PesananModel())->find((int) $row['pesanan_id']);
            $inv     = $pesanan['kode_invoice'] ?? ('#' . $row['pesanan_id']);
            (new NotifikasiModel())->notifyMember(
                (int) $row['member_id'],
                'Ulasan Anda Dibalas (' . $inv . ')',
                'Staff Warung Kembar membalas ulasan Anda: "' . mb_substr($clean, 0, 100) . '"',
                site_url('pesanan/' . (int) $row['pesanan_id'] . '#ulasan'),
                'info'
            );
        }

        return ['ok' => true, 'message' => 'Balasan ulasan tersimpan dan notifikasi dikirim ke pelanggan.'];
    }

    public function getSummary(): array
    {
        $row = $this->db->table($this->table)
            ->select('COUNT(*) AS total, COALESCE(AVG(rating), 0) AS rata_rata')
            ->get()
            ->getRowArray();

        $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $distRows = $this->db->table($this->table)
            ->select('rating, COUNT(*) AS cnt')
            ->groupBy('rating')
            ->get()
            ->getResultArray();
        foreach ($distRows as $d) {
            $r = (int) $d['rating'];
            if (isset($dist[$r])) {
                $dist[$r] = (int) $d['cnt'];
            }
        }

        return [
            'total'     => (int) ($row['total'] ?? 0),
            'rata_rata' => round((float) ($row['rata_rata'] ?? 0), 2),
            'dist'      => $dist,
        ];
    }
}
