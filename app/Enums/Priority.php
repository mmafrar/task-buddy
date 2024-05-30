<?php

namespace App\Enums;

enum Priority: string
{
    case LOW = 'Low';
    case MEDIUM = 'Medium';
    case HIGH = 'High';

    public static function values(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }
    
}
