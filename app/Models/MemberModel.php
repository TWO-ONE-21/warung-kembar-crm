<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table         = 'members';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama',
        'username',
        'email',
        'no_hp',
        'alamat',
        'tanggal_lahir',
        'password',
        'poin',
        'limit_bon',
        'kategori_pelanggan',
        'pipeline_stage',
        'pipeline_notes',
    ];

    public function findByIdentifier(string $identifier): ?array
    {
        $key = trim($identifier);
        if ($key === '') {
            return null;
        }
        return $this->groupStart()
            ->where('username', $key)
            ->orWhere('email', $key)
            ->groupEnd()
            ->first();
    }

    public function getCustomers(): array
    {
        return $this->orderBy('nama', 'ASC')->findAll();
    }

    public function addPoints(int $memberId, int $delta): void
    {
        if ($memberId <= 0 || $delta === 0) {
            return;
        }
        $member = $this->find($memberId);
        if (! $member) {
            return;
        }
        $next = max(0, (int) ($member['poin'] ?? 0) + $delta);
        $this->update($memberId, ['poin' => $next]);
    }
}
