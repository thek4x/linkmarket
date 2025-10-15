<?php

namespace App\Enum\Panel;

enum LinkStatusEnum: string
{
    case ACTIVE = '1';
    case INACTIVE = '0';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Aktif',
            self::INACTIVE => 'Kullanım dışı',
        };
    }

    public static function labelFrom(int|string $value): string
    {
        return match ($value) {
            1, '1' => self::ACTIVE->toBadge(),
            0, '0' => self::INACTIVE->toBadge(),
            default => throw new \InvalidArgumentException("Invalid value for LinkStatusEnum: $value"),
        };
    }

    public function toBadge(): string
    {
        return match ($this) {
            self::ACTIVE => '<span class="badge bg-success text-white">' . $this->label() . '</span>',
            self::INACTIVE => '<span class="badge bg-danger text-white">' . $this->label() . '</span>',
        };
    }
}
