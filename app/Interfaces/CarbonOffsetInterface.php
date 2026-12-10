<?php

namespace App\Interfaces;

interface CarbonOffsetInterface
{
    public function getName(): string;

    public function getUnitLabel(): string;

    // kg CO2e yang dinetralkan
    public function calculateOffset(float $quantity): float;

    // poin hijau yang didapat
    public function calculatePoints(float $offsetKg): int;
}