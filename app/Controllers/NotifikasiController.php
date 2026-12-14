<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class NotifikasiController extends BaseController
{
    /**
     * Menentukan konteks penerima notifikasi dari parameter scope atau session aktif.
     *
     * @return array{role: string, id: ?int}
     */
    private function resolveContext(): array
    {
        $scope = strtolower((string) $this->request->getGet('scope'));

        if ($scope === 'staff' && session()->get('staff_logged_in')) {
            return [
                'role' => strtolower((string) session()->get('role')),
                'id'   => (int) session()->get('staff_id'),
            ];
        }

        if ($scope === 'member' && session()->get('member_logged_in')) {
            return [
                'role' => 'member',
                'id'   => (int) session()->get('member_id'),
            ];
        }

        if (session()->get('staff_logged_in')) {
            return [
                'role' => strtolower((string) session()->get('role')),
                'id'   => (int) session()->get('staff_id'),
            ];
        }

        return [
            'role' => 'member',
            'id'   => (int) session()->get('member_id'),
        ];
    }

    public function poll()
    {
        $ctx   = $this->resolveContext();
        $model = new NotifikasiModel();

        $items  = $model->getForUser($ctx['role'], $ctx['id'], 12);
        $unread = $model->countUnread($ctx['role'], $ctx['id']);

        foreach ($items as &$item) {
            $item['waktu'] = indo_date($item['created_at'] ?? null, true);
        }
        unset($item);

        return $this->response->setJSON([
            'ok'        => true,
            'unread'    => $unread,
            'items'     => $items,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function baca(int $id)
    {
        $ctx = $this->resolveContext();
        (new NotifikasiModel())->markReadFor($id, $ctx['role'], $ctx['id']);

        return $this->response->setJSON([
            'ok'        => true,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function bacaSemua()
    {
        $ctx = $this->resolveContext();
        (new NotifikasiModel())->markAllReadFor($ctx['role'], $ctx['id']);

        return $this->response->setJSON([
            'ok'        => true,
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
