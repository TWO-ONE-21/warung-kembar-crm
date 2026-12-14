<?php

namespace App\Libraries;

use App\Models\UserModel;
use CodeIgniter\HTTP\IncomingRequest;

class AkunService
{
    /**
     * @return array{ok: bool, message: string}
     */
    public function updateStaffAccount(int $userId, IncomingRequest $request): array
    {
        $model = new UserModel();
        $user  = $model->find($userId);
        if (! $user) {
            return ['ok' => false, 'message' => 'Akun staff tidak ditemukan.'];
        }

        $nama     = trim((string) $request->getPost('nama'));
        $username = trim((string) $request->getPost('username'));
        $email    = trim((string) $request->getPost('email'));
        $noHp     = trim((string) $request->getPost('no_hp'));
        $passBaru = (string) $request->getPost('password_baru');
        $passKonf = (string) $request->getPost('password_konfirmasi');

        if ($nama === '' || mb_strlen($nama) < 3) {
            return ['ok' => false, 'message' => 'Nama lengkap minimal 3 karakter.'];
        }
        if ($username === '' || mb_strlen($username) < 3) {
            return ['ok' => false, 'message' => 'Username minimal 3 karakter.'];
        }

        $dup = $model->where('username', $username)->where('id !=', $userId)->first();
        if ($dup) {
            return ['ok' => false, 'message' => 'Username sudah dipakai akun lain.'];
        }

        $update = [
            'nama'     => $nama,
            'username' => $username,
            'email'    => $email !== '' ? $email : null,
            'no_hp'    => $noHp !== '' ? $noHp : null,
        ];

        if ($passBaru !== '') {
            if (mb_strlen($passBaru) < 6) {
                return ['ok' => false, 'message' => 'Password baru minimal 6 karakter.'];
            }
            if ($passBaru !== $passKonf) {
                return ['ok' => false, 'message' => 'Konfirmasi password baru tidak cocok.'];
            }
            $update['password'] = password_hash($passBaru, PASSWORD_DEFAULT);
        }

        $model->update($userId, $update);
        session()->set([
            'staff_nama'     => $nama,
            'staff_username' => $username,
            'nama'           => $nama,
            'username'       => $username,
        ]);

        return ['ok' => true, 'message' => 'Pengaturan akun berhasil diperbarui.'];
    }
}
