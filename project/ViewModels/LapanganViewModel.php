<?php

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk entitas Lapangan.
 * Menjembatani LapanganModel dengan template HTML `lapangan_list.html` dan `lapangan_form.html`.
 */
class LapanganViewModel extends BaseViewModel
{
    public function __construct(private LapanganModel $model) {}

    /**
     * Menyiapkan baris tabel HTML untuk daftar lapangan.
     */
    public function renderList(string $viewPath, string $error = ''): string
    {
        $lapangans = $this->model->getAll();
        $rowsHtml = '';

        foreach ($lapangans as $item) {
            $id = (string) $item['id_lapangan'];
            $idEsc = $this->escape($id);
            $idUrl = urlencode($id);
            $nama = $this->escape((string) $item['nama_lapangan']);
            $jenis = $this->escape((string) $item['jenis_lapangan']);
            $ukuran = (int) $item['ukuran_lapangan'];

            $rowsHtml .= "<tr>
                <td>{$idEsc}</td>
                <td>{$nama}</td>
                <td>{$jenis}</td>
                <td>{$ukuran} m&sup2;</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=lapangan&action=edit&id={$idUrl}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=lapangan&action=delete&id={$idUrl}\" onclick=\"return confirm('Yakin ingin menghapus lapangan {$idEsc}?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Lapangan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{lapangan_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ], $error);
    }

    /**
     * Menyiapkan binding form tambah atau edit lapangan.
     */
    public function renderForm(string $viewPath, ?string $id = null, string $error = ''): string
    {
        $lapangan = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $lapangan !== null;

        $formTitle = $isEdit ? 'Edit Lapangan' : 'Tambah Lapangan';
        $formAction = $isEdit
            ? 'index.php?entity=lapangan&action=update&id=' . urlencode((string) $lapangan['id_lapangan'])
            : 'index.php?entity=lapangan&action=save';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{id_lapangan}}' => $isEdit ? $this->escape((string) $lapangan['id_lapangan']) : '',
            '{{id_readonly}}' => $isEdit ? 'readonly' : '',
            '{{nama_lapangan}}' => $isEdit ? $this->escape((string) $lapangan['nama_lapangan']) : '',
            '{{jenis_lapangan}}' => $isEdit ? $this->escape((string) $lapangan['jenis_lapangan']) : '',
            '{{ukuran_lapangan}}' => $isEdit ? $this->escape((string) $lapangan['ukuran_lapangan']) : '',
        ], $error);
    }

    public function addLapangan(string $idLapangan, string $namaLapangan, string $jenisLapangan, int $ukuranLapangan): bool
    {
        return $this->model->create($idLapangan, $namaLapangan, $jenisLapangan, $ukuranLapangan);
    }

    public function updateLapangan(string $idLapangan, string $namaLapangan, string $jenisLapangan, int $ukuranLapangan): bool
    {
        return $this->model->update($idLapangan, $namaLapangan, $jenisLapangan, $ukuranLapangan);
    }

    public function deleteLapangan(string $idLapangan): bool
    {
        return $this->model->delete($idLapangan);
    }
}
