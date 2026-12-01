<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Client = 'client';

    /**
     * decidimos que ruta es home (landing) para cada rol
     * usa los nombres de ruta de web
     */
    public function home(): string
    {
        return match ($this) {
            self::Admin => route('dashboard'),
            self::Client => route('home'),
        };
    }
}
