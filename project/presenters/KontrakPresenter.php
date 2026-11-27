<?php
interface KontrakPresenter {
    public function tampilkanKandidat(): string;
    public function tampilkanFormKandidat(?int $id = null): string;
    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void;
    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void;
    public function hapusKandidat(int $id): void;
}

interface KontrakPresenterLowongan {
    public function tampilkanLowongan(): string;
    public function tampilkanFormLowongan(?int $id = null): string;
    public function tambahLowongan(string $posisi, int $jumlah): void;
    public function ubahLowongan(int $id, string $posisi, int $jumlah): void;
    public function hapusLowongan(int $id): void;
}
?>
