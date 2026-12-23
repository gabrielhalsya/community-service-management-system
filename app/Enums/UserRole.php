<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case VillageHead = 'village_head';
    case Administrator = 'administrator';
    case Operator = 'operator';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::VillageHead => 'Village Head',
            self::Administrator => 'Administrator',
            self::Operator => 'Operator',
            self::Viewer => 'Viewer',
        };
    }

    public function canManageRecords(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Administrator, self::Operator], true);
    }

    public function canDeleteRecords(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Administrator], true);
    }
}
