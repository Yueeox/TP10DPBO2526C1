<?php

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk entitas Ketua Himpunan (salah satu jenis penyewa).
 * Menjembatani KetuaHimpunanModel dengan template HTML `himpunan_list.html` dan `himpunan_form.html`.
 */
class KetuaHimpunanViewModel extends BaseViewModel
{
    public function __construct(private KetuaHimpunanModel $model) {}

    /**
     * Menyiapkan baris tabel HTML untuk daftar himpunan.
     */
    public function renderList(string $viewPath, string $error = ''): string
    {
        $himpunans = $this->model->getAll();
        $rowsHtml = '';

        foreach ($himpunans as $item) {
            $id = (string) $item['id_himpunan'];
            $idEsc = $this->escape($id);
            $idUrl = urlencode($id);
            $namaHimpunan = $this->escape((string) $item['nama_himpunan']);
            $namaKahim = $this->escape((string) $item['nama_kahim']);

            $rowsHtml .= "<tr>
                <td>{$idEsc}</td>
                <td>{$namaHimpunan}</td>
                <td>{$namaKahim}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=himpunan&action=edit&id={$idUrl}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=himpunan&action=delete&id={$idUrl}\" onclick=\"return confirm('Yakin ingin menghapus himpunan {$idEsc}?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Penyewa (Himpunan)';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{himpunan_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ], $error);
    }

    /**
     * Menyiapkan binding form tambah atau edit himpunan.
     */
    public function renderForm(string $viewPath, ?string $id = null, string $error = ''): string
    {
        $himpunan = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $himpunan !== null;

        $formTitle = $isEdit ? 'Edit Himpunan' : 'Tambah Himpunan';
        $formAction = $isEdit
            ? 'index.php?entity=himpunan&action=update&id=' . urlencode((string) $himpunan['id_himpunan'])
            : 'index.php?entity=himpunan&action=save';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{id_himpunan}}' => $isEdit ? $this->escape((string) $himpunan['id_himpunan']) : '',
            '{{id_readonly}}' => $isEdit ? 'readonly' : '',
            '{{nama_himpunan}}' => $isEdit ? $this->escape((string) $himpunan['nama_himpunan']) : '',
            '{{nama_kahim}}' => $isEdit ? $this->escape((string) $himpunan['nama_kahim']) : '',
        ], $error);
    }

    public function addHimpunan(string $idHimpunan, string $namaHimpunan, string $namaKahim): bool
    {
        return $this->model->create($idHimpunan, $namaHimpunan, $namaKahim);
    }

    public function updateHimpunan(string $idHimpunan, string $namaHimpunan, string $namaKahim): bool
    {
        return $this->model->update($idHimpunan, $namaHimpunan, $namaKahim);
    }

    public function deleteHimpunan(string $idHimpunan): bool
    {
        return $this->model->delete($idHimpunan);
    }
}
