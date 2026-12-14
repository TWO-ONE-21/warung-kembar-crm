<?php

namespace App\Controllers;

use App\Libraries\OmnichannelService;
use App\Models\OmnichannelMessageModel;

class OmnichannelController extends BaseController
{
    public function kontak(): string
    {
        return view('publik/kontak', $this->getPublicViewData([
            'title'      => 'Hubungi Kami — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'kontak',
        ]));
    }

    public function kirimKontak()
    {
        $session  = session();
        $memberId = (bool) $session->get('member_logged_in') ? (int) $session->get('member_id') : null;

        $res = (new OmnichannelService())->recordInbound([
            'member_id'    => $memberId,
            'channel'      => 'contact_form',
            'sender_name'  => (string) $this->request->getPost('nama'),
            'sender_email' => (string) $this->request->getPost('email'),
            'sender_phone' => (string) $this->request->getPost('no_hp'),
            'subject'      => (string) $this->request->getPost('subjek'),
            'message'      => (string) $this->request->getPost('pesan'),
        ]);

        return redirect()->to('/kontak')->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    private function getLiveChatSessionKey(): string
    {
        $session = session();
        $key     = (string) $session->get('warkem_livechat_sid');
        if ($key === '') {
            $key = bin2hex(random_bytes(8));
            $session->set('warkem_livechat_sid', $key);
        }
        return $key;
    }

    public function liveChatPoll()
    {
        $session    = session();
        $memberId   = (bool) $session->get('member_logged_in') ? (int) $session->get('member_id') : null;
        $sessionKey = $this->getLiveChatSessionKey();
        $rows       = (new OmnichannelMessageModel())->getLiveChatHistory($sessionKey, $memberId, 30);

        $messages = array_map(static function (array $r): array {
            return [
                'id'         => (int) $r['id'],
                'sender'     => (string) $r['sender_name'],
                'message'    => (string) $r['message'],
                'reply_text' => (string) ($r['reply_text'] ?? ''),
                'staff_nama' => (string) ($r['staff_nama'] ?? 'CS Warung Kembar'),
                'time'       => indo_date($r['created_at'], true),
                'reply_time' => ! empty($r['replied_at']) ? indo_date($r['replied_at'], true) : '',
            ];
        }, $rows);

        return $this->response->setJSON([
            'ok'        => true,
            'messages'  => $messages,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function liveChatKirim()
    {
        $session    = session();
        $memberId   = (bool) $session->get('member_logged_in') ? (int) $session->get('member_id') : null;
        $sessionKey = $this->getLiveChatSessionKey();

        $nama = trim((string) $this->request->getPost('nama'));
        if ($nama === '' && $memberId) {
            $nama = (string) $session->get('member_nama');
        }
        $email = trim((string) $this->request->getPost('email'));
        if ($email === '' && $memberId) {
            $email = (string) $session->get('member_email');
        }

        $res = (new OmnichannelService())->recordInbound([
            'member_id'    => $memberId,
            'session_key'  => $sessionKey,
            'channel'      => 'live_chat',
            'sender_name'  => $nama !== '' ? $nama : 'Pengunjung Warung',
            'sender_email' => $email,
            'sender_phone' => (string) $this->request->getPost('no_hp'),
            'subject'      => 'Live Chat Website',
            'message'      => (string) $this->request->getPost('pesan'),
        ]);

        if (! $res['ok']) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'message'   => $res['message'],
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $rows = (new OmnichannelMessageModel())->getLiveChatHistory($sessionKey, $memberId, 30);
        $messages = array_map(static function (array $r): array {
            return [
                'id'         => (int) $r['id'],
                'sender'     => (string) $r['sender_name'],
                'message'    => (string) $r['message'],
                'reply_text' => (string) ($r['reply_text'] ?? ''),
                'staff_nama' => (string) ($r['staff_nama'] ?? 'CS Warung Kembar'),
                'time'       => indo_date($r['created_at'], true),
                'reply_time' => ! empty($r['replied_at']) ? indo_date($r['replied_at'], true) : '',
            ];
        }, $rows);

        return $this->response->setJSON([
            'ok'        => true,
            'message'   => 'Pesan Live Chat terkirim.',
            'messages'  => $messages,
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
