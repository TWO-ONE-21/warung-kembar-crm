<?php

namespace App\Models;

use CodeIgniter\Model;

class OmnichannelMessageModel extends Model
{
    public const CHANNELS = [
        'live_chat'    => 'Live Chat Web',
        'contact_form' => 'Form Kontak Web',
        'whatsapp'     => 'WhatsApp',
        'instagram'    => 'Instagram',
        'email'        => 'Email',
    ];

    public const STATUSES = [
        'baru'           => 'Baru',
        'dibaca'         => 'Dibaca',
        'dibalas'        => 'Dibalas',
        'tiket_komplain' => 'Dijadikan Tiket Komplain',
    ];

    protected $table          = 'omnichannel_messages';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $allowedFields  = [
        'member_id',
        'session_key',
        'channel',
        'sender_name',
        'sender_email',
        'sender_phone',
        'sender_handle',
        'subject',
        'message',
        'status',
        'reply_text',
        'replied_by',
        'replied_at',
        'converted_complaint_id',
    ];

    public function getFilteredList(array $filters = [], int $limit = 120): array
    {
        $builder = $this->db->table($this->table . ' om')
            ->select('om.*, m.nama AS member_nama, m.kategori_pelanggan, u.nama AS staff_nama, c.nomor_tiket')
            ->join('members m', 'm.id = om.member_id', 'left')
            ->join('users u', 'u.id = om.replied_by', 'left')
            ->join('complaints c', 'c.id = om.converted_complaint_id', 'left');

        if (! empty($filters['channel'])) {
            $builder->where('om.channel', $filters['channel']);
        }
        if (! empty($filters['status'])) {
            $builder->where('om.status', $filters['status']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('om.sender_name', $q)
                ->orLike('om.sender_phone', $q)
                ->orLike('om.sender_email', $q)
                ->orLike('om.subject', $q)
                ->orLike('om.message', $q)
                ->groupEnd();
        }

        return $builder->orderBy('om.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getLiveChatHistory(string $sessionKey, ?int $memberId = null, int $limit = 30): array
    {
        $builder = $this->db->table($this->table . ' om')
            ->select('om.*, u.nama AS staff_nama')
            ->join('users u', 'u.id = om.replied_by', 'left')
            ->where('om.channel', 'live_chat');

        $builder->groupStart();
        $builder->where('om.session_key', $sessionKey);
        if ($memberId && $memberId > 0) {
            $builder->orWhere('om.member_id', $memberId);
        }
        $builder->groupEnd();

        return $builder->orderBy('om.id', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
