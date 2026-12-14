<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilTokoModel extends Model
{
    protected $table         = 'profil_toko';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_toko',
        'nama_pemilik',
        'nmid',
        'alamat',
        'maps_url',
        'jam_buka',
        'no_wa',
        'contact_email',
        'contact_instagram',
        'rekening_json',
        'qris_image',
        'foto_outlet',
        'foto_owner',
        'foto_suasana',
        'sejarah_singkat',
        'visi_misi',
        'rfm_config_json',
        'automation_config_json',
        'updated_at',
    ];

    public static function defaultRfmConfig(): array
    {
        return [
            'recency'   => ['s5' => 7, 's4' => 14, 's3' => 30, 's2' => 60],
            'frequency' => ['s5' => 8, 's4' => 5, 's3' => 3, 's2' => 2],
            'monetary'  => ['s5' => 500000, 's4' => 250000, 's3' => 100000, 's2' => 40000],
        ];
    }

    public static function defaultAutomationConfig(): array
    {
        return [
            'enabled'                  => true,
            'inactive_days'            => 30,
            'birthday_enabled'         => true,
            'birthday_voucher_code'    => 'KEMBAR10',
            'winback_enabled'          => true,
            'winback_voucher_code'     => 'WINBACK10K',
            'payment_reminder_enabled' => true,
            'smtp_enabled'             => false,
            'smtp_host'                => 'smtp.gmail.com',
            'smtp_port'                => 587,
            'smtp_crypto'              => 'tls',
            'smtp_user'                => '',
            'smtp_pass'                => '',
            'from_name'                => 'Warung Kembar',
            'from_email'               => 'halo@warungkembar.id',
            'last_daily_run'           => '',
        ];
    }

    public function getAutomationConfig(): array
    {
        $profil  = $this->getProfil();
        $decoded = json_decode((string) ($profil['automation_config_json'] ?? ''), true);
        return array_merge(self::defaultAutomationConfig(), is_array($decoded) ? $decoded : []);
    }

    /**
     * Semua data rekening placeholder menggunakan 'xyz' agar bisa langsung diubah oleh client.
     */
    public static function defaultRekening(): array
    {
        return [
            ['kode' => 'bri', 'bank' => 'Bank BRI', 'nomor' => 'xyz', 'atas_nama' => 'xyz'],
            ['kode' => 'bca', 'bank' => 'Bank BCA', 'nomor' => 'xyz', 'atas_nama' => 'xyz'],
            ['kode' => 'mandiri', 'bank' => 'Bank Mandiri', 'nomor' => 'xyz', 'atas_nama' => 'xyz'],
        ];
    }

    public function getProfil(): array
    {
        $row = $this->first();
        if (! $row) {
            return [
                'id'              => 1,
                'nama_toko'       => 'Warung Kembar',
                'nama_pemilik'    => 'xyz',
                'nmid'            => 'xyz',
                'alamat'          => 'xyz',
                'maps_url'        => 'xyz',
                'jam_buka'          => 'xyz',
                'no_wa'             => 'xyz',
                'contact_email'     => 'halo@warungkembar.id',
                'contact_instagram' => '@warungkembar.id',
                'rekening_json'     => json_encode(self::defaultRekening(), JSON_UNESCAPED_UNICODE),
                'qris_image'      => 'uploads/toko/qris.svg',
                'foto_outlet'     => 'uploads/toko/doc-outlet.svg',
                'foto_owner'      => 'uploads/toko/doc-owner.svg',
                'foto_suasana'    => 'uploads/toko/doc-suasana.svg',
                'sejarah_singkat' => 'xyz',
                'visi_misi'       => 'xyz',
                'rfm_config_json' => json_encode(self::defaultRfmConfig()),
            ];
        }

        return $row;
    }

    public function getRfmConfig(): array
    {
        $profil  = $this->getProfil();
        $decoded = json_decode((string) ($profil['rfm_config_json'] ?? ''), true);
        if (! is_array($decoded) || empty($decoded['recency']) || empty($decoded['frequency']) || empty($decoded['monetary'])) {
            return self::defaultRfmConfig();
        }
        return $decoded;
    }
}
