<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kdproduk',
        'nmproduk',
        'kategori',
        'satuan',
        'harga_beli',
        'harga',
        'stok',
        'min_stok',
        'tanggal_expired',
        'deskripsi',
        'gambar',
        'aktif',
    ];

    public function getProdukPublik(?string $keyword = null, ?string $kategori = null, int $limit = 0): array
    {
        $builder = $this->where('aktif', 'Y');

        if ($kategori !== null && $kategori !== '' && $kategori !== 'semua') {
            $builder->where('kategori', $kategori);
        }

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $builder->groupStart()
                ->like('nmproduk', $kw)
                ->orLike('kategori', $kw)
                ->orLike('kdproduk', $kw)
                ->orLike('deskripsi', $kw)
                ->groupEnd();
        }

        $builder->orderBy('stok > 0', 'DESC', false)->orderBy('id', 'DESC');

        if ($limit > 0) {
            return $builder->findAll($limit);
        }
        return $builder->findAll();
    }

    public function getAdminList(string $filter = 'semua', string $kategori = 'semua', string $keyword = ''): array
    {
        $builder = $this->builder();

        if ($kategori !== '' && $kategori !== 'semua') {
            $builder->where('kategori', $kategori);
        }
        if ($filter === 'low_stock') {
            $builder->where('stok <= min_stok', null, false);
        } elseif ($filter === 'expired') {
            $batas = date('Y-m-d', strtotime('+14 days'));
            $builder->where('tanggal_expired IS NOT NULL', null, false)
                ->where('tanggal_expired <=', $batas);
        } elseif ($filter === 'nonaktif') {
            $builder->where('aktif', 'N');
        }

        if (trim($keyword) !== '') {
            $kw = trim($keyword);
            $builder->groupStart()
                ->like('nmproduk', $kw)
                ->orLike('kdproduk', $kw)
                ->orLike('kategori', $kw)
                ->groupEnd();
        }

        return $builder->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function getProdukTerkait(int $excludeId, ?string $kategori = null, int $limit = 4): array
    {
        $builder = $this->where('aktif', 'Y')->where('id !=', $excludeId);
        if ($kategori) {
            $builder->orderBy('CASE WHEN kategori = ' . $this->db->escape($kategori) . ' THEN 0 ELSE 1 END', 'ASC', false);
        }
        return $builder->orderBy('id', 'DESC')->findAll($limit);
    }

    public function getLowStockProducts(int $limit = 20): array
    {
        return $this->where('aktif', 'Y')
            ->where('stok <= min_stok', null, false)
            ->orderBy('stok', 'ASC')
            ->findAll($limit);
    }

    /**
     * Mengambil produk yang sudah kedaluwarsa atau akan kedaluwarsa dalam N hari ke depan.
     */
    public function getExpiringOrExpiredProducts(int $withinDays = 14, int $limit = 30): array
    {
        $batas = date('Y-m-d', strtotime('+' . $withinDays . ' days'));
        return $this->where('aktif', 'Y')
            ->where('tanggal_expired IS NOT NULL', null, false)
            ->where('tanggal_expired <=', $batas)
            ->orderBy('tanggal_expired', 'ASC')
            ->findAll($limit);
    }

    public function kurangiStok(int $produkId, int $qty): void
    {
        if ($produkId <= 0 || $qty <= 0) {
            return;
        }
        $produk = $this->find($produkId);
        if (! $produk) {
            return;
        }
        $sisa = max(0, (int) ($produk['stok'] ?? 0) - $qty);
        $this->update($produkId, ['stok' => $sisa]);
    }

    public function tambahStok(int $produkId, int $qty, ?string $expiredBaru = null, ?int $hargaBeli = null): void
    {
        if ($produkId <= 0 || $qty <= 0) {
            return;
        }
        $produk = $this->find($produkId);
        if (! $produk) {
            return;
        }
        $update = ['stok' => (int) ($produk['stok'] ?? 0) + $qty];
        if ($expiredBaru !== null && trim($expiredBaru) !== '') {
            $update['tanggal_expired'] = $expiredBaru;
        }
        if ($hargaBeli !== null && $hargaBeli > 0) {
            $update['harga_beli'] = $hargaBeli;
        }
        $this->update($produkId, $update);
    }
}
