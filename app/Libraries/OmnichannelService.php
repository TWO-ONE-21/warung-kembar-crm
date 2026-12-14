<?php

namespace App\Libraries;

use App\Models\InteractionModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\OmnichannelMessageModel;

class OmnichannelService
{
    /**
     * @return array{ok: bool, message: string, id?: int, member_id?: ?int}
     */
    public function recordInbound(array $payload): array
    {
        $channel     = trim((string) ($payload['channel'] ?? 'contact_form'));
        $senderName  = trim((string) ($payload['sender_name'] ?? ''));
        $senderEmail = trim((string) ($payload['sender_email'] ?? ''));
        $senderPhone = trim((string) ($payload['sender_phone'] ?? ''));
        $senderHdl   = trim((string) ($payload['sender_handle'] ?? ''));
        $subject     = trim((string) ($payload['subject'] ?? 'Pesan Pelanggan'));
        $message     = trim((string) ($payload['message'] ?? ''));
        $sessionKey  = trim((string) ($payload['session_key'] ?? ''));

        if ($senderName === '' || $message === '') {
            return ['ok' => false, 'message' => 'Nama pengirim dan isi pesan wajib diisi.'];
        }
        if (! array_key_exists($channel, OmnichannelMessageModel::CHANNELS)) {
            $channel = 'contact_form';
        }

        $memberId = (new ComplaintService())->resolveMemberId(
            isset($payload['member_id']) ? (int) $payload['member_id'] : null,
            $senderEmail !== '' ? $senderEmail : null,
            $senderPhone !== '' ? $senderPhone : null,
            $senderHdl !== '' ? $senderHdl : null
        );

        $model = new OmnichannelMessageModel();
        $id    = (int) $model->insert([
            'member_id'     => $memberId,
            'session_key'   => $sessionKey !== '' ? $sessionKey : null,
            'channel'       => $channel,
            'sender_name'   => $senderName,
            'sender_email'  => $senderEmail !== '' ? $senderEmail : null,
            'sender_phone'  => $senderPhone !== '' ? $senderPhone : null,
            'sender_handle' => $senderHdl !== '' ? $senderHdl : null,
            'subject'       => $subject !== '' ? $subject : 'Pesan ' . (OmnichannelMessageModel::CHANNELS[$channel] ?? $channel),
            'message'       => $message,
            'status'        => 'baru',
        ], true);

        if ($memberId) {
            $ixChannel = match ($channel) {
                'whatsapp', 'instagram', 'email' => $channel,
                default                          => 'web',
            };
            (new InteractionModel())->insert([
                'member_id'            => $memberId,
                'channel'              => $ixChannel,
                'interaction_type'     => 'chat',
                'ringkasan'            => '[' . (OmnichannelMessageModel::CHANNELS[$channel] ?? $channel) . '] ' . mb_substr($message, 0, 180),
                'status_tindak_lanjut' => 'perlu_tindak_lanjut',
            ]);
        }

        (new NotifikasiModel())->notifyStaff(
            'Pesan Baru (' . (OmnichannelMessageModel::CHANNELS[$channel] ?? $channel) . ')',
            $senderName . ': ' . mb_substr($message, 0, 100),
            site_url('admin/inbox'),
            site_url('owner/inbox'),
            'info',
            site_url('cs/inbox')
        );

        ActivityLogger::record(
            'inbound_message',
            'omnichannel',
            'Pesan masuk via ' . strtoupper($channel) . ' dari ' . $senderName,
            [],
            ['subject_type' => 'omnichannel_message', 'subject_id' => $id, 'after' => ['member_id' => $memberId, 'channel' => $channel]]
        );

        return [
            'ok'        => true,
            'message'   => 'Pesan Anda telah diterima tim Warung Kembar dan akan segera kami balas.',
            'id'        => $id,
            'member_id' => $memberId,
        ];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function replyMessage(int $id, int $staffId, string $replyText): array
    {
        $model = new OmnichannelMessageModel();
        $msg   = $model->find($id);
        if (! $msg) {
            return ['ok' => false, 'message' => 'Pesan tidak ditemukan.'];
        }

        $replyText = trim($replyText);
        if ($replyText === '') {
            return ['ok' => false, 'message' => 'Isi balasan wajib diisi.'];
        }

        $model->update($id, [
            'reply_text' => $replyText,
            'replied_by' => $staffId,
            'replied_at' => date('Y-m-d H:i:s'),
            'status'     => $msg['converted_complaint_id'] ? 'tiket_komplain' : 'dibalas',
        ]);

        if (! empty($msg['member_id'])) {
            $ixChannel = match ($msg['channel']) {
                'whatsapp', 'instagram', 'email' => $msg['channel'],
                default                          => 'web',
            };
            (new InteractionModel())->insert([
                'member_id'            => (int) $msg['member_id'],
                'staff_id'             => $staffId,
                'channel'              => $ixChannel,
                'interaction_type'     => 'chat',
                'ringkasan'            => 'Balasan pesan (' . ($msg['subject'] ?: $msg['channel']) . '): ' . mb_substr($replyText, 0, 160),
                'status_tindak_lanjut' => 'selesai',
            ]);

            (new NotifikasiModel())->notifyMember(
                (int) $msg['member_id'],
                'Balasan Pesan dari Warung Kembar',
                mb_substr($replyText, 0, 140),
                site_url('kontak'),
                'success'
            );
        }

        if (! empty($msg['sender_email']) && filter_var($msg['sender_email'], FILTER_VALIDATE_EMAIL)) {
            (new EmailDispatcher())->dispatch(
                (string) $msg['sender_email'],
                (string) $msg['sender_name'],
                'Re: ' . ($msg['subject'] ?: 'Pesan Anda di Warung Kembar'),
                'Balasan Tim Warung Kembar',
                '<p>Terima kasih telah menghubungi kami. Berikut tanggapan atas pesan Anda:</p>'
                . '<blockquote style="border-left:3px solid #B4F105;padding-left:12px;color:#475569;">' . nl2br(htmlspecialchars((string) $msg['message'], ENT_QUOTES, 'UTF-8')) . '</blockquote>'
                . '<p><strong>Balasan Tim Kami:</strong><br>' . nl2br(htmlspecialchars($replyText, ENT_QUOTES, 'UTF-8')) . '</p>',
                'manual_broadcast',
                ! empty($msg['member_id']) ? (int) $msg['member_id'] : null,
                $staffId
            );
        }

        ActivityLogger::record(
            'reply_omnichannel',
            'omnichannel',
            'Membalas pesan #' . $id . ' (' . $msg['channel'] . ') dari ' . $msg['sender_name'],
            [],
            ['subject_type' => 'omnichannel_message', 'subject_id' => $id]
        );

        return ['ok' => true, 'message' => 'Balasan berhasil dikirim & tersimpan di riwayat komunikasi.'];
    }

    /**
     * Mengubah pesan inbox menjadi tiket komplain resmi dengan 1 klik.
     *
     * @return array{ok: bool, message: string, complaint_id?: int}
     */
    public function convertToComplaint(int $id, int $staffId): array
    {
        $model = new OmnichannelMessageModel();
        $msg   = $model->find($id);
        if (! $msg) {
            return ['ok' => false, 'message' => 'Pesan tidak ditemukan.'];
        }
        if (! empty($msg['converted_complaint_id'])) {
            return [
                'ok'           => true,
                'message'      => 'Pesan ini sudah terhubung ke tiket komplain sebelumnya.',
                'complaint_id' => (int) $msg['converted_complaint_id'],
            ];
        }

        $ticketRes = (new ComplaintService())->createTicket([
            'member_id'        => $msg['member_id'] ?: null,
            'channel'          => $msg['channel'] === 'contact_form' ? 'portal' : $msg['channel'],
            'pelapor_nama'     => $msg['sender_name'],
            'pelapor_email'    => $msg['sender_email'],
            'pelapor_hp'       => $msg['sender_phone'],
            'pelapor_sosmed'   => $msg['sender_handle'],
            'kategori_masalah' => 'Komplain via ' . (OmnichannelMessageModel::CHANNELS[$msg['channel']] ?? $msg['channel']),
            'prioritas'        => 'normal',
            'judul'            => $msg['subject'] ?: 'Keluhan dari ' . $msg['sender_name'],
            'deskripsi'        => $msg['message'],
        ], $staffId);

        if (! $ticketRes['ok']) {
            return $ticketRes;
        }

        $model->update($id, [
            'status'                 => 'tiket_komplain',
            'converted_complaint_id' => (int) $ticketRes['complaint_id'],
        ]);

        return $ticketRes;
    }
}
