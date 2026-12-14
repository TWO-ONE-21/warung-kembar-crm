<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananItemModel extends Model
{
    protected $table         = 'pesanan_item';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pesanan_id',
        'produk_id',
        'nmproduk',
        'harga',
        'qty',
        'subtotal_item',
        'catatan_item',
    ];
}
