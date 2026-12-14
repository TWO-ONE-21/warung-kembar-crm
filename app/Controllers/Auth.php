<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\AkunService;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('staff_logged_in')) {
            return redirect()->to(staff_home_url((string) session()->get('role')));
        }

        return view('auth/login', [
            'title'      => 'Login Staff — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'profilToko' => toko_profil(),
        ]);
    }

    public function prosesLogin()
    {
        $identifier = trim((string) $this->request->getPost('username'));
        $password   = (string) $this->request->getPost('password');

        if ($identifier === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/Email dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByIdentifier($identifier);
        if (! $user || ! password_verify($password, (string) $user['password'])) {
            ActivityLogger::record(
                'login_failed',
                'auth',
                'Percobaan login staff gagal untuk identifier: ' . $identifier,
                ['actor_type' => 'guest', 'actor_name' => $identifier, 'actor_role' => 'guest']
            );
            return redirect()->back()->withInput()->with('error', 'Username atau password staff tidak sesuai.');
        }

        if (($user['aktif'] ?? 'N') !== 'Y') {
            ActivityLogger::record(
                'login_blocked',
                'auth',
                'Percobaan login ditolak karena akun nonaktif: @' . $user['username'],
                ['actor_type' => 'staff', 'actor_id' => (int) $user['id'], 'actor_name' => (string) $user['nama'], 'actor_role' => strtolower((string) $user['role'])],
                ['subject_type' => 'user', 'subject_id' => (int) $user['id']]
            );
            return redirect()->back()->withInput()->with('error', 'Akun staff Anda sedang dinonaktifkan.');
        }

        $role = strtolower((string) ($user['role'] ?? 'admin'));
        $userModel->update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->regenerate();
        session()->set([
            'staff_logged_in' => true,
            'staff_id'        => (int) $user['id'],
            'staff_nama'      => (string) $user['nama'],
            'staff_username'  => (string) $user['username'],
            'nama'            => (string) $user['nama'],
            'username'        => (string) $user['username'],
            'role'            => $role,
        ]);

        ActivityLogger::record(
            'login',
            'auth',
            'Login staff berhasil sebagai ' . role_label($role) . ' (@' . $user['username'] . ')',
            ['actor_type' => 'staff', 'actor_id' => (int) $user['id'], 'actor_name' => (string) $user['nama'], 'actor_role' => $role],
            ['subject_type' => 'user', 'subject_id' => (int) $user['id']]
        );

        return redirect()->to(staff_home_url($role))
            ->with('success', 'Selamat datang, ' . $user['nama'] . ' (' . role_label($role) . ').');
    }

    public function akun()
    {
        $user = (new UserModel())->find((int) session()->get('staff_id'));

        return view('auth/account', $this->getStaffViewData([
            'title'      => 'Pengaturan Akun Staff',
            'activeMenu' => 'akun',
            'user'       => $user,
        ]));
    }

    public function simpanAkun()
    {
        $res = (new AkunService())->updateStaffAccount((int) session()->get('staff_id'), $this->request);

        return redirect()->to('/akun')->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function logout()
    {
        if (session()->get('staff_logged_in')) {
            ActivityLogger::record(
                'logout',
                'auth',
                'Logout staff @' . (string) session()->get('staff_username')
            );
        }

        session()->remove([
            'staff_logged_in',
            'staff_id',
            'staff_nama',
            'staff_username',
            'nama',
            'username',
            'role',
        ]);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Anda berhasil keluar dari panel staff.');
    }
}
