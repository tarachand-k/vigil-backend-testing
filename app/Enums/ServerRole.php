<?php

namespace App\Enums;

enum ServerRole: string
{
    case DC = 'DC';
    case DR = 'DR';
    case STANDALONE = 'STANDALONE';

    public function label(): string
    {
        return match($this) {
            self::DC => 'Disaster Control',
            self::DR => 'Disaster Recovery',
            self::STANDALONE => 'Standalone',
        };
    }

    public function isPaired(): bool
    {
        return match($this) {
            self::DC, self::DR => true,
            self::STANDALONE => false,
        };
    }
} 