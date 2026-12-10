<?php

namespace App\Domain\Offset;

use App\Exceptions\InvalidEmissionInputException;
use App\Interfaces\CarbonOffsetInterface;

class RecyclingOffset implements CarbonOffsetInterface
{
    public function getName(): string
    {
        return 'Daur Ulang Sampah';
    }

    public function getUnitLabel(): string
    {
        return 'kg sampah';
    }

    public function calculateOffset(float $quantity): float
    {
        if ($quantity <= 0) {
            throw new InvalidEmissionInputException('Berat sampah harus lebih dari 0.');
        }
        return round($quantity * 1.5, 3);
    }

    public function calculatePoints(float $offsetKg): int
    {
        return (int) floor($offsetKg * 10);
    }
}