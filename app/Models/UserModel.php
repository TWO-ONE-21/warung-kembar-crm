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
}
