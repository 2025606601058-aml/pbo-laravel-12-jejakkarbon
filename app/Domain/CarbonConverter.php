<?php

namespace App\Domain;

final class CarbonConverter
{
    public const KG_CO2_PER_TREE_YEAR = 21;

    public static function kgToTons(float $kg): float
    {
        return round($kg / 1000, 3);
    }

    public static function treesNeeded(float $kg): int
    {
        return (int) ceil($kg / self::KG_CO2_PER_TREE_YEAR);
    }
}