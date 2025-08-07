<?php

namespace App\Enums;

enum ServiceType: string
{
    case SYSTEMD = 'systemd';
    case SUPERVISED = 'supervised';

    public function label(): string
    {
        return match($this) {
            self::SYSTEMD => 'Systemd Service',
            self::SUPERVISED => 'Supervised Service',
        };
    }

    public function getCommandPrefix(): string
    {
        return match($this) {
            self::SYSTEMD => 'systemctl',
            self::SUPERVISED => 'supervisorctl',
        };
    }
} 