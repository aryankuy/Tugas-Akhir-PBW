<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index()
    {
        $isAdmin = (session()->get('role') === 'admin');
        $mode    = ($this->request->getGet('mode') === 'trash' && $isAdmin) ? 'trash' : 'aktif';
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));

        $mahasiswa = $this->model->getAllMahasiswa($mode, $keyword);
        $counts    = $this->model->countByStatus();

        return view('mahasiswa/index', [
            'mahasiswa'  => $mahasiswa,
            'mode'       => $mode,
            'keyword'    => $keyword,
            'totalAktif' => $counts['aktif'],
            'totalTrash' => $counts['trash'],
        ]);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menambah data mahasiswa!');
            return redirect()->to(base_url('mahasiswa'));
        }

        $daftarJurusan = $this->model->getAllJurusan();

        return view('mahasiswa/tambah', [
            'daftarJurusan' => $daftarJurusan,
        ]);
    }

    public function store()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menambah data mahasiswa!');
            return redirect()->to(base_url('mahasiswa'));
        }

        $data = [
            'npm'        => trim((string) ($this->request->getPost('npm') ?? '')),
            'nama'       => trim((string) ($this->request->getPost('nama') ?? '')),
            'jurusan_id' => trim((string) ($this->request->getPost('jurusan_id') ?? '')),
            'angkatan'   => trim((string) ($this->request->getPost('angkatan') ?? '')),
        ];

        if ($data['npm'] === '' || $data['nama'] === '') {
            session()->setFlashdata('error', 'NIM/NPM dan Nama wajib diisi (Tidak boleh kosong)!');
            return redirect()->back()->withInput();
        }

        if (! preg_match('/^[0-9]{10}$/', $data['npm'])) {
            session()->setFlashdata('error', 'NPM harus terdiri dari 10 digit angka.');
            return redirect()->back()->withInput();
        }

        if ($this->model->findByNpm($data['npm'])) {
            session()->setFlashdata('error', 'NIM/NPM sudah terdaftar (Duplikat)!');
            return redirect()->back()->withInput();
        }

        $this->model->insertMahasiswa($data);
        session()->setFlashdata('success', 'Data mahasiswa ' . $data['nama'] . ' berhasil ditambahkan.');

        return redirect()->to(base_url('mahasiswa'));
    }

    public function edit($npm = null)
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk mengubah data mahasiswa!');
            return redirect()->to(base_url('mahasiswa'));
        }

        $npm  = trim((string) ($npm ?? $this->request->getGet('npm') ?? ''));
        $data = $this->model->findByNpm($npm);

        if (! $data) {
            session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');
            return redirect()->to(base_url('mahasiswa'));
        }

        $daftarJurusan = $this->model->getAllJurusan();

        return view('mahasiswa/edit', [
            'data'          => $data,
            'daftarJurusan' => $daftarJurusan,
        ]);
    }

    public function update()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk mengubah data mahasiswa!');
            return redirect()->to(base_url('mahasiswa'));
        }

        $data = [
            'npm'        => trim((string) ($this->request->getPost('npm') ?? '')),
            'nama'       => trim((string) ($this->request->getPost('nama') ?? '')),
            'jurusan_id' => trim((string) ($this->request->getPost('jurusan_id') ?? '')),
            'angkatan'   => trim((string) ($this->request->getPost('angkatan') ?? '')),
        ];

        if ($data['nama'] === '') {
            session()->setFlashdata('error', 'Nama wajib diisi!');
            return redirect()->back()->withInput();
        }

        if (! $this->model->findByNpm($data['npm'])) {
            session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');
            return redirect()->to(base_url('mahasiswa'));
        }

        $this->model->updateMahasiswa($data);
        session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');

        return redirect()->to(base_url('mahasiswa'));
    }

    public function delete()
    {
        // Pertahankan pengecekan hak akses admin dari controller lama
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menghapus data ini!');
            return redirect()->to(base_url('mahasiswa'));
        }

        $aksi = trim((string) ($this->request->getPost('aksi') ?? 'soft'));
        $npm  = trim((string) ($this->request->getPost('npm') ?? ''));

        if (! preg_match('/^[0-9]{10}$/', $npm)) {
            session()->setFlashdata('error', 'NPM tidak valid.');
            return redirect()->to(base_url('mahasiswa'));
        }

        if (! $this->model->findByNpm($npm)) {
            session()->setFlashdata('error', 'Data mahasiswa dengan NPM ' . $npm . ' tidak ditemukan.');
            return redirect()->to(base_url('mahasiswa'));
        }

        switch ($aksi) {
            case 'soft':
                if ($this->model->softDeleteMahasiswa($npm)) {
                    session()->setFlashdata('success', 'Data mahasiswa ' . $npm . ' dipindahkan ke sampah.');
                } else {
                    session()->setFlashdata('info', 'Data mahasiswa ' . $npm . ' sudah berada di sampah.');
                }
                return redirect()->to(base_url('mahasiswa?mode=aktif'));

            case 'restore':
                if ($this->model->restoreMahasiswa($npm)) {
                    session()->setFlashdata('success', 'Data mahasiswa ' . $npm . ' berhasil dipulihkan.');
                } else {
                    session()->setFlashdata('info', 'Data mahasiswa ' . $npm . ' tidak berada di sampah.');
                }
                return redirect()->to(base_url('mahasiswa?mode=trash'));

            case 'force':
                $turunan = $this->model->hitungTurunan($npm);
                $total   = $turunan['krs'] + $turunan['nilai'] + $turunan['ipk'];

                if ($total > 0) {
                    session()->setFlashdata(
                        'error',
                        'Data mahasiswa ' . $npm . ' tidak dapat dihapus permanen karena masih memiliki data terkait '
                        . '(KRS: ' . $turunan['krs'] . ', Nilai: ' . $turunan['nilai'] . ', IPK: ' . $turunan['ipk'] . ').'
                    );
                    return redirect()->to(base_url('mahasiswa?mode=trash'));
                }

                if ($this->model->forceDeleteMahasiswa($npm)) {
                    session()->setFlashdata('success', 'Data mahasiswa ' . $npm . ' berhasil dihapus permanen.');
                } else {
                    session()->setFlashdata('error', 'Data mahasiswa ' . $npm . ' gagal dihapus permanen.');
                }
                return redirect()->to(base_url('mahasiswa?mode=trash'));

            default:
                session()->setFlashdata('error', 'Aksi tidak dikenal.');
                return redirect()->to(base_url('mahasiswa'));
        }
    }
}