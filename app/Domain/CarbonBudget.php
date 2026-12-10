<?php

namespace App\Domain;

use App\Exceptions\InvalidEmissionInputException;
use Illuminate\Support\Facades\Log;

class CarbonBudget
{
    // Encapsulation: property private, hanya bisa diakses lewat getter/setter
    private float $limitKg;
    private float $usedKg;

    // Constructor: inisialisasi state objek
    public function __construct(float $limitKg, float $usedKg = 0)
    {
        $this->setLimitKg($limitKg);
        $this->setUsedKg($usedKg);
    }

    public function getLimitKg(): float
    {
        return $this->limitKg;
    }

    public function setLimitKg(float $value): void
    {
        if ($value <= 0) {
            throw new InvalidEmissionInputException('Batas budget harus lebih dari 0.');
        }
        $this->limitKg = $value;
    }

    public function getUsedKg(): float
    {
        return $this->usedKg;
    }

    public function setUsedKg(float $value): void
    {
        if ($value < 0) {
            throw new InvalidEmissionInputException('Pemakaian tidak boleh negatif.');
        }
        $this->usedKg = $value;
    }

    // Method proses bisnis
    public function addUsage(float $kg): void
    {
        $this->setUsedKg($this->usedKg + $kg);
    }

    public function getRemainingKg(): float
    {
        return max(0, $this->limitKg - $this->usedKg);
    }

    public function getPercentage(): float
    {
        return round($this->usedKg / $this->limitKg * 100, 1);
    }

    public function getStatus(): string
    {
        $p = $this->getPercentage();

        return match (true) {
            $p > 100 => 'melebihi',
            $p >= 80 => 'waspada',
            default => 'aman',
        };
    }

    // Destructor: dipanggil saat objek dilepas dari memori
    public function __destruct()
    {
        Log::debug("CarbonBudget dilepas: {$this->usedKg}/{$this->limitKg} kg");
    }
}