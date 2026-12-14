<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mhs1 = new Mahasiswa(
    nim: '24.24.029898',
    nama: 'Nia Monika Putri',
    prodi: 'Pendidikan Teknologi Informasi',
    ipk: 3.85,
    semester: Semester::Ganjil,
);

$mhs2 = new Mahasiswa(
    nim: '24.24.029901',
    nama: 'Aulia Rahman',
    prodi: 'Pendidikan Teknologi Informasi',
    ipk: 3.25,
    semester: Semester::Genap,
);

echo $mhs1->info() . "\n";
echo $mhs2->info() . "\n";
echo 'Total object Mahasiswa dibuat: ' . Mahasiswa::getJumlah() . "\n";

$produk = new Produk('PRD-01', 'Buku Algoritma', 85000, 12);
echo $produk->info() . "\n";

/*
 * Bukti error saat properti readonly diubah (simulasi):
 * try {
 *     $mhs1->nim = '00.00.000000';
 * } catch (\Error $e) {
 *     echo "Error readonly: " . $e->getMessage() . "\n";
 * }
 */
