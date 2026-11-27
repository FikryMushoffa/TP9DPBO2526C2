<?php
interface KontrakModelJadwal {
    /**
     * Mengambil seluruh data jadwal interview sebagai array objek JadwalInterview.
     * @return JadwalInterview[]
     */
    public function getAllJadwal(): array;

    /**
     * Mengambil satu data jadwal interview berdasarkan ID.
     */
    public function getJadwalById(int $id): ?JadwalInterview;

    public function addJadwal(string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void;
    public function updateJadwal(int $id, string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void;
    public function deleteJadwal(int $id): void;
}
?>
