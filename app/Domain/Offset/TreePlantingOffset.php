<?php

namespace App\Domain\Offset;

use App\Domain\CarbonConverter;
use App\Exceptions\InvalidEmissionInputException;
use App\Interfaces\CarbonOffsetInterface;

class TreePlantingOffset implements CarbonOffsetInterface
{
    public function getName(): string
    {
        return 'Menanam Pohon';
    }

    public function getUnitLabel(): string
    {
        return 'pohon';
    }

    public function calculateOffset(float $quantity): float
    {
        if ($quantity <= 0) {
            throw new InvalidEmissionInputException('Jumlah pohon harus lebih dari 0.');
        }
        return round($quantity * CarbonConverter::KG_CO2_PER_TREE_YEAR, 3);
    }

    public function calculatePoints(float $offsetKg): int
    {
        return (int) floor($offsetKg * 5);
    }
}