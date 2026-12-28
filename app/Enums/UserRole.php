<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Verifikator = 'verifikator';
    case Petugas = 'petugas';
    case Manajemen = 'manajemen';
}
