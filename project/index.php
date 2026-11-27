<?php
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';

require_once __DIR__ . '/models/TabelJadwalInterview.php';
require_once __DIR__ . '/views/ViewJadwalInterview.php';
require_once __DIR__ . '/presenters/PresenterJadwalInterview.php';

$modul = $_POST['modul'] ?? $_GET['modul'] ?? 'kandidat';

if ($modul === 'jadwal') {
    $model = new TabelJadwalInterview('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewJadwalInterview();
    $presenter = new PresenterJadwalInterview($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'tambah') {
            $presenter->tambahJadwal(
                trim($_POST['namaKandidat'] ?? ''),
                trim($_POST['pewawancara'] ?? ''),
                trim($_POST['tanggal'] ?? ''),
                trim($_POST['waktu'] ?? ''),
                trim($_POST['metode'] ?? 'Online - Zoom'),
                trim($_POST['status'] ?? 'Terjadwal')
            );
        } elseif ($action === 'ubah') {
            $presenter->ubahJadwal(
                (int)($_POST['id'] ?? 0),
                trim($_POST['namaKandidat'] ?? ''),
                trim($_POST['pewawancara'] ?? ''),
                trim($_POST['tanggal'] ?? ''),
                trim($_POST['waktu'] ?? ''),
                trim($_POST['metode'] ?? 'Online - Zoom'),
                trim($_POST['status'] ?? 'Terjadwal')
            );
        } elseif ($action === 'hapus') {
            $presenter->hapusJadwal((int)($_POST['id'] ?? 0));
        } else {
            header("Location: index.php?modul=jadwal");
            exit();
        }
    } else {
        $screen = $_GET['screen'] ?? 'list';
        if ($screen === 'add') {
            echo $presenter->tampilkanFormJadwal();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormJadwal((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanJadwal();
        }
    }
} else {
    $model = new TabelKandidat('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewKandidat();
    $presenter = new PresenterKandidat($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'tambah') {
            $presenter->tambahKandidat(
                trim($_POST['nama'] ?? ''),
                trim($_POST['posisi'] ?? ''),
                trim($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'ubah') {
            $presenter->ubahKandidat(
                (int)($_POST['id'] ?? 0),
                trim($_POST['nama'] ?? ''),
                trim($_POST['posisi'] ?? ''),
                trim($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'hapus') {
            $presenter->hapusKandidat((int)($_POST['id'] ?? 0));
        } else {
            header("Location: index.php?modul=kandidat");
            exit();
        }
    } else {
        $screen = $_GET['screen'] ?? 'list';
        if ($screen === 'add') {
            echo $presenter->tampilkanFormKandidat();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormKandidat((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanKandidat();
        }
    }
}
?>
