<?php

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk entitas Dosen (salah satu jenis penyewa).
 * Menjembatani DosenModel dengan template HTML `dosen_list.html` dan `dosen_form.html`.
 */
class DosenViewModel extends BaseViewModel
{
    public function __construct(private DosenModel $model) {}

    /**
     * Menyiapkan baris tabel HTML untuk daftar dosen.
     */
    public function renderList(string $viewPath, string $error = ''): string
    {
        $dosens = $this->model->getAll();
        $rowsHtml = '';

        foreach ($dosens as $item) {
            $id = (string) $item['id_dosen'];
            $idEsc = $this->escape($id);
            $idUrl = urlencode($id);
            $nama = $this->escape((string) $item['nama_dosen']);
            $fakultas = $this->escape((string) $item['fakultas_dosen']);

            $rowsHtml .= "<tr>
                <td>{$idEsc}</td>
                <td>{$nama}</td>
                <td>{$fakultas}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=dosen&action=edit&id={$idUrl}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=dosen&action=delete&id={$idUrl}\" onclick=\"return confirm('Yakin ingin menghapus dosen {$idEsc}?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Penyewa (Dosen)';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{dosen_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ], $error);
    }

    /**
     * Menyiapkan binding form tambah atau edit dosen.
     */
    public function renderForm(string $viewPath, ?string $id = null, string $error = ''): string
    {
        $dosen = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $dosen !== null;

        $formTitle = $isEdit ? 'Edit Dosen' : 'Tambah Dosen';
        $formAction = $isEdit
            ? 'index.php?entity=dosen&action=update&id=' . urlencode((string) $dosen['id_dosen'])
            : 'index.php?entity=dosen&action=save';
        $fakultas = $isEdit ? (string) $dosen['fakultas_dosen'] : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{id_dosen}}' => $isEdit ? $this->escape((string) $dosen['id_dosen']) : '',
            '{{id_readonly}}' => $isEdit ? 'readonly' : '',
            '{{nama_dosen}}' => $isEdit ? $this->escape((string) $dosen['nama_dosen']) : '',
            '{{selected_fpmipa}}' => $fakultas === 'FPMIPA' ? 'selected' : '',
            '{{selected_fip}}' => $fakultas === 'FIP' ? 'selected' : '',
        ], $error);
    }

    public function addDosen(string $idDosen, string $namaDosen, string $fakultasDosen): bool
    {
        return $this->model->create($idDosen, $namaDosen, $fakultasDosen);
    }

    public function updateDosen(string $idDosen, string $namaDosen, string $fakultasDosen): bool
    {
        return $this->model->update($idDosen, $namaDosen, $fakultasDosen);
    }

    public function deleteDosen(string $idDosen): bool
    {
        return $this->model->delete($idDosen);
    }
}
