<?php

namespace App\Enums;

enum TaskStatusEnum: int
{
    case Pending    = 1;
    case InProgress = 2;
    case Completed  = 3;

    public function label(): string
    {
        return match($this) {
            self::Pending    => 'pending',
            self::InProgress => 'in_progress',
            self::Completed  => 'completed',
        };
    }

    public function displayName(): string
    {
        return match($this) {
            self::Pending    => 'Pending',
            self::InProgress => 'In Progress',
            self::Completed  => 'Completed',
        };
    }

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function labels(): array
    {
        return array_map(fn($case) => $case->label(), self::cases());
    }

    public static function fromLabel(string $label): self
    {
        foreach (self::cases() as $case) {
            if ($case->label() === $label) {
                return $case;
            }
        }
        throw new \ValueError("Invalid status label: {$label}");
    }
}
