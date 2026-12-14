<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Produk
{
    public function __construct(
        public readonly string $kode,
        public string $nama,
        public int $harga,
        public int $stok,
    ) {
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return "[{$this->kode}] {$this->nama} - Harga: Rp"
            . number_format($this->harga, 0, ',', '.')
            . " | Stok: {$this->stok} | Total: Rp"
            . number_format($this->totalNilai(), 0, ',', '.');
    }
}
