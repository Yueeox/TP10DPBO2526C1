<?php

/**
 * Model untuk mengelola data tabel `ketua_himpunan`.
 * Catatan trigger database:
 * - INSERT pada `ketua_himpunan` otomatis mendaftarkan `id_himpunan` ke tabel `penyewa` sebagai 'Himpunan'.
 * - DELETE pada `ketua_himpunan` otomatis menghapus baris terkait di tabel `penyewa`.
 */
class KetuaHimpunanModel
{
    public function __construct(private PDO $db) {}

    /**
     * Mengambil seluruh data ketua himpunan diurutkan berdasarkan ID.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id_himpunan, nama_himpunan, nama_kahim
             FROM ketua_himpunan
             ORDER BY id_himpunan ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu data ketua himpunan berdasarkan id_himpunan.
     */
    public function getById(string $idHimpunan): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_himpunan, nama_himpunan, nama_kahim
             FROM ketua_himpunan
             WHERE id_himpunan = :id_himpunan'
        );
        $stmt->execute([':id_himpunan' => $idHimpunan]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan data himpunan baru.
     * Trigger `trg_before_insert_himpunan` memvalidasi format `^H[0-9]{3}$` dan mengisi tabel `penyewa`.
     */
    public function create(string $idHimpunan, string $namaHimpunan, string $namaKahim): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO ketua_himpunan (id_himpunan, nama_himpunan, nama_kahim)
             VALUES (:id_himpunan, :nama_himpunan, :nama_kahim)'
        );

        return $stmt->execute([
            ':id_himpunan' => $idHimpunan,
            ':nama_himpunan' => $namaHimpunan,
            ':nama_kahim' => $namaKahim,
        ]);
    }

    /**
     * Memperbarui nama himpunan dan nama ketua himpunan.
     */
    public function update(string $idHimpunan, string $namaHimpunan, string $namaKahim): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE ketua_himpunan
             SET nama_himpunan = :nama_himpunan,
                 nama_kahim = :nama_kahim
             WHERE id_himpunan = :id_himpunan'
        );

        return $stmt->execute([
            ':id_himpunan' => $idHimpunan,
            ':nama_himpunan' => $namaHimpunan,
            ':nama_kahim' => $namaKahim,
        ]);
    }

    /**
     * Menghapus data himpunan.
     * Akan gagal jika masih tercatat di `daftar_sewa` (ON DELETE RESTRICT pada `penyewa`).
     */
    public function delete(string $idHimpunan): bool
    {
        $stmt = $this->db->prepare('DELETE FROM ketua_himpunan WHERE id_himpunan = :id_himpunan');

        return $stmt->execute([':id_himpunan' => $idHimpunan]);
    }
}
