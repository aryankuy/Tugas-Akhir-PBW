<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table      = 'absensi';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public function getAllMahasiswa(): array
    {
        $sql = "
            SELECT m.npm, m.nama, m.angkatan, j.nama_jurusan
            FROM mahasiswa m
            LEFT JOIN jurusan j ON m.jurusan_id = j.id_jurusan
            WHERE m.deleted_at IS NULL
        ";

        $params = [];
        $role   = session()->get('role');

        if ($role === 'dosen' && session()->get('jurusan_id')) {
            $sql     .= " AND m.jurusan_id = ?";
            $params[] = (int) session()->get('jurusan_id');
        } elseif ($role === 'mahasiswa' && session()->get('npm')) {
            $sql     .= " AND m.npm = ?";
            $params[] = (string) session()->get('npm');
        }

        $sql .= " ORDER BY m.nama ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getMahasiswaByNpm(string $npm): ?array
    {
        $sql = "
            SELECT m.npm, m.nama, m.angkatan, j.nama_jurusan
            FROM mahasiswa m
            LEFT JOIN jurusan j ON m.jurusan_id = j.id_jurusan
            WHERE m.deleted_at IS NULL
              AND m.npm = ?
        ";

        $params = [$npm];
        $role   = session()->get('role');

        if ($role === 'dosen' && session()->get('jurusan_id')) {
            $sql     .= " AND m.jurusan_id = ?";
            $params[] = (int) session()->get('jurusan_id');
        } elseif ($role === 'mahasiswa' && session()->get('npm')) {
            $sql     .= " AND m.npm = ?";
            $params[] = (string) session()->get('npm');
        }

        $sql .= " LIMIT 1";

        $row = $this->db->query($sql, $params)->getRowArray();

        return $row ?: null;
    }

    public function cariMahasiswa(string $keyword): array
    {
        $like = '%' . trim($keyword) . '%';

        $sql = "
            SELECT m.npm, m.nama, m.angkatan, j.nama_jurusan
            FROM mahasiswa m
            LEFT JOIN jurusan j ON m.jurusan_id = j.id_jurusan
            WHERE m.deleted_at IS NULL
              AND (m.npm LIKE ? OR m.nama LIKE ?)
        ";

        $params = [$like, $like];
        $role   = session()->get('role');

        if ($role === 'dosen' && session()->get('jurusan_id')) {
            $sql     .= " AND m.jurusan_id = ?";
            $params[] = (int) session()->get('jurusan_id');
        } elseif ($role === 'mahasiswa' && session()->get('npm')) {
            $sql     .= " AND m.npm = ?";
            $params[] = (string) session()->get('npm');
        }

        $sql .= " ORDER BY m.nama ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function rekapByMahasiswa(string $npm): array
    {
        $sql = "
            SELECT 
                mk.kode_mk,
                mk.nama_mk,
                mk.sks,
                mk.semester,
                COUNT(a.id) AS total_pertemuan,
                COALESCE(SUM(CASE WHEN a.status = 'hadir' THEN 1 ELSE 0 END), 0) AS hadir,
                COALESCE(SUM(CASE WHEN a.status = 'izin' THEN 1 ELSE 0 END), 0) AS izin,
                COALESCE(SUM(CASE WHEN a.status = 'sakit' THEN 1 ELSE 0 END), 0) AS sakit,
                COALESCE(SUM(CASE WHEN a.status = 'alfa' THEN 1 ELSE 0 END), 0) AS alfa
            FROM (
                SELECT kode_mk FROM krs WHERE npm = ?
                UNION
                SELECT kode_mk FROM absensi WHERE npm = ?
            ) list_mk
            JOIN mata_kuliah mk ON list_mk.kode_mk = mk.kode_mk
            LEFT JOIN absensi a ON a.kode_mk = mk.kode_mk AND a.npm = ?
        ";

        $params = [$npm, $npm, $npm];

        if (session()->get('role') === 'dosen' && session()->get('id_dosen')) {
            $sql     .= " WHERE mk.id_dosen = ?";
            $params[] = (int) session()->get('id_dosen');
        }

        $sql .= "
            GROUP BY mk.kode_mk, mk.nama_mk, mk.sks, mk.semester
            ORDER BY mk.semester ASC, mk.kode_mk ASC
        ";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function byMahasiswa(string $npm): array
    {
        $sql = "
            SELECT a.*, mk.kode_mk, mk.nama_mk
            FROM absensi a
            LEFT JOIN mata_kuliah mk ON a.kode_mk = mk.kode_mk
            WHERE a.npm = ?
        ";

        $params = [$npm];

        if (session()->get('role') === 'dosen' && session()->get('id_dosen')) {
            $sql     .= " AND mk.id_dosen = ?";
            $params[] = (int) session()->get('id_dosen');
        }

        $sql .= " ORDER BY a.tanggal DESC, a.id DESC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function statsByMahasiswa(string $npm): array
    {
        $sql = "
            SELECT a.status, COUNT(*) AS total
            FROM absensi a
            LEFT JOIN mata_kuliah mk ON a.kode_mk = mk.kode_mk
            WHERE a.npm = ?
        ";

        $params = [$npm];

        if (session()->get('role') === 'dosen' && session()->get('id_dosen')) {
            $sql     .= " AND mk.id_dosen = ?";
            $params[] = (int) session()->get('id_dosen');
        }

        $sql .= " GROUP BY a.status";

        $result = $this->db->query($sql, $params)->getResultArray();

        $stats = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alfa' => 0];
        foreach ($result as $row) {
            $stats[$row['status']] = (int) $row['total'];
        }

        return $stats;
    }

    public function findById($id): ?array
    {
        $row = $this->db->query("
            SELECT a.*, m.nama AS nama_mahasiswa, m.jurusan_id, mk.kode_mk, mk.nama_mk, mk.id_dosen
            FROM absensi a
            LEFT JOIN mahasiswa m ON a.npm = m.npm
            LEFT JOIN mata_kuliah mk ON a.kode_mk = mk.kode_mk
            WHERE a.id = ?
        ", [$id])->getRowArray();

        return $row ?: null;
    }

    public function updateAbsensi(int $id, string $status, string $keterangan = ''): bool
    {
        $ket = $keterangan !== '' ? $keterangan : null;

        $this->db->query(
            "UPDATE absensi SET status = ?, keterangan = ? WHERE id = ?",
            [$status, $ket, $id]
        );

        return $this->db->affectedRows() >= 0;
    }

    public function deleteAbsensi($id): bool
    {
        $this->db->query("DELETE FROM absensi WHERE id = ?", [$id]);
        return $this->db->affectedRows() > 0;
    }
}