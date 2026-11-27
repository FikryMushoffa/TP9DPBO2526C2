<?php
require_once __DIR__ . '/KontrakPresenterJadwal.php';
require_once __DIR__ . '/../models/KontrakModelJadwal.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterJadwalInterview implements KontrakPresenterJadwal {
    private KontrakModelJadwal $model;
    private KontrakView $view;

    public function __construct(KontrakModelJadwal $model, KontrakView $view) {
        $this->model = $model;
        $this->view = $view;
    }

    /**
     * Helper untuk merakit 1 baris HTML tabel jadwal interview.
     */
    private function buildRowHtml(int $no, JadwalInterview $jadwal): string {
        $id = (int)$jadwal->getId();
        $namaKandidat = htmlspecialchars($jadwal->getNamaKandidat());
        $pewawancara = htmlspecialchars($jadwal->getPewawancara());
        $tanggal = htmlspecialchars($jadwal->getTanggal());
        $waktu = htmlspecialchars($jadwal->getWaktu()) . ' WIB';
        $metode = htmlspecialchars($jadwal->getMetode());
        $status = htmlspecialchars($jadwal->getStatus());

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$namaKandidat}</strong></td>
            <td>{$pewawancara}</td>
            <td>{$tanggal}</td>
            <td>{$waktu}</td>
            <td>{$metode}</td>
            <td>{$status}</td>
            <td class='col-actions'>
                <a href='index.php?modul=jadwal&screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus jadwal interview ini?')\">
                    <input type='hidden' name='modul' value='jadwal'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanJadwal(): string {
        $listJadwal = $this->model->getAllJadwal();
        $totalJadwal = count($listJadwal);

        $rowsHtml = '';
        if (empty($listJadwal)) {
            $rowsHtml = '<tr><td colspan="8" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data jadwal interview.</td></tr>';
        } else {
            $no = 1;
            foreach ($listJadwal as $jadwal) {
                $rowsHtml .= $this->buildRowHtml($no, $jadwal);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalJadwal);
    }

    public function tampilkanFormJadwal(?int $id = null): string {
        if ($id !== null) {
            $jadwal = $this->model->getJadwalById($id);
            if ($jadwal === null) {
                header("Location: index.php?modul=jadwal");
                exit();
            }

            $metode = $jadwal->getMetode();
            $status = $jadwal->getStatus();

            $formData = [
                'id'                         => $jadwal->getId(),
                'namaKandidat'               => $jadwal->getNamaKandidat(),
                'pewawancara'                => $jadwal->getPewawancara(),
                'tanggal'                    => $jadwal->getTanggal(),
                'waktu'                      => $jadwal->getWaktu(),
                'selectedMetodeZoom'         => $metode === 'Online - Zoom' ? 'selected' : '',
                'selectedMetodeMeet'         => $metode === 'Online - Google Meet' ? 'selected' : '',
                'selectedMetodeOnsite'       => $metode === 'Onsite - Kantor' ? 'selected' : '',
                'selectedStatusTerjadwal'    => $status === 'Terjadwal' ? 'selected' : '',
                'selectedStatusSelesai'      => $status === 'Selesai' ? 'selected' : '',
                'selectedStatusDibatalkan'   => $status === 'Dibatalkan' ? 'selected' : '',
            ];
            return $this->view->renderForm("Ubah Jadwal Interview", "ubah", $formData);
        }

        $defaultData = [
            'selectedMetodeZoom'       => 'selected',
            'selectedStatusTerjadwal'  => 'selected',
        ];
        return $this->view->renderForm("Tambah Jadwal Interview Baru", "tambah", $defaultData);
    }

    public function tambahJadwal(string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void {
        $this->model->addJadwal($namaKandidat, $pewawancara, $tanggal, $waktu, $metode, $status);
        header("Location: index.php?modul=jadwal");
        exit();
    }

    public function ubahJadwal(int $id, string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void {
        $this->model->updateJadwal($id, $namaKandidat, $pewawancara, $tanggal, $waktu, $metode, $status);
        header("Location: index.php?modul=jadwal");
        exit();
    }

    public function hapusJadwal(int $id): void {
        $this->model->deleteJadwal($id);
        header("Location: index.php?modul=jadwal");
        exit();
    }
}
?>
