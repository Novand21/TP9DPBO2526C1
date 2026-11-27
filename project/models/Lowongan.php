<?php
class Lowongan {
    private ?int $id;
    private string $posisi;
    private int $jumlah;

    public function __construct(
        ?int $id,
        string $posisi,
        int $jumlah,
    ) {
        $this->id = $id;
        $this->posisi = $posisi;
        $this->jumlah = $jumlah;

    }

    public function getId(): ?int { return $this->id; }
    public function getPosisi(): string { return $this->posisi; }
    public function getJumlah(): int { return $this->jumlah; }
    public function setPosisi(string $posisi): void { $this->posisi = $posisi; }
    public function setJumlah(int $jumlah): void { $this->jumlah = $jumlah; }
}
?>
