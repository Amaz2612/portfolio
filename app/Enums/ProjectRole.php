<?php

namespace App\Enums;

/**
 * Mijn rol binnen een project: alleen gewerkt of in een team.
 */
enum ProjectRole: string
{
    case Solo = 'solo';
    case Team = 'team';

    /** Nederlandse naam voor in de interface. */
    public function label(): string
    {
        return match ($this) {
            self::Solo => 'Solo',
            self::Team => 'Team',
        };
    }

    /** Naam van het bijbehorende icoon in <x-icon>. */
    public function icon(): string
    {
        return match ($this) {
            self::Solo => 'user',
            self::Team => 'users',
        };
    }
}
