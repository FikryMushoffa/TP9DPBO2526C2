<?php
require_once __DIR__ . '/KontrakView.php';

class ViewJadwalInterview implements KontrakView {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_jadwal.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_jadwal.html';
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        $template = file_get_contents($this->skinPath);

        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderForm(string $title, string $action, array $formData = []): string {
        $template = file_get_contents($this->formPath);

        $tokens = [
            '{{FORM_TITLE}}'                  => htmlspecialchars($title),
            '{{ACTION}}'                      => htmlspecialchars($action),
            '{{ID}}'                          => htmlspecialchars((string)($formData['id'] ?? '')),
            '{{NAMA_KANDIDAT}}'               => htmlspecialchars($formData['namaKandidat'] ?? ''),
            '{{PEWAWANCARA}}'                 => htmlspecialchars($formData['pewawancara'] ?? ''),
            '{{TANGGAL}}'                     => htmlspecialchars($formData['tanggal'] ?? ''),
            '{{WAKTU}}'                       => htmlspecialchars($formData['waktu'] ?? ''),
            '{{SELECTED_METODE_ZOOM}}'        => htmlspecialchars($formData['selectedMetodeZoom'] ?? ''),
            '{{SELECTED_METODE_MEET}}'        => htmlspecialchars($formData['selectedMetodeMeet'] ?? ''),
            '{{SELECTED_METODE_ONSITE}}'      => htmlspecialchars($formData['selectedMetodeOnsite'] ?? ''),
            '{{SELECTED_STATUS_TERJADWAL}}'   => htmlspecialchars($formData['selectedStatusTerjadwal'] ?? ''),
            '{{SELECTED_STATUS_SELESAI}}'     => htmlspecialchars($formData['selectedStatusSelesai'] ?? ''),
            '{{SELECTED_STATUS_DIBATALKAN}}'  => htmlspecialchars($formData['selectedStatusDibatalkan'] ?? ''),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
?>
