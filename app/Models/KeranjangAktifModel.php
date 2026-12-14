<?php

namespace App\Models;

use CodeIgniter\Model;

class KeranjangAktifModel extends Model
{
    protected $table         = 'keranjang_aktif';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'member_id',
        'cart_json',
        'jumlah_item',
        'subtotal',
        'updated_at',
    ];

    public function syncForMember(int $memberId, array $items): void
    {
        if ($memberId <= 0) {
            return;
        }

        if (empty($items)) {
            $this->where('member_id', $memberId)->delete();
            return;
        }

        $jumlahItem = 0;
        $subtotal   = 0;
        foreach ($items as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $hrg = max(0, (int) ($item['harga'] ?? 0));
            $jumlahItem += $qty;
            $subtotal   += $qty * $hrg;
        }

        $payload = [
            'member_id'   => $memberId,
            'cart_json'   => json_encode(array_values($items), JSON_UNESCAPED_UNICODE),
            'jumlah_item' => $jumlahItem,
            'subtotal'    => $subtotal,
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $existing = $this->where('member_id', $memberId)->first();
        if ($existing) {
            $this->update($existing['id'], $payload);
        } else {
            $this->insert($payload);
        }
    }

    public function getActiveCartsWithMembers(): array
    {
        $rows = $this->select('keranjang_aktif.*, members.nama AS member_nama, members.username AS member_username, members.no_hp AS member_no_hp, members.email AS member_email')
            ->join('members', 'members.id = keranjang_aktif.member_id', 'inner')
            ->where('keranjang_aktif.jumlah_item >', 0)
            ->orderBy('keranjang_aktif.updated_at', 'DESC')
            ->findAll();

        foreach ($rows as &$row) {
            $decoded = json_decode((string) ($row['cart_json'] ?? '[]'), true);
            $row['items'] = is_array($decoded) ? $decoded : [];
        }
        unset($row);

        return $rows;
    }
}
