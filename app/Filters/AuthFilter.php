<?php

namespace App\Filters;

use App\Libraries\ActivityLogger;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('staff_logged_in')) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['ok' => false, 'message' => 'Sesi staff berakhir. Silakan login kembali.']);
            }
            return redirect()->to('/login')->with('error', 'Silakan login sebagai Owner, Admin, atau CS terlebih dahulu.');
        }

        // Validasi real-time status aktif akun staff di database
        $staffId = (int) $session->get('staff_id');
        $user    = $staffId > 0 ? (new UserModel())->find($staffId) : null;

        if (! $user || ($user['aktif'] ?? 'N') !== 'Y') {
            $username = (string) ($session->get('staff_username') ?? '');
            $role     = (string) ($session->get('role') ?? '');
            ActivityLogger::record(
                'force_logout',
                'auth',
                'Sesi dihentikan otomatis karena akun staff dinonaktifkan: @' . $username,
                ['actor_type' => 'staff', 'actor_id' => $staffId, 'actor_name' => (string) $session->get('staff_nama'), 'actor_role' => $role],
                ['subject_type' => 'user', 'subject_id' => $staffId]
            );

            $session->remove(['staff_logged_in', 'staff_id', 'staff_nama', 'staff_username', 'nama', 'username', 'role']);
            $session->regenerate(true);

            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['ok' => false, 'message' => 'Akses Anda telah dinonaktifkan oleh Owner.']);
            }
            return redirect()->to('/login')->with('error', 'Akses Anda telah dinonaktifkan oleh Owner. Silakan hubungi pengelola warung.');
        }

        $dbRole = strtolower((string) ($user['role'] ?? 'admin'));
        if ($dbRole !== strtolower((string) $session->get('role'))) {
            $session->set('role', $dbRole);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
