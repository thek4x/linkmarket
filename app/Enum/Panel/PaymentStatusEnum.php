<?php

namespace App\Enum\Panel;

enum PaymentStatusEnum: string
{
    case ACTIVE = '1';
    case INACTIVE = '0';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Onaylandı',
            self::INACTIVE => 'Onay Bekliyor',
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
