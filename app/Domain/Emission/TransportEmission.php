<?php

namespace App\Domain\Emission;

use App\Exceptions\InvalidEmissionInputException;

// Inheritance: TransportEmission mewarisi EmissionSource
class TransportEmission extends EmissionSource
{
    private int $passengers;

    public function __construct(float $distanceKm, float $factor, int $passengers = 1)
    {
        parent::__construct($distanceKm, $factor);

        if ($passengers < 1) {
            throw new InvalidEmissionInputException('Jumlah penumpang minimal 1.');
        }
        $this->passengers = $passengers;
    }

    // Polymorphism: emisi dibagi jumlah penumpang (carpool)
    public function calculate(): float
    {
        return round(($this->quantity * $this->factor) / $this->passengers, 3);
    }

    public function getCategory(): string
    {
        return 'Transportasi';
    }

    public function getUnit(): string
    {
        return 'km';
    }
}