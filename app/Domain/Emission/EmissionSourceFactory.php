<?php

namespace App\Domain\Emission;

use App\Exceptions\InvalidEmissionInputException;

class EmissionSourceFactory
{
    // Static method: dipanggil tanpa membuat objek
    public static function make(string $category, float $quantity, float $factor, array $options = []): EmissionSource
    {
        return match ($category) {
            'transport' => new TransportEmission($quantity, $factor, (int) ($options['passengers'] ?? 1)),
            'electricity' => new ElectricityEmission($quantity, $factor, (float) ($options['renewable_percent'] ?? 0)),
            default => throw new InvalidEmissionInputException("Kategori tidak dikenal: {$category}"),
        };
    }
}