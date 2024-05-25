<?php

namespace App\Enums;

enum Status: string
{
    case TO_DO = 'To do';
    case IN_PROGRESS = 'In progress';
    case DONE = 'Done';

    public static function values(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }

}
