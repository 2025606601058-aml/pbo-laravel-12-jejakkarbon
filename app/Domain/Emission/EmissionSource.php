<?php

namespace App\Domain\Emission;

use App\Exceptions\InvalidEmissionInputException;

// Abstraction: abstract class tidak bisa diinstansiasi langsung
abstract class EmissionSource
{
    // Encapsulation: protected, bisa diakses class turunan
    protected float $quantity;
    protected float $factor;

    public function __construct(float $quantity, float $factor)
    {
        $this->setQuantity($quantity);
        $this->setFactor($factor);
    }

    public function getQuantity(): float
    {
        return $this->quantity;
    }

    public function setQuantity(float $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidEmissionInputException('Jumlah harus lebih dari 0.');
        }
        $this->quantity = $quantity;
    }

    public function getFactor(): float
    {
        return $this->factor;
    }

    public function setFactor(float $factor): void
    {
        if ($factor < 0) {
            throw new InvalidEmissionInputException('Faktor emisi tidak valid.');
        }
        $this->factor = $factor;
    }

    // Abstract method: wajib di-override oleh child class
    abstract public function calculate(): float;

    abstract public function getCategory(): string;

    abstract public function getUnit(): string;

    public function describe(): string
    {
        return sprintf(
            '%s: %s %s = %s kg CO2e',
            $this->getCategory(),
            $this->quantity,
            $this->getUnit(),
            number_format($this->calculate(), 2, ',', '.')
        );
    }
}