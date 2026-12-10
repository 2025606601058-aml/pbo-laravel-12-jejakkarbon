<?php

namespace App\Domain\Emission;

use App\Exceptions\InvalidEmissionInputException;

class ElectricityEmission extends EmissionSource
{
    private float $renewablePercent;

    public function __construct(float $kwh, float $factor, float $renewablePercent = 0)
    {
        parent::__construct($kwh, $factor);

        if ($renewablePercent < 0 || $renewablePercent > 100) {
            throw new InvalidEmissionInputException('Persentase energi terbarukan harus 0-100.');
        }
        $this->renewablePercent = $renewablePercent;
    }

    // Polymorphism: emisi dikurangi porsi energi terbarukan
    public function calculate(): float
    {
        return round($this->quantity * $this->factor * (1 - $this->renewablePercent / 100), 3);
    }

    public function getCategory(): string
    {
        return 'Listrik';
    }

    public function getUnit(): string
    {
        return 'kWh';
    }
}