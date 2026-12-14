<?php

namespace App\Models;

use CodeIgniter\Model;

class HutangPelangganModel extends Model
{
    protected $table         = 'hutang_pelanggan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_bon',
        'member_id',
        'pesanan_id',
        'nama_pelanggan',
        'no_hp',
        'rincian_barang',
        'total_hutang',
        'total_dibayar',
        'sisa_hutang',
        'tanggal_hutang',
        'jatuh_tempo',
        'status',
        'catatan',
        'dicatat_oleh',
    ];

    public function generateKodeBon(): string
    {
        $prefix = 'BON-' . date('Ymd') . '-';
        $count  = $this->like('kode_bon', $prefix, 'after')->countAllResults();
        do {
            $count++;
            $kode = $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
        } while ($this->where('kode_bon', $kode)->countAllResults() > 0);

        return $kode;
    }

    public function getFilteredList(array $filters = [], int $limit = 100): array
    {
        $builder = $this->select('hutang_pelanggan.*, members.username AS member_username, pesanan.kode_invoice')
            ->join('members', 'members.id = hutang_pelanggan.member_id', 'left')
            ->join('pesanan', 'pesanan.id = hutang_pelanggan.pesanan_id', 'left');

        $status = (string) ($filters['status'] ?? 'semua');
        $today  = date('Y-m-d');
        $soon   = date('Y-m-d', strtotime('+3 days'));

        if ($status === 'overdue') {
            $builder->where('hutang_pelanggan.status !=', 'lunas')
                ->where('hutang_pelanggan.jatuh_tempo <', $today);
        } elseif ($status === 'jatuh_tempo') {
            $builder->where('hutang_pelanggan.status !=', 'lunas')
                ->where('hutang_pelanggan.jatuh_tempo >=', $today)
                ->where('hutang_pelanggan.jatuh_tempo <=', $soon);
        } elseif ($status === 'aktif') {
            $builder->where('hutang_pelanggan.status !=', 'lunas');
        } elseif (in_array($status, ['belum_lunas', 'dicicil', 'lunas'], true)) {
            $builder->where('hutang_pelanggan.status', $status);
        }

        if (! empty($filters['member_id'])) {
            $builder->where('hutang_pelanggan.member_id', (int) $filters['member_id']);
        }

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('hutang_pelanggan.kode_bon', $q)
                ->orLike('hutang_pelanggan.nama_pelanggan', $q)
                ->orLike('hutang_pelanggan.rincian_barang', $q)
                ->groupEnd();
        }

        return $builder->orderBy("FIELD(hutang_pelanggan.status, 'belum_lunas', 'dicicil', 'lunas')", '', false)
            ->orderBy('hutang_pelanggan.jatuh_tempo', 'ASC')
            ->findAll($limit);
    }

    public function getDetailWithPayments(int $id): ?array
    {
        $row = $this->select('hutang_pelanggan.*, members.username AS member_username, members.email AS member_email, pesanan.kode_invoice')
            ->join('members', 'members.id = hutang_pelanggan.member_id', 'left')
            ->join('pesanan', 'pesanan.id = hutang_pelanggan.pesanan_id', 'left')
            ->where('hutang_pelanggan.id', $id)
            ->first();

        if (! $row) {
            return null;
        }

        $row['pembayaran'] = (new HutangPembayaranModel())
            ->select('hutang_pembayaran.*, users.nama AS nama_petugas')
            ->join('users', 'users.id = hutang_pembayaran.dicatat_oleh', 'left')
            ->where('hutang_id', $id)
            ->orderBy('hutang_pembayaran.id', 'DESC')
            ->findAll();

        return $row;
    }

    public function getDueAndOverdueAlerts(int $withinDays = 3, int $limit = 15): array
    {
        $batas = date('Y-m-d', strtotime('+' . $withinDays . ' days'));
        return $this->where('status !=', 'lunas')
            ->where('jatuh_tempo <=', $batas)
            ->orderBy('jatuh_tempo', 'ASC')
            ->findAll($limit);
    }

    public function getMemberActiveDebt(int $memberId): int
    {
        if ($memberId <= 0) {
            return 0;
        }
        $row = $this->db->table($this->table)
            ->selectSum('sisa_hutang', 'total_sisa')
            ->where('member_id', $memberId)
            ->where('status !=', 'lunas')
            ->get()
            ->getRowArray();

        return (int) ($row['total_sisa'] ?? 0);
    }

    public function getSummary(): array
    {
        $today = date('Y-m-d');
        $soon  = date('Y-m-d', strtotime('+3 days'));

        $aktif = $this->db->table($this->table)
            ->select('COUNT(*) AS cnt, COALESCE(SUM(sisa_hutang), 0) AS total_sisa, COALESCE(SUM(total_hutang), 0) AS total_awal')
            ->where('status !=', 'lunas')
            ->get()
            ->getRowArray();

        $overdue = (int) $this->db->table($this->table)
            ->where('status !=', 'lunas')
            ->where('jatuh_tempo <', $today)
            ->countAllResults();

        $jatuhTempo = (int) $this->db->table($this->table)
            ->where('status !=', 'lunas')
            ->where('jatuh_tempo >=', $today)
            ->where('jatuh_tempo <=', $soon)
            ->countAllResults();

        $lunas = (int) $this->db->table($this->table)
            ->where('status', 'lunas')
            ->countAllResults();

        return [
            'jumlah_aktif'       => (int) ($aktif['cnt'] ?? 0),
            'total_sisa_hutang'  => (int) ($aktif['total_sisa'] ?? 0),
            'total_hutang_aktif' => (int) ($aktif['total_awal'] ?? 0),
            'jumlah_overdue'     => $overdue,
            'jumlah_jatuh_tempo' => $jatuhTempo,
            'jumlah_lunas'       => $lunas,
        ];
    }
}
