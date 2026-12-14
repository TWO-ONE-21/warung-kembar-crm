<?php

namespace App\Models;

use CodeIgniter\Model;

class KulakanStokModel extends Model
{
    protected $table         = 'kulakan_stok';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode_kulakan',
        'produk_id',
        'nama_barang',
        'supplier',
        'qty',
        'satuan',
        'harga_satuan',
        'total_biaya',
        'tanggal_kulakan',
        'tanggal_expired_baru',
        'catatan',
        'dicatat_oleh',
        'created_at',
    ];

    public function generateKodeKulakan(): string
    {
        $prefix = 'KLK-' . date('Ymd') . '-';
        $count  = $this->like('kode_kulakan', $prefix, 'after')->countAllResults();
        do {
            $count++;
            $kode = $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
        } while ($this->where('kode_kulakan', $kode)->countAllResults() > 0);

        return $kode;
    }

    public function getListWithProduk(?string $dari = null, ?string $sampai = null, int $limit = 100): array
    {
        $builder = $this->select('kulakan_stok.*, produk.kdproduk, produk.nmproduk AS produk_nama, users.nama AS nama_petugas')
            ->join('produk', 'produk.id = kulakan_stok.produk_id', 'left')
            ->join('users', 'users.id = kulakan_stok.dicatat_oleh', 'left');

        if ($dari) {
            $builder->where('kulakan_stok.tanggal_kulakan >=', $dari);
        }
        if ($sampai) {
            $builder->where('kulakan_stok.tanggal_kulakan <=', $sampai);
        }

        return $builder->orderBy('kulakan_stok.tanggal_kulakan', 'DESC')
            ->orderBy('kulakan_stok.id', 'DESC')
            ->findAll($limit);
    }

    public function getTotalKulakan(?string $dari = null, ?string $sampai = null): int
    {
        $builder = $this->db->table($this->table)->selectSum('total_biaya', 'total');
        if ($dari) {
            $builder->where('tanggal_kulakan >=', $dari);
        }
        if ($sampai) {
            $builder->where('tanggal_kulakan <=', $sampai);
        }
        $row = $builder->get()->getRowArray();
        return (int) ($row['total'] ?? 0);
    }
}
