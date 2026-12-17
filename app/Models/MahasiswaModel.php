<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'npm';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    // Ambil daftar mahasiswa (aktif atau sampah) + pencarian opsional
    public function getAllMahasiswa(string $mode = 'aktif', string $keyword = ''): array
    {
        $sql = "
            SELECT m.*, j.nama_jurusan
            FROM mahasiswa m
            LEFT JOIN jurusan j ON m.jurusan_id = j.id_jurusan
            WHERE " . ($mode === 'trash' ? "m.deleted_at IS NOT NULL" : "m.deleted_at IS NULL");

        $params = [];
        $role   = session()->get('role');

        if ($role === 'dosen' && session()->get('jurusan_id')) {
            $sql     .= " AND m.jurusan_id = ?";
            $params[] = (int) session()->get('jurusan_id');
        } elseif ($role === 'mahasiswa' && session()->get('npm')) {
            $sql     .= " AND m.npm = ?";
            $params[] = (string) session()->get('npm');
        }

        if ($keyword !== '') {
            $sql     .= " AND (m.npm LIKE ? OR m.nama LIKE ? OR j.nama_jurusan LIKE ?)";
            $like     = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ($mode === 'trash')
            ? " ORDER BY m.deleted_at DESC"
            : " ORDER BY m.npm ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    // Hitung jumlah data aktif dan sampah
    public function countByStatus(): array
    {
        $role = session()->get('role');

        if ($role === 'dosen' && session()->get('jurusan_id')) {
            $jurusanId = (int) session()->get('jurusan_id');
            $aktif = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NULL AND jurusan_id = ?", [$jurusanId])->getRowArray()['total'] ?? 0;
            $trash = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NOT NULL AND jurusan_id = ?", [$jurusanId])->getRowArray()['total'] ?? 0;
        } elseif ($role === 'mahasiswa' && session()->get('npm')) {
            $npm   = (string) session()->get('npm');
            $aktif = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NULL AND npm = ?", [$npm])->getRowArray()['total'] ?? 0;
            $trash = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NOT NULL AND npm = ?", [$npm])->getRowArray()['total'] ?? 0;
        } else {
            $aktif = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NULL")->getRowArray()['total'] ?? 0;
            $trash = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NOT NULL")->getRowArray()['total'] ?? 0;
        }

        return [
            'aktif' => (int) $aktif,
            'trash' => (int) $trash,
        ];
    }

    // Ambil semua data jurusan
    public function getAllJurusan(): array
    {
        if (! $this->db->tableExists('jurusan')) {
            return [];
        }

        return $this->db->query("SELECT * FROM jurusan ORDER BY nama_jurusan ASC")->getResultArray();
    }

    // Ambil 1 data mahasiswa berdasarkan NPM (termasuk yang ada di sampah)
    public function findByNpm(string $npm): ?array
    {
        $row = $this->db->query("
            SELECT m.*, j.nama_jurusan
            FROM mahasiswa m
            LEFT JOIN jurusan j ON m.jurusan_id = j.id_jurusan
            WHERE m.npm = ?
        ", [$npm])->getRowArray();

        return $row ?: null;
    }

    // Buat username unik otomatis dari nama depan mahasiswa
    private function generateUsername(string $nama): string
    {
        $parts = preg_split('/\s+/', trim($nama));
        $base  = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $parts[0] ?? 'mahasiswa'));

        if ($base === '') {
            $base = 'mahasiswa';
        }

        $username = $base;
        $counter  = 2;

        while (true) {
            $row = $this->db->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE username = ?", [$username])->getRowArray();
            if ((int) ($row['total'] ?? 0) === 0) {
                return $username;
            }
            $username = $base . $counter;
            $counter++;
        }
    }

    // Simpan data mahasiswa baru (+ username nama depan & password default 1234)
    public function insertMahasiswa(array $data): bool
    {
        if ($this->db->fieldExists('username', 'mahasiswa') && $this->db->fieldExists('password', 'mahasiswa')) {
            $username = $this->generateUsername((string) $data['nama']);
            $this->db->query("
                INSERT INTO mahasiswa (npm, nama, username, password, jurusan_id, angkatan)
                VALUES (?, ?, ?, ?, ?, ?)
            ", [
                $data['npm'],
                $data['nama'],
                $username,
                '1234',
                $data['jurusan_id'],
                $data['angkatan'],
            ]);
        } else {
            $this->db->query("
                INSERT INTO mahasiswa (npm, nama, jurusan_id, angkatan)
                VALUES (?, ?, ?, ?)
            ", [
                $data['npm'],
                $data['nama'],
                $data['jurusan_id'],
                $data['angkatan'],
            ]);
        }

        return $this->db->affectedRows() > 0;
    }

    // Perbarui data mahasiswa aktif
    public function updateMahasiswa(array $data): bool
    {
        return $this->db->table('mahasiswa')
            ->where('npm', $data['npm'])
            ->where('deleted_at', null)
            ->update([
                'nama'       => $data['nama'],
                'jurusan_id' => $data['jurusan_id'],
                'angkatan'   => $data['angkatan'],
            ]);
    }

    // Soft delete: pindahkan ke sampah
    public function softDeleteMahasiswa(string $npm): bool
    {
        $this->db->query(
            "UPDATE mahasiswa SET deleted_at = CURRENT_TIMESTAMP WHERE npm = ? AND deleted_at IS NULL",
            [$npm]
        );

        return $this->db->affectedRows() > 0;
    }

    // Restore: pulihkan dari sampah
    public function restoreMahasiswa(string $npm): bool
    {
        $this->db->query(
            "UPDATE mahasiswa SET deleted_at = NULL WHERE npm = ? AND deleted_at IS NOT NULL",
            [$npm]
        );

        return $this->db->affectedRows() > 0;
    }

    // Hitung data turunan sebelum hapus permanen
    public function hitungTurunan(string $npm): array
    {
        $krs   = $this->db->tableExists('krs')
            ? ($this->db->query("SELECT COUNT(*) AS total FROM krs WHERE npm = ?", [$npm])->getRowArray()['total'] ?? 0)
            : 0;
        $nilai = $this->db->tableExists('nilai')
            ? ($this->db->query("SELECT COUNT(*) AS total FROM nilai WHERE npm = ?", [$npm])->getRowArray()['total'] ?? 0)
            : 0;
        $ipk   = $this->db->tableExists('ipk')
            ? ($this->db->query("SELECT COUNT(*) AS total FROM ipk WHERE npm = ?", [$npm])->getRowArray()['total'] ?? 0)
            : 0;

        return [
            'krs'   => (int) $krs,
            'nilai' => (int) $nilai,
            'ipk'   => (int) $ipk,
        ];
    }

    // Force delete: hapus permanen dari database
    public function forceDeleteMahasiswa(string $npm): bool
    {
        $this->db->query("DELETE FROM mahasiswa WHERE npm = ?", [$npm]);

        return $this->db->affectedRows() > 0;
    }
}