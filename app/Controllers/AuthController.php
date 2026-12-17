<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->has('role')) {
            return redirect()->to(base_url('/'));
        }

        return view('mahasiswa/login');
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === 'admin' && $password === 'admin123') {
            session()->set([
                'role'     => 'admin',
                'username' => 'Admin',
            ]);

            return redirect()->to(base_url('/'));
        }

        if ($username === 'user' && $password === 'user123') {
            session()->set([
                'role'     => 'user',
                'username' => 'User Biasa',
            ]);

            return redirect()->to(base_url('/'));
        }

        // Cek login ke tabel dosen
        $db    = \Config\Database::connect();
        $dosen = $db->table('dosen d')
            ->select('d.id_dosen, d.nama_dosen, d.jurusan_id, d.username, d.password, j.nama_jurusan')
            ->join('jurusan j', 'j.id_jurusan = d.jurusan_id', 'left')
            ->where('d.username', $username)
            ->get()
            ->getRowArray();

        if ($dosen && $password === (string) $dosen['password']) {
            session()->set([
                'role'         => 'dosen',
                'id_dosen'     => (int) $dosen['id_dosen'],
                'jurusan_id'   => (int) $dosen['jurusan_id'],
                'nama_jurusan' => $dosen['nama_jurusan'] ?? '-',
                'username'     => $dosen['nama_dosen'],
            ]);

            return redirect()->to(base_url('/'));
        }

        // Cek login ke tabel mahasiswa
        $mahasiswa = $db->table('mahasiswa m')
            ->select('m.npm, m.nama, m.jurusan_id, m.username, m.password, j.nama_jurusan')
            ->join('jurusan j', 'j.id_jurusan = m.jurusan_id', 'left')
            ->where('m.username', $username)
            ->where('m.deleted_at', null)
            ->get()
            ->getRowArray();

        if ($mahasiswa && $password === (string) $mahasiswa['password']) {
            session()->set([
                'role'         => 'mahasiswa',
                'npm'          => (string) $mahasiswa['npm'],
                'jurusan_id'   => (int) ($mahasiswa['jurusan_id'] ?? 0),
                'nama_jurusan' => $mahasiswa['nama_jurusan'] ?? '-',
                'username'     => $mahasiswa['nama'],
            ]);

            return redirect()->to(base_url('/'));
        }

        return view('mahasiswa/login', [
            'error' => 'Username atau password salah!',
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}