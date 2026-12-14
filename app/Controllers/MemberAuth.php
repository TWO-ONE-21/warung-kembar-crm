<?php

namespace App\Controllers;

use App\Libraries\Keranjang;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;

class MemberAuth extends BaseController
{
    public function login()
    {
        if (session()->get('member_logged_in')) {
            return redirect()->to('/');
        }

        return view('publik/login', $this->getPublicViewData([
            'title'      => 'Login Member — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'login',
        ]));
    }

    public function prosesLogin()
    {
        $identifier = trim((string) $this->request->getPost('identifier'));
        $password   = (string) $this->request->getPost('password');

        if ($identifier === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/Email dan password wajib diisi.');
        }

        $member = (new MemberModel())->findByIdentifier($identifier);
        if (! $member || ! password_verify($password, (string) $member['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username/Email atau password tidak sesuai.');
        }

        session()->regenerate();
        session()->set([
            'member_logged_in' => true,
            'member_id'        => (int) $member['id'],
            'member_nama'      => (string) $member['nama'],
            'member_username'  => (string) $member['username'],
            'member_email'     => (string) $member['email'],
        ]);

        // Pulihkan & gabungkan keranjang persisten dari database
        (new Keranjang())->restoreAndMergeForMember((int) $member['id']);

        $redirect = (string) session()->get('redirect_after_member_login');
        if ($redirect !== '') {
            session()->remove('redirect_after_member_login');
            return redirect()->to($redirect)->with('success', 'Selamat datang kembali, ' . $member['nama'] . '!');
        }

        return redirect()->to('/')->with('success', 'Selamat datang kembali, ' . $member['nama'] . '!');
    }

    public function daftar()
    {
        if (session()->get('member_logged_in')) {
            return redirect()->to('/');
        }

        return view('publik/daftar', $this->getPublicViewData([
            'title'      => 'Daftar Member — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'daftar',
        ]));
    }

    public function prosesDaftar()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $username = strtolower(trim((string) $this->request->getPost('username')));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $noHp     = trim((string) $this->request->getPost('no_hp'));
        $alamat   = trim((string) $this->request->getPost('alamat'));
        $password = (string) $this->request->getPost('password');
        $konfirm  = (string) $this->request->getPost('password_confirm');

        if ($nama === '' || mb_strlen($nama) < 3) {
            return redirect()->back()->withInput()->with('error', 'Nama lengkap minimal 3 karakter.');
        }
        if ($username === '' || ! preg_match('/^[a-z0-9._-]{3,40}$/', $username)) {
            return redirect()->back()->withInput()->with('error', 'Username 3–40 karakter (huruf kecil, angka, titik, garis bawah).');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Format email tidak valid.');
        }
        if (mb_strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
        }
        if ($password !== $konfirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok.');
        }

        $memberModel = new MemberModel();
        if ($memberModel->where('username', $username)->first()) {
            return redirect()->back()->withInput()->with('error', 'Username sudah terdaftar. Gunakan username lain.');
        }
        if ($memberModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar. Silakan login.');
        }

        $memberId = (int) $memberModel->insert([
            'nama'      => $nama,
            'username'  => $username,
            'email'     => $email,
            'no_hp'     => $noHp !== '' ? $noHp : null,
            'alamat'    => $alamat !== '' ? $alamat : null,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'poin'      => 10, // Bonus poin selamat datang!
            'limit_bon' => 100000,
        ], true);

        // Kirim notifikasi real-time ke Admin & Owner saat ada member baru mendaftar!
        (new NotifikasiModel())->notifyStaff(
            'Member Baru Mendaftar',
            $nama . ' (@' . $username . ') baru bergabung sebagai member Warung Kembar.',
            site_url('admin/pelanggan/' . $memberId),
            site_url('owner/pelanggan/' . $memberId),
            'success'
        );

        session()->regenerate();
        session()->set([
            'member_logged_in' => true,
            'member_id'        => $memberId,
            'member_nama'      => $nama,
            'member_username'  => $username,
            'member_email'     => $email,
        ]);

        (new Keranjang())->restoreAndMergeForMember($memberId);

        $redirect = (string) session()->get('redirect_after_member_login');
        if ($redirect !== '') {
            session()->remove('redirect_after_member_login');
            return redirect()->to($redirect)->with('success', 'Pendaftaran berhasil! Anda mendapat +10 poin selamat datang.');
        }

        return redirect()->to('/')->with('success', 'Pendaftaran berhasil! Selamat datang di Warung Kembar (+10 poin).');
    }

    public function logout()
    {
        session()->remove([
            'member_logged_in',
            'member_id',
            'member_nama',
            'member_username',
            'member_email',
            'warkem_cart',
            'warkem_applied_coupon',
            'redirect_after_member_login',
        ]);
        session()->regenerate(true);

        return redirect()->to('/')->with('success', 'Anda telah keluar dari akun member.');
    }
}
