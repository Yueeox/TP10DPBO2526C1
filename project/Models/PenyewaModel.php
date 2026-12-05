<?php

/**
 * Model read-only untuk tabel supertype `penyewa`.
 * Data pada `penyewa` dikelola otomatis oleh trigger tabel `dosen` dan `ketua_himpunan`,
 * sehingga model ini digunakan untuk menggabungkan identitas penyewa pada form `daftar_sewa`.
 */
class PenyewaModel
{
    public function __construct(private PDO $db) {}

    /**
     * Mengambil semua penyewa beserta nama lengkapnya dari tabel `dosen` atau `ketua_himpunan`.
     */
    public function getAllWithDetails(): array
    {
        $query = "SELECT p.id_penyewa,
                         p.jenis_penyewa,
                         COALESCE(d.nama_dosen, CONCAT(kh.nama_himpunan, ' (Kahim: ', kh.nama_kahim, ')')) AS nama_tampil
                  FROM penyewa p
                  LEFT JOIN dosen d ON p.id_penyewa = d.id_dosen
                  LEFT JOIN ketua_himpunan kh ON p.id_penyewa = kh.id_himpunan
                  ORDER BY p.jenis_penyewa ASC, p.id_penyewa ASC";

        $stmt = $this->db->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
