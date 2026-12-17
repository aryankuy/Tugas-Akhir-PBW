<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;

class MataKuliahController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MataKuliahModel();
    }

    public function index()
    {
        $isAdmin = (session()->get('role') === 'admin');
        $mode    = ($this->request->getGet('mode') === 'trash' && $isAdmin) ? 'trash' : 'aktif';

        $mataKuliah = $this->model->all($mode);
        $counts     = $this->model->countByStatus();

        return view('mata_kuliah/index', [
            'mataKuliah' => $mataKuliah,
            'mode'       => $mode,
            'totalAktif' => $counts['aktif'],
            'totalTrash' => $counts['trash'],
        ]);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menambah data mata kuliah!');
            return redirect()->to(base_url('matakuliah'));
        }

        $daftarDosen   = $this->model->getAllDosen();
        $daftarJurusan = $this->model->getAllJurusan();

        return view('mata_kuliah/tambah', [
            'daftarDosen'   => $daftarDosen,
            'daftarJurusan' => $daftarJurusan,
        ]);
    }

    public function store()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menambah data mata kuliah!');
            return redirect()->to(base_url('matakuliah'));
        }

        $data = [
            'kode_mk'  => strtoupper(trim((string) ($this->request->getPost('kode_mk') ?? ''))),
            'nama_mk'  => trim((string) ($this->request->getPost('nama_mk') ?? '')),
            'sks'      => (int) ($this->request->getPost('sks') ?? 3),
            'semester' => (int) ($this->request->getPost('semester') ?? 1),
            'id_dosen' => trim((string) ($this->request->getPost('id_dosen') ?? '')),
        ];

        if (empty($data['kode_mk']) || empty($data['nama_mk']) || empty($data['id_dosen'])) {
            session()->setFlashdata('error', 'Kode MK, Nama Mata Kuliah, dan Dosen Pengampu wajib diisi!');
            return redirect()->back()->withInput();
        }

        if ($this->model->cekKodeUnik($data['kode_mk'])) {
            session()->setFlashdata('error', 'Kode Mata Kuliah sudah terdaftar!');
            return redirect()->back()->withInput();
        }

        try {
            $this->model->createMataKuliah($data);
            session()->setFlashdata('success', 'Mata kuliah ' . $data['nama_mk'] . ' berhasil ditambahkan.');
        } catch (\Throwable $e) {
            session()->setFlashdata('error', 'Gagal menyimpan data: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }

        return redirect()->to(base_url('matakuliah'));
    }

    public function edit($id = null)
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk mengubah data mata kuliah!');
            return redirect()->to(base_url('matakuliah'));
        }

        $id   = trim((string) ($id ?? $this->request->getGet('id') ?? ''));
        $data = $this->model->findByKode($id);

        if (! $data || ! empty($data['deleted_at'])) {
            session()->setFlashdata('error', 'Data mata kuliah tidak ditemukan.');
            return redirect()->to(base_url('matakuliah'));
        }

        $daftarDosen   = $this->model->getAllDosen();
        $daftarJurusan = $this->model->getAllJurusan();

        return view('mata_kuliah/edit', [
            'data'          => $data,
            'daftarDosen'   => $daftarDosen,
            'daftarJurusan' => $daftarJurusan,
        ]);
    }

    public function update()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk mengubah data mata kuliah!');
            return redirect()->to(base_url('matakuliah'));
        }

        $data = [
            'id'       => trim((string) ($this->request->getPost('id') ?? '')),
            'kode_mk'  => strtoupper(trim((string) ($this->request->getPost('kode_mk') ?? ''))),
            'nama_mk'  => trim((string) ($this->request->getPost('nama_mk') ?? '')),
            'sks'      => (int) ($this->request->getPost('sks') ?? 3),
            'semester' => (int) ($this->request->getPost('semester') ?? 1),
            'id_dosen' => trim((string) ($this->request->getPost('id_dosen') ?? '')),
        ];

        if (empty($data['id']) || empty($data['kode_mk']) || empty($data['nama_mk']) || empty($data['id_dosen'])) {
            session()->setFlashdata('error', 'Semua field wajib diisi!');
            return redirect()->back()->withInput();
        }

        if ($this->model->cekKodeUnik($data['kode_mk'], $data['id'])) {
            session()->setFlashdata('error', 'Kode Mata Kuliah sudah terdaftar!');
            return redirect()->back()->withInput();
        }

        try {
            $this->model->updateMataKuliah($data);
            session()->setFlashdata('success', 'Data mata kuliah berhasil diperbarui.');
        } catch (\Throwable $e) {
            session()->setFlashdata('error', 'Gagal mengupdate data (pastikan kode MK tidak sedang dipakai di KRS/Absensi/Nilai jika mengubah kode): ' . $e->getMessage());
            return redirect()->back()->withInput();
        }

        return redirect()->to(base_url('matakuliah'));
    }

    public function delete()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menghapus data mata kuliah!');
            return redirect()->to(base_url('matakuliah'));
        }

        $aksi = trim((string) ($this->request->getPost('aksi') ?? 'soft'));
        $id   = trim((string) ($this->request->getPost('id') ?? ''));

        if ($id === '' || ! $this->model->findByKode($id)) {
            session()->setFlashdata('error', 'Data mata kuliah dengan kode ' . $id . ' tidak ditemukan.');
            return redirect()->to(base_url('matakuliah'));
        }

        switch ($aksi) {
            case 'soft':
                if ($this->model->softDeleteMataKuliah($id)) {
                    session()->setFlashdata('success', 'Data mata kuliah ' . $id . ' dipindahkan ke sampah.');
                } else {
                    session()->setFlashdata('info', 'Data mata kuliah ' . $id . ' sudah berada di sampah.');
                }
                return redirect()->to(base_url('matakuliah?mode=aktif'));

            case 'restore':
                if ($this->model->restoreMataKuliah($id)) {
                    session()->setFlashdata('success', 'Data mata kuliah ' . $id . ' berhasil dipulihkan.');
                } else {
                    session()->setFlashdata('info', 'Data mata kuliah ' . $id . ' tidak berada di sampah.');
                }
                return redirect()->to(base_url('matakuliah?mode=trash'));

            case 'force':
                $turunan = $this->model->hitungTurunan($id);
                $total   = $turunan['krs'] + $turunan['absensi'] + $turunan['nilai'] + $turunan['mk_wajib'];

                if ($total > 0) {
                    session()->setFlashdata(
                        'error',
                        'Mata kuliah ' . $id . ' tidak dapat dihapus permanen karena masih memiliki data terkait '
                        . '(KRS: ' . $turunan['krs'] . ', Absensi: ' . $turunan['absensi']
                        . ', Nilai: ' . $turunan['nilai'] . ', MK Wajib: ' . $turunan['mk_wajib'] . ').'
                    );
                    return redirect()->to(base_url('matakuliah?mode=trash'));
                }

                try {
                    if ($this->model->forceDeleteMataKuliah($id)) {
                        session()->setFlashdata('success', 'Data mata kuliah ' . $id . ' berhasil dihapus permanen.');
                    } else {
                        session()->setFlashdata('error', 'Data mata kuliah ' . $id . ' gagal dihapus permanen.');
                    }
                } catch (\Throwable $e) {
                    session()->setFlashdata('error', 'Mata kuliah tidak dapat dihapus permanen karena masih digunakan pada data lain.');
                }
                return redirect()->to(base_url('matakuliah?mode=trash'));

            default:
                session()->setFlashdata('error', 'Aksi tidak dikenal.');
                return redirect()->to(base_url('matakuliah'));
        }
    }
}