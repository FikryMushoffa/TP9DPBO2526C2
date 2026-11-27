<?php
interface KontrakPresenterJadwal {
    public function tampilkanJadwal(): string;
    public function tampilkanFormJadwal(?int $id = null): string;
    public function tambahJadwal(string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void;
    public function ubahJadwal(int $id, string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void;
    public function hapusJadwal(int $id): void;
}
?>
