<?php

namespace App\Domain\Offset;

use App\Exceptions\InvalidEmissionInputException;
use App\Interfaces\CarbonOffsetInterface;

class OffsetFactory
{
    public static function make(string $type): CarbonOffsetInterface
    {
        return match ($type) {
            'recycling' => new RecyclingOffset(),
            'tree_planting' => new TreePlantingOffset(),
            default => throw new InvalidEmissionInputException("Tipe offset tidak dikenal: {$type}"),
        };
    }
}