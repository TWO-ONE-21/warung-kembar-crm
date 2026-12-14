<?php

namespace App\Models;

use CodeIgniter\Model;

class TargetPenjualanModel extends Model
{
    protected $table         = 'target_penjualan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'tahun',
        'bulan',
        'target_nominal',
        'updated_by',
        'updated_at',
    ];

    public const DEFAULT_TARGET = 5000000;

    public function getTargetFor(int $tahun, int $bulan): int
    {
        $row = $this->where(['tahun' => $tahun, 'bulan' => $bulan])->first();
        return $row ? (int) $row['target_nominal'] : self::DEFAULT_TARGET;
    }

    public function upsertTarget(int $tahun, int $bulan, int $nominal, ?int $updatedBy = null): void
    {
        $existing = $this->where(['tahun' => $tahun, 'bulan' => $bulan])->first();
        $data     = [
            'tahun'          => $tahun,
            'bulan'          => $bulan,
            'target_nominal' => max(0, $nominal),
            'updated_by'     => $updatedBy,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $this->update($existing['id'], $data);
        } else {
            $this->insert($data);
        }
    }

    public function getAllOrdered(): array
    {
        return $this->orderBy('tahun', 'DESC')->orderBy('bulan', 'DESC')->findAll(12);
    }
}
