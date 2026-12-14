<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';

    public function label(): string
    {
        return match ($this) {
            self::Ganjil => 'Semester Ganjil',
            self::Genap => 'Semester Genap',
        };
    }
}
