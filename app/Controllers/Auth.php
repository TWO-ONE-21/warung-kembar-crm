<?php

namespace App\Controllers;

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

        $user = (new UserModel())->findByIdentifier($identifier);
        if (! $user || ! password_verify($password, (string) $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password staff tidak sesuai.');
        }

        if (($user['aktif'] ?? 'N') !== 'Y') {
            return redirect()->back()->withInput()->with('error', 'Akun staff Anda sedang dinonaktifkan.');
        }

        $role = strtolower((string) ($user['role'] ?? 'admin'));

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

        return redirect()->to(staff_home_url($role))
            ->with('success', 'Selamat datang, ' . $user['nama'] . ' (' . strtoupper($role) . ').');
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
