<?php

/**
 * Model untuk mengelola data transaksi booking pada tabel `daftar_sewa`.
 * Validasi bentrok jadwal dan aturan `jam_selesai > jam_mulai` dijaga langsung
 * oleh constraint serta trigger `trg_before_insert_sewa` dan `trg_before_update_sewa`.
 */
class DaftarSewaModel
{
    public function __construct(private PDO $db) {}

    /**
     * Mengambil seluruh jadwal sewa beserta detail lapangan dan nama penyewa (Dosen/Himpunan).
     */
    public function getAll(): array
    {
        $query = "SELECT ds.id_daftar_sewa,
                         ds.id_lapangan,
                         ds.id_penyewa,
                         ds.tanggal_sewa,
                         ds.jam_mulai,
                         ds.jam_selesai,
                         l.nama_lapangan,
                         l.jenis_lapangan,
                         p.jenis_penyewa,
                         COALESCE(d.nama_dosen, kh.nama_himpunan) AS nama_penyewa
                  FROM daftar_sewa ds
                  JOIN lapangan l ON ds.id_lapangan = l.id_lapangan
                  JOIN penyewa p ON ds.id_penyewa = p.id_penyewa
                  LEFT JOIN dosen d ON p.id_penyewa = d.id_dosen
                  LEFT JOIN ketua_himpunan kh ON p.id_penyewa = kh.id_himpunan
                  ORDER BY ds.tanggal_sewa DESC, ds.jam_mulai ASC";

        $stmt = $this->db->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu data sewa berdasarkan id_daftar_sewa.
     */
    public function getById(int $idDaftarSewa): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_daftar_sewa, id_lapangan, id_penyewa, tanggal_sewa, jam_mulai, jam_selesai
             FROM daftar_sewa
             WHERE id_daftar_sewa = :id_daftar_sewa'
        );
        $stmt->execute([':id_daftar_sewa' => $idDaftarSewa]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /**
     * Menyimpan jadwal sewa baru.
     */
    public function create(
        string $idLapangan,
        string $idPenyewa,
        string $tanggalSewa,
        string $jamMulai,
        string $jamSelesai
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO daftar_sewa (id_lapangan, id_penyewa, tanggal_sewa, jam_mulai, jam_selesai)
             VALUES (:id_lapangan, :id_penyewa, :tanggal_sewa, :jam_mulai, :jam_selesai)'
        );

        return $stmt->execute([
            ':id_lapangan' => $idLapangan,
            ':id_penyewa' => $idPenyewa,
            ':tanggal_sewa' => $tanggalSewa,
            ':jam_mulai' => $jamMulai,
            ':jam_selesai' => $jamSelesai,
        ]);
    }

    /**
     * Memperbarui jadwal sewa yang sudah ada.
     */
    public function update(
        int $idDaftarSewa,
        string $idLapangan,
        string $idPenyewa,
        string $tanggalSewa,
        string $jamMulai,
        string $jamSelesai
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE daftar_sewa
             SET id_lapangan = :id_lapangan,
                 id_penyewa = :id_penyewa,
                 tanggal_sewa = :tanggal_sewa,
                 jam_mulai = :jam_mulai,
                 jam_selesai = :jam_selesai
             WHERE id_daftar_sewa = :id_daftar_sewa'
        );

        return $stmt->execute([
            ':id_daftar_sewa' => $idDaftarSewa,
            ':id_lapangan' => $idLapangan,
            ':id_penyewa' => $idPenyewa,
            ':tanggal_sewa' => $tanggalSewa,
            ':jam_mulai' => $jamMulai,
            ':jam_selesai' => $jamSelesai,
        ]);
    }

    /**
     * Menghapus jadwal sewa berdasarkan id_daftar_sewa.
     */
    public function delete(int $idDaftarSewa): bool
    {
        $stmt = $this->db->prepare('DELETE FROM daftar_sewa WHERE id_daftar_sewa = :id_daftar_sewa');

        return $stmt->execute([':id_daftar_sewa' => $idDaftarSewa]);
    }
}
