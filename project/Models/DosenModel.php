<?php

/**
 * Model untuk mengelola data tabel `dosen`.
 * Catatan trigger database:
 * - INSERT pada `dosen` otomatis mendaftarkan `id_dosen` ke tabel `penyewa` sebagai 'Dosen'.
 * - DELETE pada `dosen` otomatis menghapus baris terkait di tabel `penyewa`.
 */
class DosenModel
{
    public function __construct(private PDO $db) {}

    /**
     * Mengambil seluruh data dosen diurutkan berdasarkan ID.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id_dosen, nama_dosen, fakultas_dosen
             FROM dosen
             ORDER BY id_dosen ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu data dosen berdasarkan id_dosen.
     */
    public function getById(string $idDosen): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_dosen, nama_dosen, fakultas_dosen
             FROM dosen
             WHERE id_dosen = :id_dosen'
        );
        $stmt->execute([':id_dosen' => $idDosen]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan dosen baru.
     * Trigger `trg_before_insert_dosen` memvalidasi format `^D[0-9]{3}$` dan mengisi tabel `penyewa`.
     */
    public function create(string $idDosen, string $namaDosen, string $fakultasDosen): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO dosen (id_dosen, nama_dosen, fakultas_dosen)
             VALUES (:id_dosen, :nama_dosen, :fakultas_dosen)'
        );

        return $stmt->execute([
            ':id_dosen' => $idDosen,
            ':nama_dosen' => $namaDosen,
            ':fakultas_dosen' => $fakultasDosen,
        ]);
    }

    /**
     * Memperbarui nama dan fakultas dosen.
     */
    public function update(string $idDosen, string $namaDosen, string $fakultasDosen): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE dosen
             SET nama_dosen = :nama_dosen,
                 fakultas_dosen = :fakultas_dosen
             WHERE id_dosen = :id_dosen'
        );

        return $stmt->execute([
            ':id_dosen' => $idDosen,
            ':nama_dosen' => $namaDosen,
            ':fakultas_dosen' => $fakultasDosen,
        ]);
    }

    /**
     * Menghapus data dosen.
     * Akan gagal jika masih tercatat di `daftar_sewa` (ON DELETE RESTRICT pada `penyewa`).
     */
    public function delete(string $idDosen): bool
    {
        $stmt = $this->db->prepare('DELETE FROM dosen WHERE id_dosen = :id_dosen');

        return $stmt->execute([':id_dosen' => $idDosen]);
    }
}
