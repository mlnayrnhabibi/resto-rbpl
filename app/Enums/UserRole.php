<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case CASHIER = 'cashier';
    case KITCHEN = 'kitchen';
    case MANAGER = 'manager';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin',
            self::CASHIER => 'Cashier',
            self::KITCHEN => 'Kitchen',
            self::MANAGER => 'Manager',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ADMIN => 'danger',
            self::CASHIER => 'success',
            self::KITCHEN => 'warning',
            self::MANAGER => 'primary',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [
                $case->value => $case->label()
            ])
            ->toArray();
    }
}
