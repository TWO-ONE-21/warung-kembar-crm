<?php

namespace App\Models;

use CodeIgniter\Model;

class HutangPembayaranModel extends Model
{
    protected $table         = 'hutang_pembayaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'hutang_id',
        'nominal',
        'metode',
        'tanggal_bayar',
        'catatan',
        'dicatat_oleh',
        'created_at',
    ];
}
