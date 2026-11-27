<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelJadwal.php';
require_once __DIR__ . '/JadwalInterview.php';

class TabelJadwalInterview extends DB implements KontrakModelJadwal {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToJadwal(array $row): JadwalInterview {
        return new JadwalInterview(
            (int)$row['id'],
            $row['namaKandidat'],
            $row['pewawancara'],
            $row['tanggal'],
            $row['waktu'],
            $row['metode'],
            $row['status']
        );
    }

    public function getAllJadwal(): array {
        $query = "SELECT * FROM jadwal_interview ORDER BY tanggal ASC, waktu ASC, id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToJadwal($row);
        }
        return $list;
    }

    public function getJadwalById(int $id): ?JadwalInterview {
        $query = "SELECT * FROM jadwal_interview WHERE id = :id LIMIT 1";
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToJadwal($rows[0]);
    }

    public function addJadwal(string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void {
        $query = "INSERT INTO jadwal_interview (namaKandidat, pewawancara, tanggal, waktu, metode, status)
                  VALUES (:namaKandidat, :pewawancara, :tanggal, :waktu, :metode, :status)";
        $this->executeQuery($query, [
            ':namaKandidat' => $namaKandidat,
            ':pewawancara'  => $pewawancara,
            ':tanggal'      => $tanggal,
            ':waktu'        => $waktu,
            ':metode'       => $metode,
            ':status'       => $status,
        ]);
    }

    public function updateJadwal(int $id, string $namaKandidat, string $pewawancara, string $tanggal, string $waktu, string $metode, string $status): void {
        $query = "UPDATE jadwal_interview
                  SET namaKandidat = :namaKandidat,
                      pewawancara = :pewawancara,
                      tanggal = :tanggal,
                      waktu = :waktu,
                      metode = :metode,
                      status = :status
                  WHERE id = :id";
        $this->executeQuery($query, [
            ':id'           => $id,
            ':namaKandidat' => $namaKandidat,
            ':pewawancara'  => $pewawancara,
            ':tanggal'      => $tanggal,
            ':waktu'        => $waktu,
            ':metode'       => $metode,
            ':status'       => $status,
        ]);
    }

    public function deleteJadwal(int $id): void {
        $query = "DELETE FROM jadwal_interview WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
    }
}
?>
