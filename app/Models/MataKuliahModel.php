<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table      = 'mata_kuliah';
    protected $primaryKey = 'kode_mk';
    protected $returnType = 'array';

    public function all(string $mode = 'aktif'): array
    {
        $sql = "
            SELECT mk.*, d.nama_dosen, j.nama_jurusan
            FROM mata_kuliah mk
            LEFT JOIN dosen d ON mk.id_dosen = d.id_dosen
            LEFT JOIN jurusan j ON d.jurusan_id = j.id_jurusan
            WHERE 1=1
        ";

        $params = [];

        if ($mode === 'trash') {
            $sql .= " AND mk.deleted_at IS NOT NULL";
        } else {
            $sql .= " AND mk.deleted_at IS NULL";
        }

        if (in_array(session()->get('role'), ['dosen', 'mahasiswa'], true) && session()->get('jurusan_id')) {
            $sql     .= " AND d.jurusan_id = ?";
            $params[] = (int) session()->get('jurusan_id');
        }

        $sql .= " ORDER BY mk.semester ASC, mk.kode_mk ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function countByStatus(): array
    {
        $sql = "
            SELECT
                SUM(CASE WHEN mk.deleted_at IS NULL THEN 1 ELSE 0 END) AS aktif,
                SUM(CASE WHEN mk.deleted_at IS NOT NULL THEN 1 ELSE 0 END) AS trash
            FROM mata_kuliah mk
            LEFT JOIN dosen d ON mk.id_dosen = d.id_dosen
            WHERE 1=1
        ";

        $params = [];

        if (in_array(session()->get('role'), ['dosen', 'mahasiswa'], true) && session()->get('jurusan_id')) {
            $sql     .= " AND d.jurusan_id = ?";
            $params[] = (int) session()->get('jurusan_id');
        }

        $row = $this->db->query($sql, $params)->getRowArray();

        return [
            'aktif' => (int) ($row['aktif'] ?? 0),
            'trash' => (int) ($row['trash'] ?? 0),
        ];
    }

    public function findByKode(string $kodeMk): ?array
    {
        $row = $this->db->query("
            SELECT mk.*, d.nama_dosen, j.nama_jurusan
            FROM mata_kuliah mk
            LEFT JOIN dosen d ON mk.id_dosen = d.id_dosen
            LEFT JOIN jurusan j ON d.jurusan_id = j.id_jurusan
            WHERE mk.kode_mk = ?
            LIMIT 1
        ", [$kodeMk])->getRowArray();

        return $row ?: null;
    }

    public function cekKodeUnik(string $kodeMk, ?string $excludeKode = null): bool
    {
        if ($excludeKode !== null && $excludeKode !== '') {
            $row = $this->db->query(
                "SELECT COUNT(*) AS total FROM mata_kuliah WHERE kode_mk = ? AND kode_mk != ?",
                [$kodeMk, $excludeKode]
            )->getRowArray();
        } else {
            $row = $this->db->query(
                "SELECT COUNT(*) AS total FROM mata_kuliah WHERE kode_mk = ?",
                [$kodeMk]
            )->getRowArray();
        }

        return (int) ($row['total'] ?? 0) > 0;
    }

    public function getAllDosen(): array
    {
        return $this->db->query("
            SELECT d.*, j.nama_jurusan
            FROM dosen d
            LEFT JOIN jurusan j ON d.jurusan_id = j.id_jurusan
            ORDER BY d.nama_dosen ASC
        ")->getResultArray();
    }

    public function getAllJurusan(): array
    {
        return $this->db->query("
            SELECT * FROM jurusan ORDER BY nama_jurusan ASC
        ")->getResultArray();
    }

    public function createMataKuliah(array $data): bool
    {
        $this->db->query("
            INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, id_dosen, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $data['kode_mk'],
            $data['nama_mk'],
            $data['sks'],
            $data['semester'],
            $data['id_dosen'],
        ]);

        return $this->db->affectedRows() > 0;
    }

    public function updateMataKuliah(array $data): bool
    {
        $this->db->query("
            UPDATE mata_kuliah
            SET kode_mk = ?, nama_mk = ?, sks = ?, semester = ?, id_dosen = ?, updated_at = NOW()
            WHERE kode_mk = ?
        ", [
            $data['kode_mk'],
            $data['nama_mk'],
            $data['sks'],
            $data['semester'],
            $data['id_dosen'],
            $data['id'],
        ]);

        return $this->db->affectedRows() >= 0;
    }

    public function softDeleteMataKuliah(string $kodeMk): bool
    {
        $this->db->query(
            "UPDATE mata_kuliah SET deleted_at = NOW() WHERE kode_mk = ? AND deleted_at IS NULL",
            [$kodeMk]
        );

        return $this->db->affectedRows() > 0;
    }

    public function restoreMataKuliah(string $kodeMk): bool
    {
        $this->db->query(
            "UPDATE mata_kuliah SET deleted_at = NULL WHERE kode_mk = ? AND deleted_at IS NOT NULL",
            [$kodeMk]
        );

        return $this->db->affectedRows() > 0;
    }

    public function hitungTurunan(string $kodeMk): array
    {
        $tables = ['krs', 'absensi', 'nilai', 'mk_wajib'];
        $counts = ['krs' => 0, 'absensi' => 0, 'nilai' => 0, 'mk_wajib' => 0];

        foreach ($tables as $tbl) {
            if ($this->db->tableExists($tbl) && $this->db->fieldExists('kode_mk', $tbl)) {
                $row = $this->db->query(
                    "SELECT COUNT(*) AS total FROM {$tbl} WHERE kode_mk = ?",
                    [$kodeMk]
                )->getRowArray();

                $counts[$tbl] = (int) ($row['total'] ?? 0);
            }
        }

        return $counts;
    }

    public function forceDeleteMataKuliah(string $kodeMk): bool
    {
        $this->db->query("DELETE FROM mata_kuliah WHERE kode_mk = ?", [$kodeMk]);
        return $this->db->affectedRows() > 0;
    }

    public function deleteMataKuliah(string $kodeMk): bool
    {
        return $this->softDeleteMataKuliah($kodeMk);
    }
}