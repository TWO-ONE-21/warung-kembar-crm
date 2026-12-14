<?php

namespace App\Models;

use CodeIgniter\Model;

class ArusKasModel extends Model
{
    protected $table         = 'arus_kas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'tanggal',
        'jenis',
        'kategori',
        'referensi_kode',
        'keterangan',
        'nominal',
        'dicatat_oleh',
        'created_at',
    ];

    public const KATEGORI_LABELS = [
        'penjualan'     => 'Penjualan Warung',
        'pelunasan_bon' => 'Pelunasan / Cicilan Bon',
        'kulakan'       => 'Belanja Stok (Kulakan)',
        'operasional'   => 'Operasional Warung',
        'lainnya'       => 'Lainnya',
    ];

    public function catat(
        string $jenis,
        string $kategori,
        int $nominal,
        string $keterangan,
        ?string $referensiKode = null,
        ?int $dicatatOleh = null,
        ?string $tanggal = null
    ): void {
        if ($nominal <= 0) {
            return;
        }
        $this->insert([
            'tanggal'        => $tanggal ?: date('Y-m-d'),
            'jenis'          => $jenis === 'keluar' ? 'keluar' : 'masuk',
            'kategori'       => $kategori,
            'referensi_kode' => $referensiKode,
            'keterangan'     => mb_substr($keterangan, 0, 255),
            'nominal'        => $nominal,
            'dicatat_oleh'   => $dicatatOleh,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function getFilteredList(?string $dari = null, ?string $sampai = null, ?string $jenis = null, int $limit = 150): array
    {
        $builder = $this->select('arus_kas.*, users.nama AS nama_petugas')
            ->join('users', 'users.id = arus_kas.dicatat_oleh', 'left');

        if ($dari) {
            $builder->where('arus_kas.tanggal >=', $dari);
        }
        if ($sampai) {
            $builder->where('arus_kas.tanggal <=', $sampai);
        }
        if ($jenis && in_array($jenis, ['masuk', 'keluar'], true)) {
            $builder->where('arus_kas.jenis', $jenis);
        }

        return $builder->orderBy('arus_kas.tanggal', 'DESC')
            ->orderBy('arus_kas.id', 'DESC')
            ->findAll($limit);
    }

    public function getSummary(?string $dari = null, ?string $sampai = null): array
    {
        $base = $this->db->table($this->table);
        if ($dari) {
            $base->where('tanggal >=', $dari);
        }
        if ($sampai) {
            $base->where('tanggal <=', $sampai);
        }

        $rows = $base->select('jenis, kategori, COALESCE(SUM(nominal), 0) AS total')
            ->groupBy(['jenis', 'kategori'])
            ->get()
            ->getResultArray();

        $totalMasuk   = 0;
        $totalKeluar  = 0;
        $perKategori  = [
            'penjualan'     => 0,
            'pelunasan_bon' => 0,
            'kulakan'       => 0,
            'operasional'   => 0,
            'lainnya'       => 0,
        ];

        foreach ($rows as $row) {
            $nom = (int) $row['total'];
            if ($row['jenis'] === 'masuk') {
                $totalMasuk += $nom;
            } else {
                $totalKeluar += $nom;
            }
            $kat = (string) $row['kategori'];
            $perKategori[$kat] = ($perKategori[$kat] ?? 0) + $nom;
        }

        return [
            'total_masuk'  => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_bersih' => $totalMasuk - $totalKeluar,
            'per_kategori' => $perKategori,
        ];
    }
}
