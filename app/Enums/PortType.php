<?php

namespace App\Enums;

enum PortType: string
{
    case TCP = 'TCP';
    case UDP = 'UDP';
    case TCP_UDP = 'TCP/UDP';

    public function label(): string
    {
        return match($this) {
            self::TCP => 'TCP',
            self::UDP => 'UDP',
            self::TCP_UDP => 'TCP/UDP',
        };
    }

    public function isTCP(): bool
    {
        return $this === self::TCP || $this === self::TCP_UDP;
    }

    public function isUDP(): bool
    {
        return $this === self::UDP || $this === self::TCP_UDP;
    }
} 