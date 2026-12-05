<?php

/**
 * Entry point (Front Controller / Router) aplikasi Booking Lapangan.
 * Mengatur routing berdasarkan parameter query `entity` dan `action`,
 * menghubungkan Model dan ViewModel, serta menangani error dari trigger/constraint database.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/LapanganModel.php';
require_once __DIR__ . '/Models/DosenModel.php';
require_once __DIR__ . '/Models/KetuaHimpunanModel.php';
require_once __DIR__ . '/Models/PenyewaModel.php';
require_once __DIR__ . '/Models/DaftarSewaModel.php';
require_once __DIR__ . '/ViewModels/LapanganViewModel.php';
require_once __DIR__ . '/ViewModels/DosenViewModel.php';
require_once __DIR__ . '/ViewModels/KetuaHimpunanViewModel.php';
require_once __DIR__ . '/ViewModels/DaftarSewaViewModel.php';

/**
 * Mengubah PDOException (termasuk error trigger MySQL SQLSTATE 45000 dan FK RESTRICT)
 * menjadi pesan error yang ringkas dan mudah dipahami pengguna.
 */
function formatDbError(PDOException $e): string
{
    $code = (int) ($e->errorInfo[1] ?? 0);

    // 1644 = SIGNAL SQLSTATE '45000' dari trigger (mis. jadwal bentrok / format ID salah)
    if ($code === 1644 && isset($e->errorInfo[2])) {
        return (string) $e->errorInfo[2];
    }

    // 1451 = Foreign key constraint fails saat DELETE (ON DELETE RESTRICT)
    if ($code === 1451) {
        return 'Gagal: Data tidak dapat dihapus karena masih terdaftar pada jadwal sewa.';
    }

    // 3819 = Check constraint violated (mis. jam_selesai <= jam_mulai atau format ID)
    if ($code === 3819) {
        return 'Gagal: Input melanggar aturan validasi database (periksa format ID atau pastikan jam selesai > jam mulai).';
    }

    // 1062 = Duplicate primary key
    if ($code === 1062) {
        return 'Gagal: ID sudah terdaftar, gunakan ID lain.';
    }

    return 'Terjadi kesalahan database: ' . $e->getMessage();
}

/**
 * Helper redirect agar alur POST-Redirect-GET tetap konsisten.
 */
function redirectTo(string $url): never
{
    header('Location: ' . $url);
    exit;
}

$entity = $_GET['entity'] ?? 'sewa';
$action = $_GET['action'] ?? 'list';
$error  = trim((string) ($_GET['error'] ?? ''));

