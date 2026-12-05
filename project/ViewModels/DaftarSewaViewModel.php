<?php

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk entitas Daftar Sewa (transaksi booking lapangan).
 * Menggabungkan DaftarSewaModel, LapanganModel, dan PenyewaModel untuk
 * membentuk daftar jadwal serta dropdown pilihan lapangan dan penyewa.
 */
class DaftarSewaViewModel extends BaseViewModel
{
    public function __construct(
        private DaftarSewaModel $sewaModel,
        private LapanganModel $lapanganModel,
        private PenyewaModel $penyewaModel
    ) {}

    /**
     * Menyiapkan baris tabel HTML untuk seluruh jadwal booking lapangan.
     */
    public function renderList(string $viewPath, string $error = ''): string
    {
        $sewas = $this->sewaModel->getAll();
        $rowsHtml = '';

        foreach ($sewas as $item) {
            $id = (int) $item['id_daftar_sewa'];
            $tanggal = $this->escape((string) $item['tanggal_sewa']);
            $jamMulai = $this->escape(substr((string) $item['jam_mulai'], 0, 5));
            $jamSelesai = $this->escape(substr((string) $item['jam_selesai'], 0, 5));
            $lapangan = $this->escape((string) $item['nama_lapangan'] . ' (' . $item['jenis_lapangan'] . ')');
            $penyewa = $this->escape('[' . $item['jenis_penyewa'] . '] ' . $item['nama_penyewa']);

            $rowsHtml .= "<tr>
                <td>{$tanggal}</td>
                <td>{$jamMulai} - {$jamSelesai}</td>
                <td>{$lapangan}</td>
                <td>{$penyewa}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=sewa&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=sewa&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus jadwal sewa ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Sewa Lapangan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{sewa_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ], $error);
    }

    /**
     * Menyiapkan dropdown lapangan, dropdown penyewa, dan nilai form tambah/edit sewa.
     */
    public function renderForm(string $viewPath, ?int $id = null, string $error = ''): string
    {
        $sewa = $id !== null ? $this->sewaModel->getById($id) : null;
        $isEdit = $sewa !== null;

        $selectedLapanganId = $isEdit ? (string) $sewa['id_lapangan'] : '';
        $selectedPenyewaId = $isEdit ? (string) $sewa['id_penyewa'] : '';

        $lapanganOptions = '';
        foreach ($this->lapanganModel->getAll() as $lapangan) {
            $lapanganId = (string) $lapangan['id_lapangan'];
            $selected = $lapanganId === $selectedLapanganId ? ' selected' : '';
            $label = $this->escape($lapanganId . ' - ' . $lapangan['nama_lapangan'] . ' (' . $lapangan['jenis_lapangan'] . ')');
            $lapanganOptions .= "<option value=\"{$this->escape($lapanganId)}\"{$selected}>{$label}</option>";
        }

        $penyewaOptions = '';
        foreach ($this->penyewaModel->getAllWithDetails() as $penyewa) {
            $penyewaId = (string) $penyewa['id_penyewa'];
            $selected = $penyewaId === $selectedPenyewaId ? ' selected' : '';
            $label = $this->escape('[' . $penyewa['jenis_penyewa'] . '] ' . $penyewaId . ' - ' . $penyewa['nama_tampil']);
            $penyewaOptions .= "<option value=\"{$this->escape($penyewaId)}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Jadwal Sewa' : 'Tambah Jadwal Sewa';
        $formAction = $isEdit
            ? 'index.php?entity=sewa&action=update&id=' . (int) $sewa['id_daftar_sewa']
            : 'index.php?entity=sewa&action=save';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{lapangan_options}}' => $lapanganOptions,
            '{{penyewa_options}}' => $penyewaOptions,
            '{{tanggal_sewa}}' => $isEdit ? $this->escape((string) $sewa['tanggal_sewa']) : '',
            '{{jam_mulai}}' => $isEdit ? $this->escape(substr((string) $sewa['jam_mulai'], 0, 5)) : '',
            '{{jam_selesai}}' => $isEdit ? $this->escape(substr((string) $sewa['jam_selesai'], 0, 5)) : '',
        ], $error);
    }

    public function addSewa(string $idLapangan, string $idPenyewa, string $tanggalSewa, string $jamMulai, string $jamSelesai): bool
    {
        return $this->sewaModel->create($idLapangan, $idPenyewa, $tanggalSewa, $jamMulai, $jamSelesai);
    }

    public function updateSewa(int $idDaftarSewa, string $idLapangan, string $idPenyewa, string $tanggalSewa, string $jamMulai, string $jamSelesai): bool
    {
        return $this->sewaModel->update($idDaftarSewa, $idLapangan, $idPenyewa, $tanggalSewa, $jamMulai, $jamSelesai);
    }

    public function deleteSewa(int $idDaftarSewa): bool
    {
        return $this->sewaModel->delete($idDaftarSewa);
    }
}
