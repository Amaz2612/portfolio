<?php

namespace App\Enums;

/**
 * Status van een project: afgerond of nog in ontwikkeling.
 */
enum ProjectStatus: string
{
    case Completed = 'afgerond';
    case InDevelopment = 'in_ontwikkeling';

    /** Nederlandse naam voor in de interface. */
    public function label(): string
    {
        return match ($this) {
            self::Completed => 'Afgerond',
            self::InDevelopment => 'In ontwikkeling',
        };
    }
}