if ($entity === 'sewa') {
    $sewaModel     = new DaftarSewaModel($pdo);
    $lapanganModel = new LapanganModel($pdo);
    $penyewaModel  = new PenyewaModel($pdo);
    $vm            = new DaftarSewaViewModel($sewaModel, $lapanganModel, $penyewaModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/sewa_list.html', $error);
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/sewa_form.html', null, $error);
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/sewa_form.html', $id, $error);
            break;
        case 'save':
            $idLapangan  = trim((string) ($_POST['id_lapangan'] ?? ''));
            $idPenyewa   = trim((string) ($_POST['id_penyewa'] ?? ''));
            $tanggalSewa = trim((string) ($_POST['tanggal_sewa'] ?? ''));
            $jamMulai    = trim((string) ($_POST['jam_mulai'] ?? ''));
            $jamSelesai  = trim((string) ($_POST['jam_selesai'] ?? ''));
            try {
                $vm->addSewa($idLapangan, $idPenyewa, $tanggalSewa, $jamMulai, $jamSelesai);
                redirectTo('index.php?entity=sewa&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=sewa&action=add&error=' . urlencode(formatDbError($e)));
            }
        case 'update':
            $id          = (int) ($_GET['id'] ?? 0);
            $idLapangan  = trim((string) ($_POST['id_lapangan'] ?? ''));
            $idPenyewa   = trim((string) ($_POST['id_penyewa'] ?? ''));
            $tanggalSewa = trim((string) ($_POST['tanggal_sewa'] ?? ''));
            $jamMulai    = trim((string) ($_POST['jam_mulai'] ?? ''));
            $jamSelesai  = trim((string) ($_POST['jam_selesai'] ?? ''));
            try {
                $vm->updateSewa($id, $idLapangan, $idPenyewa, $tanggalSewa, $jamMulai, $jamSelesai);
                redirectTo('index.php?entity=sewa&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=sewa&action=edit&id=' . $id . '&error=' . urlencode(formatDbError($e)));
            }
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            try {
                $vm->deleteSewa($id);
                redirectTo('index.php?entity=sewa&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=sewa&action=list&error=' . urlencode(formatDbError($e)));
            }
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'lapangan') {
    $model = new LapanganModel($pdo);
    $vm    = new LapanganViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/lapangan_list.html', $error);
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/lapangan_form.html', null, $error);
            break;
        case 'edit':
            $id = trim((string) ($_GET['id'] ?? ''));
            echo $vm->renderForm(__DIR__ . '/Views/lapangan_form.html', $id, $error);
            break;
        case 'save':
            $idLapangan     = strtoupper(trim((string) ($_POST['id_lapangan'] ?? '')));
            $namaLapangan   = trim((string) ($_POST['nama_lapangan'] ?? ''));
            $jenisLapangan  = trim((string) ($_POST['jenis_lapangan'] ?? ''));
            $ukuranLapangan = (int) ($_POST['ukuran_lapangan'] ?? 0);
            try {
                $vm->addLapangan($idLapangan, $namaLapangan, $jenisLapangan, $ukuranLapangan);
                redirectTo('index.php?entity=lapangan&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=lapangan&action=add&error=' . urlencode(formatDbError($e)));
            }
        case 'update':
            $id             = trim((string) ($_GET['id'] ?? ''));
            $namaLapangan   = trim((string) ($_POST['nama_lapangan'] ?? ''));
            $jenisLapangan  = trim((string) ($_POST['jenis_lapangan'] ?? ''));
            $ukuranLapangan = (int) ($_POST['ukuran_lapangan'] ?? 0);
            try {
                $vm->updateLapangan($id, $namaLapangan, $jenisLapangan, $ukuranLapangan);
                redirectTo('index.php?entity=lapangan&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=lapangan&action=edit&id=' . urlencode($id) . '&error=' . urlencode(formatDbError($e)));
            }
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            try {
                $vm->deleteLapangan($id);
                redirectTo('index.php?entity=lapangan&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=lapangan&action=list&error=' . urlencode(formatDbError($e)));
            }
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'dosen') {
    $model = new DosenModel($pdo);
    $vm    = new DosenViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/dosen_list.html', $error);
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/dosen_form.html', null, $error);
            break;
        case 'edit':
            $id = trim((string) ($_GET['id'] ?? ''));
            echo $vm->renderForm(__DIR__ . '/Views/dosen_form.html', $id, $error);
            break;
        case 'save':
            $idDosen       = strtoupper(trim((string) ($_POST['id_dosen'] ?? '')));
            $namaDosen     = trim((string) ($_POST['nama_dosen'] ?? ''));
            $fakultasDosen = trim((string) ($_POST['fakultas_dosen'] ?? ''));
            try {
                $vm->addDosen($idDosen, $namaDosen, $fakultasDosen);
                redirectTo('index.php?entity=dosen&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=dosen&action=add&error=' . urlencode(formatDbError($e)));
            }
        case 'update':
            $id            = trim((string) ($_GET['id'] ?? ''));
            $namaDosen     = trim((string) ($_POST['nama_dosen'] ?? ''));
            $fakultasDosen = trim((string) ($_POST['fakultas_dosen'] ?? ''));
            try {
                $vm->updateDosen($id, $namaDosen, $fakultasDosen);
                redirectTo('index.php?entity=dosen&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=dosen&action=edit&id=' . urlencode($id) . '&error=' . urlencode(formatDbError($e)));
            }
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            try {
                $vm->deleteDosen($id);
                redirectTo('index.php?entity=dosen&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=dosen&action=list&error=' . urlencode(formatDbError($e)));
            }
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'himpunan') {
    $model = new KetuaHimpunanModel($pdo);
    $vm    = new KetuaHimpunanViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/himpunan_list.html', $error);
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/himpunan_form.html', null, $error);
            break;
        case 'edit':
            $id = trim((string) ($_GET['id'] ?? ''));
            echo $vm->renderForm(__DIR__ . '/Views/himpunan_form.html', $id, $error);
            break;
        case 'save':
            $idHimpunan   = strtoupper(trim((string) ($_POST['id_himpunan'] ?? '')));
            $namaHimpunan = trim((string) ($_POST['nama_himpunan'] ?? ''));
            $namaKahim    = trim((string) ($_POST['nama_kahim'] ?? ''));
            try {
                $vm->addHimpunan($idHimpunan, $namaHimpunan, $namaKahim);
                redirectTo('index.php?entity=himpunan&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=himpunan&action=add&error=' . urlencode(formatDbError($e)));
            }
        case 'update':
            $id           = trim((string) ($_GET['id'] ?? ''));
            $namaHimpunan = trim((string) ($_POST['nama_himpunan'] ?? ''));
            $namaKahim    = trim((string) ($_POST['nama_kahim'] ?? ''));
            try {
                $vm->updateHimpunan($id, $namaHimpunan, $namaKahim);
                redirectTo('index.php?entity=himpunan&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=himpunan&action=edit&id=' . urlencode($id) . '&error=' . urlencode(formatDbError($e)));
            }
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            try {
                $vm->deleteHimpunan($id);
                redirectTo('index.php?entity=himpunan&action=list');
            } catch (PDOException $e) {
                redirectTo('index.php?entity=himpunan&action=list&error=' . urlencode(formatDbError($e)));
            }
        default:
            echo 'Invalid action.';
            break;
    }
} else {
    echo 'Invalid entity.';
}
