<?php

namespace App\Controllers;

use App\Models\AbsensiModel;

class AbsensiController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new AbsensiModel();
    }

    public function index()
    {
        $isMahasiswa = (session()->get('role') === 'mahasiswa');
        $selectedNpm = trim((string) ($this->request->getGet('npm') ?? ''));
        $keyword     = trim((string) ($this->request->getGet('keyword') ?? ''));

        // Mahasiswa dikunci hanya ke datanya sendiri & tanpa fitur search
        if ($isMahasiswa) {
            $selectedNpm = (string) session()->get('npm');
            $keyword     = '';
        }

        $daftarMahasiswa   = [];
        $mahasiswaTerpilih = null;
        $rekapMatkul       = [];
        $detailAbsensi     = [];
        $stats             = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alfa' => 0];

        if ($selectedNpm !== '') {
            $daftarMahasiswa   = $this->model->getAllMahasiswa();
            $mahasiswaTerpilih = $this->model->getMahasiswaByNpm($selectedNpm);
        } elseif ($keyword !== '') {
            $daftarMahasiswa = $this->model->cariMahasiswa($keyword);

            if (count($daftarMahasiswa) === 1) {
                $mahasiswaTerpilih = $daftarMahasiswa[0];
            }
        } else {
            $daftarMahasiswa = $this->model->getAllMahasiswa();
        }

        if ($mahasiswaTerpilih) {
            $npmTarget     = $mahasiswaTerpilih['npm'];
            $rekapMatkul   = $this->model->rekapByMahasiswa($npmTarget);
            $detailAbsensi = $this->model->byMahasiswa($npmTarget);
            $stats         = $this->model->statsByMahasiswa($npmTarget);
        }

        return view('absensi/index', [
            'keyword'           => $keyword,
            'daftarMahasiswa'   => $daftarMahasiswa,
            'mahasiswaTerpilih' => $mahasiswaTerpilih,
            'rekapMatkul'       => $rekapMatkul,
            'detailAbsensi'     => $detailAbsensi,
            'stats'             => $stats,
        ]);
    }

    public function create()
    {
        session()->setFlashdata('error', 'Akses Ditolak: Fitur tambah data presensi tidak tersedia.');
        return redirect()->to(base_url('absensi'));
    }

    public function store()
    {
        return $this->create();
    }

    public function update()
    {
        $npm = trim((string) ($this->request->getPost('npm') ?? ''));

        if (session()->get('role') !== 'dosen') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk mengubah data presensi!');

            $redirectUrl = (session()->get('role') !== 'mahasiswa' && $npm !== '')
                ? base_url('absensi?npm=' . urlencode($npm))
                : base_url('absensi');

            return redirect()->to($redirectUrl);
        }

        $id         = (int) ($this->request->getPost('id') ?? 0);
        $status     = strtolower(trim((string) ($this->request->getPost('status') ?? '')));
        $keterangan = trim((string) ($this->request->getPost('keterangan') ?? ''));

        $allowedStatus = ['hadir', 'izin', 'sakit', 'alfa'];
        if ($id <= 0 || ! in_array($status, $allowedStatus, true)) {
            session()->setFlashdata('error', 'Data presensi tidak valid.');
            return redirect()->back();
        }

        $existing = $this->model->findById($id);
        if (! $existing) {
            session()->setFlashdata('error', 'Data absensi tidak ditemukan.');
            return redirect()->to(base_url('absensi'));
        }

        $sameJurusan = ((int) ($existing['jurusan_id'] ?? 0) === (int) session()->get('jurusan_id'));
        $sameDosen   = ((int) ($existing['id_dosen'] ?? 0) === (int) session()->get('id_dosen'));

        if (! $sameJurusan || ! $sameDosen) {
            session()->setFlashdata('error', 'Akses Ditolak: Anda hanya dapat mengubah presensi mata kuliah yang Anda ampu!');
            return redirect()->to(base_url('absensi'));
        }

        $npmTarget = $npm !== '' ? $npm : (string) ($existing['npm'] ?? '');
        $this->model->updateAbsensi($id, $status, $keterangan);
        session()->setFlashdata('success', 'Status presensi berhasil diperbarui.');

        $redirectUrl = ! empty($npmTarget)
            ? base_url('absensi?npm=' . urlencode($npmTarget))
            : base_url('absensi');

        return redirect()->to($redirectUrl);
    }

    public function delete()
    {
        $id       = $this->request->getPost('id') ?? $this->request->getGet('id');
        $existing = $id ? $this->model->findById($id) : null;
        $npm      = $existing ? (string) ($existing['npm'] ?? '') : '';

        $redirectUrl = (session()->get('role') !== 'mahasiswa' && ! empty($npm))
            ? base_url('absensi?npm=' . urlencode($npm))
            : base_url('absensi');

        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menghapus riwayat absensi!');
            return redirect()->to($redirectUrl);
        }

        if ($id && $existing) {
            $this->model->deleteAbsensi($id);
            session()->setFlashdata('success', 'Riwayat absensi berhasil dihapus.');
        }

        return redirect()->to($redirectUrl);
    }

    public function tambah() { return $this->create(); }
    public function simpan() { return $this->store(); }
    public function hapus()  { return $this->delete(); }
}