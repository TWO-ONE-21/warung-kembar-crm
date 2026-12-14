<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama',
        'username',
        'email',
        'no_hp',
        'role',
        'password',
        'aktif',
        'last_login_at',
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

    public function getStaffAccounts(): array
    {
        return $this->orderBy("FIELD(role, 'owner', 'admin', 'cs')", '', false)
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    public function getActiveStaff(array $roles = ['owner', 'admin', 'cs']): array
    {
        return $this->whereIn('role', $roles)
            ->where('aktif', 'Y')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }
}
