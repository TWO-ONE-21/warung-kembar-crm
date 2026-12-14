<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table         = 'notifikasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'recipient_role',
        'recipient_id',
        'judul',
        'pesan',
        'link_url',
        'tipe',
        'is_read',
        'created_at',
    ];

    public function notifyRole(string $role, string $judul, string $pesan, string $linkUrl = '', string $tipe = 'info'): void
    {
        $this->insert([
            'recipient_role' => $role,
            'recipient_id'   => null,
            'judul'          => mb_substr($judul, 0, 140),
            'pesan'          => mb_substr($pesan, 0, 255),
            'link_url'       => $linkUrl,
            'tipe'           => $tipe,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function notifyStaff(string $judul, string $pesan, string $adminLink = '', string $ownerLink = '', string $tipe = 'info', ?string $csLink = null): void
    {
        $this->notifyRole('admin', $judul, $pesan, $adminLink, $tipe);
        $this->notifyRole('owner', $judul, $pesan, $ownerLink !== '' ? $ownerLink : $adminLink, $tipe);
        if ($csLink !== null) {
            $this->notifyRole('cs', $judul, $pesan, $csLink, $tipe);
        }
    }

    public function notifyMember(int $memberId, string $judul, string $pesan, string $linkUrl = '', string $tipe = 'info'): void
    {
        if ($memberId <= 0) {
            return;
        }
        $this->insert([
            'recipient_role' => 'member',
            'recipient_id'   => $memberId,
            'judul'          => mb_substr($judul, 0, 140),
            'pesan'          => mb_substr($pesan, 0, 255),
            'link_url'       => $linkUrl,
            'tipe'           => $tipe,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function getForUser(string $role, ?int $userId = null, int $limit = 15): array
    {
        $builder = $this->where('recipient_role', $role);
        if ($role === 'member') {
            $builder->where('recipient_id', (int) $userId);
        } elseif ($userId !== null) {
            $builder->groupStart()
                ->where('recipient_id IS NULL', null, false)
                ->orWhere('recipient_id', $userId)
                ->groupEnd();
        }

        return $builder->orderBy('id', 'DESC')->findAll($limit);
    }

    public function countUnread(string $role, ?int $userId = null): int
    {
        $builder = $this->where('recipient_role', $role)->where('is_read', 0);
        if ($role === 'member') {
            $builder->where('recipient_id', (int) $userId);
        } elseif ($userId !== null) {
            $builder->groupStart()
                ->where('recipient_id IS NULL', null, false)
                ->orWhere('recipient_id', $userId)
                ->groupEnd();
        }
        return (int) $builder->countAllResults();
    }

    public function markReadFor(int $id, string $role, ?int $userId = null): void
    {
        $builder = $this->where('id', $id)->where('recipient_role', $role);
        if ($role === 'member') {
            $builder->where('recipient_id', (int) $userId);
        }
        $builder->set(['is_read' => 1])->update();
    }

    public function markAllReadFor(string $role, ?int $userId = null): void
    {
        $builder = $this->where('recipient_role', $role)->where('is_read', 0);
        if ($role === 'member') {
            $builder->where('recipient_id', (int) $userId);
        }
        $builder->set(['is_read' => 1])->update();
    }

    public function pushStokMenipis(array $produk): void
    {
        $stok    = (int) ($produk['stok'] ?? 0);
        $minStok = (int) ($produk['min_stok'] ?? 5);
        if ($stok > $minStok) {
            return;
        }
        $nama = (string) ($produk['nmproduk'] ?? 'Produk');
        $sat  = (string) ($produk['satuan'] ?? 'pcs');
        $this->notifyStaff(
            'Stok Menipis: ' . $nama,
            $nama . ' tersisa ' . $stok . ' ' . $sat . ' (batas min. ' . $minStok . '). Segera lakukan kulakan.',
            site_url('admin/produk?filter=low_stock'),
            site_url('owner/produk?filter=low_stock'),
            'warning'
        );
    }
}
