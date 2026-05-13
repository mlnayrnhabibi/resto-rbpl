<?php

namespace App\Enums;

enum MenuCategory: string
{
    case FOOD = 'food';
    case DRINK = 'drink';
    case SNACK = 'snack';

    public function label(): string
    {
        return match ($this) {
            self::FOOD => 'Food',
            self::DRINK => 'Drink',
            self::SNACK => 'Snack',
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
