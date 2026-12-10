<?php

namespace App\Domain;

final class GreenLevel
{
    private const LEVELS = [
        0 => 'Seedling',
        100 => 'Sprout',
        500 => 'Tree',
        1500 => 'Forest',
    ];

    public static function fromPoints(int $points): string
    {
        $label = self::LEVELS[0];
        foreach (self::LEVELS as $min => $name) {
            if ($points >= $min) {
                $label = $name;
            }
        }
        return $label;
    }

    public static function nextTarget(int $points): ?int
    {
        foreach (array_keys(self::LEVELS) as $min) {
            if ($points < $min) {
                return $min;
            }
        }
        return null;
    }
}