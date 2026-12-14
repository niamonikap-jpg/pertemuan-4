<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Semester.php';

class Mahasiswa
{
    public const int BATAS_SKS = 24;

    private static int $jumlahObject = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk,
        public Semester $semester = Semester::Ganjil,
    ) {
        self::$jumlahObject++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlahObject;
    }

    public function predikat(): Predikat
    {
        return Predikat::dariIpk($this->ipk);
    }

    public function info(): string
    {
        $predikatLabel = $this->predikat()->label();
        $semesterLabel = $this->semester->label();

        return "NIM: {$this->nim} | Nama: {$this->nama} | Prodi: {$this->prodi} | IPK: "
            . number_format($this->ipk, 2) . " | Predikat: {$predikatLabel} | {$semesterLabel} | Batas SKS: "
            . self::BATAS_SKS;
    }
}
