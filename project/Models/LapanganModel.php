<?php

/**
 * Model untuk mengelola data tabel `lapangan`.
 * Bertanggung jawab atas operasi CRUD langsung ke database.
 */
class LapanganModel
{
    public function __construct(private PDO $db) {}

    /**
     * Mengambil seluruh data lapangan diurutkan berdasarkan ID.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id_lapangan, nama_lapangan, jenis_lapangan, ukuran_lapangan
             FROM lapangan
             ORDER BY id_lapangan ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu data lapangan berdasarkan id_lapangan.
     */
    public function getById(string $idLapangan): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_lapangan, nama_lapangan, jenis_lapangan, ukuran_lapangan
             FROM lapangan
             WHERE id_lapangan = :id_lapangan'
        );
        $stmt->execute([':id_lapangan' => $idLapangan]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan lapangan baru.
     * Constraint database `chk_id_lapangan` mewajibkan format ID `^L[0-9]{3}$`.
     */
    public function create(string $idLapangan, string $namaLapangan, string $jenisLapangan, int $ukuranLapangan): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO lapangan (id_lapangan, nama_lapangan, jenis_lapangan, ukuran_lapangan)
             VALUES (:id_lapangan, :nama_lapangan, :jenis_lapangan, :ukuran_lapangan)'
        );

        return $stmt->execute([
            ':id_lapangan' => $idLapangan,
            ':nama_lapangan' => $namaLapangan,
            ':jenis_lapangan' => $jenisLapangan,
            ':ukuran_lapangan' => $ukuranLapangan,
        ]);
    }

    /**
     * Memperbarui data lapangan berdasarkan id_lapangan.
     */
    public function update(string $idLapangan, string $namaLapangan, string $jenisLapangan, int $ukuranLapangan): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE lapangan
             SET nama_lapangan = :nama_lapangan,
                 jenis_lapangan = :jenis_lapangan,
                 ukuran_lapangan = :ukuran_lapangan
             WHERE id_lapangan = :id_lapangan'
        );

        return $stmt->execute([
            ':id_lapangan' => $idLapangan,
            ':nama_lapangan' => $namaLapangan,
            ':jenis_lapangan' => $jenisLapangan,
            ':ukuran_lapangan' => $ukuranLapangan,
        ]);
    }

    /**
     * Menghapus data lapangan.
     * Akan gagal (PDOException) jika lapangan masih dipakai di `daftar_sewa` (ON DELETE RESTRICT).
     */
    public function delete(string $idLapangan): bool
    {
        $stmt = $this->db->prepare('DELETE FROM lapangan WHERE id_lapangan = :id_lapangan');

        return $stmt->execute([':id_lapangan' => $idLapangan]);
    }
}
