<?php

namespace App\Enums;

enum Locale: string
{
    case Čeština = 'cs';
    case English = 'en';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
