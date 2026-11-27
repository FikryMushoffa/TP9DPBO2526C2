<?php
class JadwalInterview {
    private ?int $id;
    private string $namaKandidat;
    private string $pewawancara;
    private string $tanggal;
    private string $waktu;
    private string $metode;
    private string $status;

    public function __construct(
        ?int $id,
        string $namaKandidat,
        string $pewawancara,
        string $tanggal,
        string $waktu,
        string $metode,
        string $status
    ) {
        $this->id = $id;
        $this->namaKandidat = $namaKandidat;
        $this->pewawancara = $pewawancara;
        $this->tanggal = $tanggal;
        $this->waktu = $waktu;
        $this->metode = $metode;
        $this->status = $status;
    }

    public function getId(): ?int { return $this->id; }
    public function getNamaKandidat(): string { return $this->namaKandidat; }
    public function getPewawancara(): string { return $this->pewawancara; }
    public function getTanggal(): string { return $this->tanggal; }
    public function getWaktu(): string { return $this->waktu; }
    public function getMetode(): string { return $this->metode; }
    public function getStatus(): string { return $this->status; }

    public function setNamaKandidat(string $namaKandidat): void { $this->namaKandidat = $namaKandidat; }
    public function setPewawancara(string $pewawancara): void { $this->pewawancara = $pewawancara; }
    public function setTanggal(string $tanggal): void { $this->tanggal = $tanggal; }
    public function setWaktu(string $waktu): void { $this->waktu = $waktu; }
    public function setMetode(string $metode): void { $this->metode = $metode; }
    public function setStatus(string $status): void { $this->status = $status; }
}
?>
